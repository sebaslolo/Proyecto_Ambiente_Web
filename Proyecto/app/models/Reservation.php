<?php
require_once '../app/config/Database.php';

class Reservation {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    private $select = 'SELECT r.id_reservacion AS idReservacion, r.id_usuario AS idUsuario, r.fecha_reservacion AS fechaReservacion,
        r.monto_total AS montoTotal, e.nombre_estado AS estado, u.nombre, u.apellido_paterno AS apellidoPaterno
        FROM fide_reservacion_tb r JOIN fide_estado_tb e ON e.id_estado = r.id_estado
        JOIN fide_usuario_tb u ON u.id_usuario = r.id_usuario';

    private $detailSelect = 'SELECT d.id_reservacion AS idReservacion, d.id_actividad AS idActividad, d.cantidad_personas AS cantidadPersonas,
        d.precio_unitario AS precioUnitario, d.subtotal, a.nombre_actividad AS nombreActividad, a.fecha_hora_inicio AS fechaHoraInicio,
        e.nombre_estado AS estadoActividad, t.nombre_tipo_actividad AS nombreTipoActividad
        FROM fide_actividad_detalle_tb d JOIN fide_reservacion_tb r ON r.id_reservacion = d.id_reservacion
        JOIN fide_actividad_tb a ON a.id_actividad = d.id_actividad JOIN fide_estado_tb e ON e.id_estado = a.id_estado
        JOIN fide_tipo_actividad_tb t ON t.id_tipo_actividad = a.id_tipo_actividad';

    public function getAll() {
        return $this->db->query($this->select . ' ORDER BY r.fecha_reservacion DESC')->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare($this->select . ' WHERE r.id_reservacion = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public function getByUser($id) {
        $stmt = $this->db->prepare($this->select . ' WHERE r.id_usuario = ? ORDER BY r.fecha_reservacion DESC');
        $stmt->execute([$id]);

        return $stmt->fetchAll();
    }

    public function getDetails($id, $byUser = false) {
        $where = $byUser ? ' WHERE r.id_usuario = ?' : ' WHERE r.id_reservacion = ?';
        $stmt = $this->db->prepare($this->detailSelect . $where . ' ORDER BY d.id_reservacion, d.id_actividad');
        $stmt->execute([$id]);

        return $stmt->fetchAll();
    }

    public function confirmedByType() {
        $query = "SELECT t.nombre_tipo_actividad AS tipo, SUM(d.subtotal) AS monto FROM fide_actividad_detalle_tb d
            JOIN fide_actividad_tb a ON a.id_actividad = d.id_actividad JOIN fide_tipo_actividad_tb t ON t.id_tipo_actividad = a.id_tipo_actividad
            JOIN fide_reservacion_tb r ON r.id_reservacion = d.id_reservacion JOIN fide_estado_tb e ON e.id_estado = r.id_estado
            WHERE e.nombre_estado = 'Confirmada' GROUP BY t.id_tipo_actividad, t.nombre_tipo_actividad ORDER BY t.nombre_tipo_actividad";
        return $this->db->query($query)->fetchAll();
    }

    public function create($user, $id, $quantity, $pending) {
        require_once '../app/models/Activity.php';
        $this->db->beginTransaction();
        try {
            $activity = (new Activity())->lock($id);
            if ($activity['estado'] !== 'Activo' || $activity['fechaHoraInicio'] <= date('Y-m-d H:i:s')
                || $quantity < 1 || $quantity > $activity['cupoMaximo'] - $activity['ocupados']) {
                throw new DomainException('La actividad o el cupo solicitado ya no está disponible.');
            }
            $price = $activity['precioActual'];
            if ($price === null || $price < 0) {
                throw new DomainException('La actividad no tiene un precio válido.');
            }
            // DECIMAL(10,2). Calcular en centavos evita redondear el importe de la reserva.
            $cents = (int)str_replace('.', '', $price);
            if ($cents > intdiv(9999999999, $quantity)) {
                throw new DomainException('El importe excede el máximo de una reservación.');
            }
            $totalCents = $cents * $quantity;
            $total = sprintf('%d.%02d', intdiv($totalCents, 100), $totalCents % 100);
            $stmt = $this->db->prepare('INSERT INTO fide_reservacion_tb (id_usuario, id_estado, fecha_reservacion, monto_total) VALUES (?, ?, NOW(), ?)');
            $stmt->execute([$user, $pending, $total]);

            $reservation = (int)$this->db->lastInsertId();
            $stmt = $this->db->prepare('INSERT INTO fide_actividad_detalle_tb
                (id_reservacion, id_actividad, cantidad_personas, precio_unitario, subtotal, id_estado) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$reservation, $id, $quantity, $price, $total, $pending]);

            $this->db->commit();
            return $reservation;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function confirm($id, $user, $confirmed) {
        require_once '../app/models/Activity.php';
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT id_reservacion FROM fide_reservacion_tb WHERE id_reservacion = ? AND id_usuario = ? FOR UPDATE');
            $stmt->execute([$id, $user]);

            if (!$stmt->fetch()) {
                throw new DomainException('Reservación no disponible.');
            }
            $reservation = $this->getById($id);
            if ($reservation['estado'] === 'Confirmada') {
                $this->db->commit();
                return;
            }
            $details = $this->getDetails($id);
            if ($reservation['estado'] !== 'Pendiente' || !$details) {
                throw new DomainException('Esta reservación no se puede confirmar.');
            }
            $activityModel = new Activity();
            $totalCents = 0;
            foreach ($details as $detail) {
                if ($detail['cantidadPersonas'] < 1 || $detail['precioUnitario'] === null || $detail['precioUnitario'] < 0
                    || $detail['subtotal'] === null || $detail['subtotal'] < 0) {
                    throw new DomainException('La reserva contiene detalles incompletos. Consulte a la administración.');
                }
                $subtotal = (int)str_replace('.', '', $detail['subtotal']);
                $price = (int)str_replace('.', '', $detail['precioUnitario']);
                if ($price > intdiv(9999999999, $detail['cantidadPersonas']) || $subtotal !== $price * $detail['cantidadPersonas']) {
                    throw new DomainException('Revise los importes registrados con la administración.');
                }
                $totalCents += $subtotal;
                $activity = $activityModel->lock($detail['idActividad']);
                if ($activity['estado'] !== 'Activo' || $activity['fechaHoraInicio'] <= date('Y-m-d H:i:s')) {
                    throw new DomainException('Una actividad ya pasó o se encuentra inactiva.');
                }
            }
            if ($reservation['montoTotal'] === null || $totalCents !== (int)str_replace('.', '', $reservation['montoTotal'])) {
                throw new DomainException('El total registrado no coincide con sus detalles.');
            }
            $stmt = $this->db->prepare('UPDATE fide_reservacion_tb SET id_estado = ? WHERE id_reservacion = ?');
            $stmt->execute([$confirmed, $id]);

            $stmt = $this->db->prepare('UPDATE fide_actividad_detalle_tb SET id_estado = ? WHERE id_reservacion = ?');
            $stmt->execute([$confirmed, $id]);

            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
