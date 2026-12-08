<?php
require_once '../app/config/Database.php';

class Role {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    private $select = 'SELECT r.id_rol AS idRol, r.rol, r.fecha_creacion AS fechaCreacion,
        (SELECT COUNT(*) FROM fide_usuario_tb u WHERE u.id_rol = r.id_rol) AS usuarios
        FROM fide_rol_tb r';

    public function getAll() {
        return $this->db->query($this->select . ' ORDER BY r.rol')->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare($this->select . ' WHERE r.id_rol = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public function getId($name) {
        $stmt = $this->db->prepare('SELECT id_rol, rol FROM fide_rol_tb WHERE rol = ?');
        $stmt->execute([$name]);

        $row = $stmt->fetch();
        if (!$row || $row['rol'] !== $name) {
            throw new DomainException('El rol solicitado no está disponible.');
        }
        return $row['id_rol'];
    }

    public function create($name) {
        $stmt = $this->db->prepare('INSERT INTO fide_rol_tb (rol) VALUES (?)');
        $stmt->execute([$name]);

        return (int)$this->db->lastInsertId();
    }

    public function update($id, $name) {
        $row = $this->getById($id);
        if (!$row) {
            throw new DomainException('El rol ya no existe.');
        }
        if ($row['rol'] === $name) {
            return;
        }
        $stmt = $this->db->prepare("UPDATE fide_rol_tb SET rol = ? WHERE id_rol = ?
            AND rol NOT IN ('ADMIN','CLIENTE','COLABORADOR','GUIA')
            AND NOT EXISTS (SELECT 1 FROM fide_usuario_tb WHERE id_rol = ?)");
        $stmt->execute([$name, $id, $id]);

        if (!$stmt->rowCount()) {
            throw new DomainException('Este rol está protegido o tiene registros asociados.');
        }
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM fide_rol_tb WHERE id_rol = ? AND rol NOT IN ('ADMIN','CLIENTE','COLABORADOR','GUIA')");
        $stmt->execute([$id]);

        if (!$stmt->rowCount()) {
            throw new DomainException('El rol está protegido o ya no existe.');
        }
    }
}
