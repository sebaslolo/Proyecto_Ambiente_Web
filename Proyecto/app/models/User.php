<?php
require_once '../app/config/Database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    private $select = 'SELECT u.id_usuario AS idUsuario, u.username, u.nombre,
            u.apellido_paterno AS apellidoPaterno, u.apellido_materno AS apellidoMaterno,
            u.correo, u.telefono, u.fecha_creacion AS fechaCreacion, r.rol, e.nombre_estado AS estado
        FROM fide_usuario_tb u JOIN fide_rol_tb r ON r.id_rol = u.id_rol
        JOIN fide_estado_tb e ON e.id_estado = u.id_estado';

    public function countAll() {
        return (int)$this->db->query('SELECT COUNT(*) FROM fide_usuario_tb')->fetchColumn();
    }

    public function getAll() {
        return $this->db->query($this->select . ' ORDER BY u.id_usuario DESC')->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare($this->select . ' WHERE u.id_usuario = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public function getByEmail($email) {
        $stmt = $this->db->prepare('SELECT id_usuario, password FROM fide_usuario_tb WHERE correo = ?');
        $stmt->execute([$email]);

        return $stmt->fetch() ?: null;
    }

    private function hashPassword($password) {
        if (strlen($password) > 72) {
            if (!defined('PASSWORD_ARGON2ID')) {
                throw new DomainException('Esta instalación admite contraseñas de hasta 72 bytes.');
            }
            return password_hash($password, PASSWORD_ARGON2ID);
        }
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public function create($data) {
        $hash = $this->hashPassword($data['password']);
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('INSERT INTO fide_usuario_tb
                (username, nombre, apellido_paterno, apellido_materno, correo, telefono, password, id_rol, id_estado)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $data['username'], $data['nombre'], $data['apellidoPaterno'], $data['apellidoMaterno'],
                $data['correo'], $data['telefono'], $hash, $data['idRol'], $data['idEstado']
            ]);

            $id = (int)$this->db->lastInsertId();
            $this->updateGuide($id, $data);
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function update($id, $data) {
        $hash = $data['password'] === '' ? null : $this->hashPassword($data['password']);
        $this->db->beginTransaction();
        try {
            $this->lockUser($id);
            $stmt = $this->db->prepare('UPDATE fide_usuario_tb SET username = ?, nombre = ?, apellido_paterno = ?,
                apellido_materno = ?, correo = ?, telefono = ?, password = COALESCE(?, password), id_rol = ?, id_estado = ?
                WHERE id_usuario = ?');
            $stmt->execute([
                $data['username'], $data['nombre'], $data['apellidoPaterno'], $data['apellidoMaterno'],
                $data['correo'], $data['telefono'], $hash, $data['idRol'], $data['idEstado'], $id
            ]);

            $this->updateGuide($id, $data);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    private function lockUser($id) {
        $stmt = $this->db->prepare('SELECT id_usuario FROM fide_usuario_tb WHERE id_usuario = ? FOR UPDATE');
        $stmt->execute([$id]);

        if (!$stmt->fetch()) {
            throw new DomainException('El usuario ya no existe.');
        }
    }

    private function updateGuide($id, $data) {
        if ($data['rol'] === 'COLABORADOR') {
            $stmt = $this->db->prepare('INSERT INTO fide_guia_tb (id_usuario, fecha_ingreso, disponibilidad, id_estado)
                VALUES (?, CURRENT_DATE, 1, ?) ON DUPLICATE KEY UPDATE id_estado = VALUES(id_estado)');
            $stmt->execute([$id, $data['idEstado']]);
        } else {
            $stmt = $this->db->prepare("UPDATE fide_guia_tb SET id_estado =
                (SELECT id_estado FROM fide_estado_tb WHERE nombre_estado = 'Inactivo') WHERE id_usuario = ?");
            $stmt->execute([$id]);
        }

    }

    public function delete($id) {
        $this->db->beginTransaction();
        try {
            $this->lockUser($id);
            // Las claves foráneas protegen las asignaciones y reservaciones históricas.
            $stmt = $this->db->prepare('DELETE FROM fide_guia_tb WHERE id_usuario = ?');
            $stmt->execute([$id]);

            $stmt = $this->db->prepare('DELETE FROM fide_usuario_tb WHERE id_usuario = ?');
            $stmt->execute([$id]);

            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
