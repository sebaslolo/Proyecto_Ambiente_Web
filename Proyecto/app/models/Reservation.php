<?php
require_once '../app/config/Database.php';

class Reservation {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    private $consulta = 'SELECT r.id_reservacion AS idReservacion, r.id_usuario AS idUsuario, r.fecha_reservacion AS fechaReservacion,
        r.monto_total AS montoTotal, e.nombre_estado AS estado, u.nombre, u.apellido_paterno AS apellidoPaterno
        FROM fide_reservacion_tb r JOIN fide_estado_tb e ON e.id_estado = r.id_estado
        JOIN fide_usuario_tb u ON u.id_usuario = r.id_usuario';

    private $consultaDetalle = 'SELECT d.id_reservacion AS idReservacion, d.id_actividad AS idActividad, d.cantidad_personas AS cantidadPersonas,
        d.precio_unitario AS precioUnitario, d.subtotal, a.nombre_actividad AS nombreActividad, a.fecha_hora_inicio AS fechaHoraInicio,
        e.nombre_estado AS estadoActividad, t.nombre_tipo_actividad AS nombreTipoActividad
        FROM fide_actividad_detalle_tb d JOIN fide_reservacion_tb r ON r.id_reservacion = d.id_reservacion
        JOIN fide_actividad_tb a ON a.id_actividad = d.id_actividad JOIN fide_estado_tb e ON e.id_estado = a.id_estado
        JOIN fide_tipo_actividad_tb t ON t.id_tipo_actividad = a.id_tipo_actividad';

    public function getAll() {
        return $this->db->query($this->consulta . ' ORDER BY r.fecha_reservacion DESC')->fetchAll();
    }

    public function getById($id) {
        $sentencia = $this->db->prepare($this->consulta . ' WHERE r.id_reservacion = ?');
        $sentencia->execute([$id]);

        return $sentencia->fetch() ?: null;
    }

    public function getByUser($id) {
        $sentencia = $this->db->prepare($this->consulta . ' WHERE r.id_usuario = ? ORDER BY r.fecha_reservacion DESC');
        $sentencia->execute([$id]);

        return $sentencia->fetchAll();
    }

    public function getDetails($id, $porUsuario = false) {
        $condicion = $porUsuario ? ' WHERE r.id_usuario = ?' : ' WHERE r.id_reservacion = ?';
        $sentencia = $this->db->prepare($this->consultaDetalle . $condicion . ' ORDER BY d.id_reservacion, d.id_actividad');
        $sentencia->execute([$id]);

        return $sentencia->fetchAll();
    }

    public function confirmedByType() {
        $consulta = "SELECT t.nombre_tipo_actividad AS tipo, SUM(d.subtotal) AS monto FROM fide_actividad_detalle_tb d
            JOIN fide_actividad_tb a ON a.id_actividad = d.id_actividad JOIN fide_tipo_actividad_tb t ON t.id_tipo_actividad = a.id_tipo_actividad
            JOIN fide_reservacion_tb r ON r.id_reservacion = d.id_reservacion JOIN fide_estado_tb e ON e.id_estado = r.id_estado
            WHERE e.nombre_estado = 'Confirmada' GROUP BY t.id_tipo_actividad, t.nombre_tipo_actividad ORDER BY t.nombre_tipo_actividad";
        return $this->db->query($consulta)->fetchAll();
    }

        public function create($usuario, $id, $cantidad, $pendiente) {
        require_once '../app/models/Activity.php';
        $this->db->beginTransaction();

        try {
            $actividad = (new Activity())->lock($id);

            if ($actividad['estado'] !== 'Activo' || $actividad['fechaHoraInicio'] <= date('Y-m-d H:i:s')
                || $cantidad < 1 || $cantidad > $actividad['cupoMaximo'] - $actividad['ocupados']) {
                throw new DomainException('La actividad o el cupo solicitado ya no está disponible.');
            }

            $precio = $actividad['precioActual'];

            if ($precio === null || $precio < 0) {
                throw new DomainException('La actividad no tiene un precio válido.');
            }

            // Calcular en centavos evita redondear el importe de la reserva.
            $centavos = (int)str_replace('.', '', $precio);

            if ($centavos > intdiv(9999999999, $cantidad)) {
                throw new DomainException('El importe excede el máximo de una reservación.');
            }

            $totalCentavos = $centavos * $cantidad;
            $total = sprintf('%d.%02d', intdiv($totalCentavos, 100), $totalCentavos % 100);

            $sentencia = $this->db->prepare('INSERT INTO fide_reservacion_tb (id_usuario, id_estado, fecha_reservacion, monto_total) VALUES (?, ?, NOW(), ?)');
            $sentencia->execute([$usuario, $pendiente, $total]);

            $reservacion = (int)$this->db->lastInsertId();

            $sentencia = $this->db->prepare('INSERT INTO fide_actividad_detalle_tb
                (id_reservacion, id_actividad, cantidad_personas, precio_unitario, subtotal, id_estado) VALUES (?, ?, ?, ?, ?, ?)');
            $sentencia->execute([$reservacion, $id, $cantidad, $precio, $total, $pendiente]);

            $this->db->commit();
            return $reservacion;

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

}