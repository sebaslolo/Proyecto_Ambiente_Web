<?php
require_once '../app/config/Database.php';

class Assignment {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    private $select = 'SELECT ag.id_actividad AS idActividad, ag.id_guia AS idGuia, g.id_usuario AS idColaborador,
        ag.fecha_asignacion AS fechaAsignacion, e.nombre_estado AS estado, u.nombre, u.apellido_paterno AS apellidoPaterno,
        a.nombre_actividad AS nombreActividad, a.fecha_hora_inicio AS fechaHoraInicio, a.fecha_hora_fin AS fechaHoraFin,
        t.nombre_tipo_actividad AS nombreTipoActividad, ea.nombre_estado AS estadoActividad
        FROM fide_actividad_guia_tb ag JOIN fide_guia_tb g ON g.id_guia = ag.id_guia
        JOIN fide_usuario_tb u ON u.id_usuario = g.id_usuario JOIN fide_rol_tb r ON r.id_rol = u.id_rol
        JOIN fide_actividad_tb a ON a.id_actividad = ag.id_actividad
        JOIN fide_tipo_actividad_tb t ON t.id_tipo_actividad = a.id_tipo_actividad
        JOIN fide_estado_tb e ON e.id_estado = ag.id_estado JOIN fide_estado_tb ea ON ea.id_estado = a.id_estado
        JOIN fide_estado_tb eu ON eu.id_estado = u.id_estado JOIN fide_estado_tb eg ON eg.id_estado = g.id_estado';

    public function getAll() {
        return $this->db->query($this->select . ' ORDER BY ag.fecha_asignacion')->fetchAll();
    }

    public function getGuides() {
        $query = "SELECT g.id_guia AS idGuia, u.id_usuario AS idUsuario, u.nombre, u.apellido_paterno AS apellidoPaterno,
            g.fecha_ingreso AS fechaIngreso, e.nombre_estado AS estado, eg.nombre_estado AS estadoGuia, g.disponibilidad
            FROM fide_usuario_tb u JOIN fide_rol_tb r ON r.id_rol = u.id_rol
            LEFT JOIN fide_guia_tb g ON g.id_usuario = u.id_usuario JOIN fide_estado_tb e ON e.id_estado = u.id_estado
            LEFT JOIN fide_estado_tb eg ON eg.id_estado = g.id_estado WHERE r.rol = 'COLABORADOR' ORDER BY u.nombre";
        return $this->db->query($query)->fetchAll();
    }

    public function getByActivity($id) {
        $stmt = $this->db->prepare($this->select . " WHERE ag.id_actividad = ? AND e.nombre_estado = 'Activo'
            AND eu.nombre_estado = 'Activo' AND eg.nombre_estado = 'Activo' AND r.rol = 'COLABORADOR'");
        $stmt->execute([$id]);

        return $stmt->fetchAll();
    }

    public function getByUser($id) {
        $stmt = $this->db->prepare($this->select . " WHERE g.id_usuario = ? AND eg.nombre_estado = 'Activo'
            AND e.nombre_estado = 'Activo' ORDER BY a.fecha_hora_inicio");
        $stmt->execute([$id]);

        return $stmt->fetchAll();
    }

    public function create($activity, $guide) {
        $stmt = $this->db->prepare("INSERT INTO fide_actividad_guia_tb (id_actividad, id_guia, fecha_asignacion, id_estado)
            SELECT a.id_actividad, g.id_guia, NOW(), e.id_estado FROM fide_actividad_tb a
            JOIN fide_guia_tb g ON g.id_guia = ? JOIN fide_usuario_tb u ON u.id_usuario = g.id_usuario
            JOIN fide_rol_tb r ON r.id_rol = u.id_rol JOIN fide_estado_tb e ON e.id_estado = u.id_estado
            WHERE a.id_actividad = ? AND r.rol = 'COLABORADOR' AND e.nombre_estado = 'Activo'
            AND g.id_estado = e.id_estado AND g.disponibilidad = 1");
        $stmt->execute([$guide, $activity]);

        if (!$stmt->rowCount()) {
            throw new DomainException('Seleccione una actividad y un guía activo disponible.');
        }
    }

    public function delete($activity, $guide) {
        $stmt = $this->db->prepare('DELETE FROM fide_actividad_guia_tb WHERE id_actividad = ? AND id_guia = ?');
        $stmt->execute([$activity, $guide]);

        if (!$stmt->rowCount()) {
            throw new DomainException('La asignación ya no existe.');
        }
    }
}
