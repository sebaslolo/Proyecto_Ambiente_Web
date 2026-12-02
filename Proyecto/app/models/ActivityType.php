<?php
require_once '../app/config/Database.php';

class ActivityType {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    private $select = 'SELECT t.id_tipo_actividad AS idTipoActividad, t.nombre_tipo_actividad AS nombreTipoActividad,
        t.descripcion_tipo_actividad AS descripcionTipoActividad, t.precio_base AS precioBase,
        t.duracion_estimada AS duracionEstimada, t.imagen_tipo_actividad AS imagenTipoActividad,
        e.nombre_estado AS estado, EXISTS(SELECT 1 FROM fide_actividad_tb a WHERE a.id_tipo_actividad = t.id_tipo_actividad) AS tieneActividades
        FROM fide_tipo_actividad_tb t JOIN fide_estado_tb e ON e.id_estado = t.id_estado';

    public function getAll() {
        return $this->db->query($this->select . ' ORDER BY t.nombre_tipo_actividad')->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare($this->select . ' WHERE t.id_tipo_actividad = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public function create($data) {
        $stmt = $this->db->prepare('INSERT INTO fide_tipo_actividad_tb (nombre_tipo_actividad,
            descripcion_tipo_actividad, precio_base, duracion_estimada, imagen_tipo_actividad, id_estado) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $data['nombre'], $data['descripcion'], $data['precio'], $data['duracion'], $data['imagen'],
            $data['estado']
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare('UPDATE fide_tipo_actividad_tb SET nombre_tipo_actividad = ?, descripcion_tipo_actividad = ?,
            precio_base = ?, duracion_estimada = ?, imagen_tipo_actividad = ?, id_estado = ? WHERE id_tipo_actividad = ?');
        $stmt->execute([
            $data['nombre'], $data['descripcion'], $data['precio'], $data['duracion'], $data['imagen'],
            $data['estado'], $id
        ]);

        if (!$stmt->rowCount() && !$this->getById($id)) {
            throw new DomainException('El tipo de actividad ya no existe.');
        }
    }

    public function delete($id) {
        $stmt = $this->db->prepare('DELETE FROM fide_tipo_actividad_tb WHERE id_tipo_actividad = ?');
        $stmt->execute([$id]);

        if (!$stmt->rowCount()) {
            throw new DomainException('El tipo de actividad ya no existe.');
        }
    }
}
