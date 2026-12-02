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

        public function confirm($id, $usuario, $confirmado) {
        require_once '../app/models/Activity.php';
        $this->db->beginTransaction();

        try {
            $sentencia = $this->db->prepare('SELECT id_reservacion FROM fide_reservacion_tb WHERE id_reservacion = ? AND id_usuario = ? FOR UPDATE');
            $sentencia->execute([$id, $usuario]);

            if (!$sentencia->fetch()) {
                throw new DomainException('Reservación no disponible.');
            }

            $reservacion = $this->getById($id);

            if ($reservacion['estado'] === 'Confirmada') {
                $this->db->commit();
                return;
            }

            $detalles = $this->getDetails($id);

            if ($reservacion['estado'] !== 'Pendiente' || !$detalles) {
                throw new DomainException('Esta reservación no se puede confirmar.');
            }

            $modeloActividad = new Activity();
            $totalCentavos = 0;

            foreach ($detalles as $detalle) {
                if ($detalle['cantidadPersonas'] < 1 || $detalle['precioUnitario'] === null || $detalle['precioUnitario'] < 0
                    || $detalle['subtotal'] === null || $detalle['subtotal'] < 0) {
                    throw new DomainException('La reserva contiene detalles incompletos. Consulte a la administración.');
                }

                $subtotal = (int)str_replace('.', '', $detalle['subtotal']);
                $precio = (int)str_replace('.', '', $detalle['precioUnitario']);

                if ($precio > intdiv(9999999999, $detalle['cantidadPersonas']) || $subtotal !== $precio * $detalle['cantidadPersonas']) {
                    throw new DomainException('Revise los importes registrados con la administración.');
                }

                $totalCentavos += $subtotal;
                $actividad = $modeloActividad->lock($detalle['idActividad']);

                if ($actividad['estado'] !== 'Activo' || $actividad['fechaHoraInicio'] <= date('Y-m-d H:i:s')) {
                    throw new DomainException('Una actividad ya pasó o se encuentra inactiva.');
                }
            }

            if ($reservacion['montoTotal'] === null || $totalCentavos !== (int)str_replace('.', '', $reservacion['montoTotal'])) {
                throw new DomainException('El total registrado no coincide con sus detalles.');
            }

            $sentencia = $this->db->prepare('UPDATE fide_reservacion_tb SET id_estado = ? WHERE id_reservacion = ?');
            $sentencia->execute([$confirmado, $id]);

            $sentencia = $this->db->prepare('UPDATE fide_actividad_detalle_tb SET id_estado = ? WHERE id_reservacion = ?');
            $sentencia->execute([$confirmado, $id]);

            $this->db->commit();

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

}