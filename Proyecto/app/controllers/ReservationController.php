<?php
require_once '../app/core/Controller.php';

class ReservationController extends Controller {
    private function owned($id, $allowAdmin = false) {
        $reservation = $this->model('Reservation')->getById($id);
        if (!$reservation || ((int)$reservation['idUsuario'] !== (int)$this->user['idUsuario'] && !($allowAdmin && $this->user['rol'] === 'ADMIN'))) {
            $this->redirect('/auth/denied');
        }
        return $reservation;
    }

    public function index() {
        $this->requireRole('CLIENTE');
        $model = $this->model('Reservation');
        $id = $this->user['idUsuario'];
        $this->view('reservations/index', ['records' => [
            'reservaciones' => $model->getByUser($id), 'detalles' => $model->getDetails($id, true)
        ]]);
    }

    public function create($id) {
        $this->requireRole('CLIENTE');
        $this->requireMethod('GET');
        $activity = $this->model('Activity')->getById($id);
        $token = bin2hex(random_bytes(24));
        $_SESSION['bookings'] = array_slice($_SESSION['bookings'] ?? [], -31, null, true);
        $_SESSION['bookings'][$token] = ['activity' => (int)$id, 'reservation' => null];
        $this->view('reservations/create', ['id' => (int)$id, 'token' => $token, 'records' => [
            'actividades' => $activity && $activity['estado'] === 'Activo' ? [$activity] : []
        ]]);
    }

    public function apiStore($id) {
        $this->requireRole('CLIENTE');
        $data = $this->input();
        $token = $this->text($data, 'token', 48);
        $entry = $_SESSION['bookings'][$token] ?? null;
        if (!$entry || $entry['activity'] !== (int)$id) {
            throw new DomainException('Vuelva a abrir el formulario de reserva.');
        }
        $reservation = $entry['reservation'];
        if (!$reservation) {
            $quantity = filter_var($data['cantidadPersonas'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
            if (!$quantity) {
                throw new DomainException('Ingrese una cantidad entera positiva.');
            }
            $pending = $this->model('State')->getId('Pendiente');
            $reservation = $this->model('Reservation')->create($this->user['idUsuario'], $id, $quantity, $pending);
            $_SESSION['bookings'][$token]['reservation'] = $reservation;
        }
        $this->json(['success' => true, 'idReservacion' => $reservation]);
    }

    public function pay($id) {
        $this->requireRole('CLIENTE');
        $reservation = $this->owned($id);
        if ($reservation['estado'] === 'Confirmada') {
            $this->redirect('/reservation/show/' . $id);
        }
        if ($reservation['estado'] !== 'Pendiente') {
            $this->redirect('/reservation/index');
        }
        $this->view('reservations/pay', ['id' => (int)$id, 'records' => [
            'reservaciones' => [$reservation], 'detalles' => $this->model('Reservation')->getDetails($id)
        ]]);
    }

    public function apiConfirm($id) {
        $this->requireRole('CLIENTE');
        $this->input();
        $this->model('Reservation')->confirm($id, $this->user['idUsuario'], $this->model('State')->getId('Confirmada'));
        $this->json(['success' => true, 'message' => 'Reservación confirmada.']);
    }

    public function show($id) {
        $this->requireRole('CLIENTE', 'ADMIN');
        $reservation = $this->owned($id, true);
        $this->view('reservations/show', [
            'reservation' => $reservation, 'details' => $this->model('Reservation')->getDetails($id)
        ]);
    }
}
