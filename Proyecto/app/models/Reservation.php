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
}