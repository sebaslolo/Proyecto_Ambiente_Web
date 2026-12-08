<?php
require_once '../app/config/Database.php';

class State {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getId($name) {
        $stmt = $this->db->prepare('SELECT id_estado FROM fide_estado_tb WHERE nombre_estado = ?');
        $stmt->execute([$name]);

        $row = $stmt->fetch();
        if (!$row) {
            throw new DomainException("Falta el estado $name. Revise la configuración de AGLO.");
        }
        return $row['id_estado'];
    }
}
