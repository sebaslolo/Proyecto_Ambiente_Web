<?php
require_once '../app/config/Database.php';

class Activity {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    private $select = "SELECT a.id_actividad AS idActividad, a.id_tipo_actividad AS idTipoActividad,
        a.nombre_actividad AS nombreActividad, a.fecha_hora_inicio AS fechaHoraInicio, a.fecha_hora_fin AS fechaHoraFin,
        a.cupo_maximo AS cupoMaximo, a.precio_actual AS precioActual, a.imagen_actividad AS imagenActividad,
        e.nombre_estado AS estado, t.nombre_tipo_actividad AS nombreTipoActividad, t.descripcion_tipo_actividad AS descripcionTipoActividad,
        EXISTS(SELECT 1 FROM fide_actividad_detalle_tb d WHERE d.id_actividad = a.id_actividad) AS tieneReservas,
        COALESCE((SELECT SUM(d.cantidad_personas) FROM fide_actividad_detalle_tb d
            JOIN fide_reservacion_tb r ON r.id_reservacion = d.id_reservacion
            JOIN fide_estado_tb er ON er.id_estado = r.id_estado
            WHERE d.id_actividad = a.id_actividad AND er.nombre_estado <> 'Cancelada'), 0) AS ocupados
        FROM fide_actividad_tb a JOIN fide_estado_tb e ON e.id_estado = a.id_estado
        JOIN fide_tipo_actividad_tb t ON t.id_tipo_actividad = a.id_tipo_actividad";

    public function getAll($upcoming = false) {
        $where = $upcoming ? " WHERE e.nombre_estado = 'Activo' AND a.fecha_hora_inicio > NOW()" : '';
        return $this->db->query($this->select . $where . ' ORDER BY a.fecha_hora_inicio, a.id_actividad')->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare($this->select . ' WHERE a.id_actividad = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    // La reserva y la edición de cupos bloquean la misma fila antes de contar.
    public function lock($id) {
        $stmt = $this->db->prepare('SELECT id_actividad FROM fide_actividad_tb WHERE id_actividad = ? FOR UPDATE');
        $stmt->execute([$id]);

        if (!$stmt->fetch()) {
            throw new DomainException('La actividad ya no existe.');
        }
        return $this->getById($id);
    }

    public function create($data) {
        $stmt = $this->db->prepare('INSERT INTO fide_actividad_tb (nombre_actividad, id_tipo_actividad, fecha_hora_inicio,
            fecha_hora_fin, cupo_maximo, precio_actual, imagen_actividad, id_estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $data['nombre'], $data['tipo'], $data['inicio'], $data['fin'], $data['cupo'], $data['precio'],
            $data['imagen'], $data['estado']
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function update($id, $data) {
        $this->db->beginTransaction();
        try {
            $activity = $this->lock($id);
            if ($data['cupo'] < $activity['ocupados']) {
                throw new DomainException('El cupo no puede ser menor que las personas ya reservadas.');
            }
            $stmt = $this->db->prepare('UPDATE fide_actividad_tb SET nombre_actividad = ?, id_tipo_actividad = ?,
                fecha_hora_inicio = ?, fecha_hora_fin = ?, cupo_maximo = ?, precio_actual = ?, imagen_actividad = ?,
                id_estado = ? WHERE id_actividad = ?');
            $stmt->execute([
                $data['nombre'], $data['tipo'], $data['inicio'], $data['fin'], $data['cupo'], $data['precio'],
                $data['imagen'], $data['estado'], $id
            ]);

            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function delete($id) {
        $this->db->beginTransaction();
        try {
            $activity = $this->lock($id);
            if ($activity['tieneReservas']) {
                $stmt = $this->db->prepare("UPDATE fide_actividad_tb SET id_estado =
                    (SELECT id_estado FROM fide_estado_tb WHERE nombre_estado = 'Inactivo') WHERE id_actividad = ?");
                $message = 'Se conservó la actividad como inactiva porque tiene reservaciones.';
            } else {
                $stmt = $this->db->prepare('DELETE FROM fide_actividad_guia_tb WHERE id_actividad = ?');
                $stmt->execute([$id]);

                $stmt = $this->db->prepare('DELETE FROM fide_actividad_tb WHERE id_actividad = ?');
                $message = 'Actividad eliminada.';
            }
            $stmt->execute([$id]);

            $this->db->commit();
            return $message;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
