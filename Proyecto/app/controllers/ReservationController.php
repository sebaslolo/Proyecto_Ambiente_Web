<?php
require_once '../app/core/Controller.php';

class ReservationController extends Controller {

    private function owned($id, $permitirAdmin = false) {
        $reservacion = $this->model('Reservation')->getById($id);

        if (!$reservacion || ((int)$reservacion['idUsuario'] !== (int)$this->user['idUsuario'] && !($permitirAdmin && $this->user['rol'] === 'ADMIN'))) {
            $this->redirect('/auth/denied');
        }

        return $reservacion;
    }

    public function index() {
        $this->requireRole('CLIENTE');
        $modelo = $this->model('Reservation');
        $id = $this->user['idUsuario'];

        $this->view('reservations/index', ['records' => [
            'reservaciones' => $modelo->getByUser($id),
            'detalles' => $modelo->getDetails($id, true)
        ]]);
    }

        public function create($id) {
        $this->requireRole('CLIENTE');
        $this->requireMethod('GET');
        $actividad = $this->model('Activity')->getById($id);
        $token = bin2hex(random_bytes(24));

        $_SESSION['bookings'] = array_slice($_SESSION['bookings'] ?? [], -31, null, true);
        $_SESSION['bookings'][$token] = ['activity' => (int)$id, 'reservation' => null];

        $this->view('reservations/create', ['id' => (int)$id, 'token' => $token, 'records' => [
            'actividades' => $actividad && $actividad['estado'] === 'Activo' ? [$actividad] : []
        ]]);
    }

    public function apiStore($id) {
        $this->requireRole('CLIENTE');
        $datos = $this->input();
        $token = $this->text($datos, 'token', 48);
        $registro = $_SESSION['bookings'][$token] ?? null;

        if (!$registro || $registro['activity'] !== (int)$id) {
            throw new DomainException('Vuelva a abrir el formulario de reserva.');
        }

        $reservacion = $registro['reservation'];

        if (!$reservacion) {
            $cantidad = filter_var($datos['cantidadPersonas'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);

            if (!$cantidad) {
                throw new DomainException('Ingrese una cantidad entera positiva.');
            }

            $pendiente = $this->model('State')->getId('Pendiente');
            $reservacion = $this->model('Reservation')->create($this->user['idUsuario'], $id, $cantidad, $pendiente);
            $_SESSION['bookings'][$token]['reservation'] = $reservacion;
        }

        $this->json(['success' => true, 'idReservacion' => $reservacion]);
    }

    public function pay($id) {
        $this->requireRole('CLIENTE');
        $reservacion = $this->owned($id);

        if ($reservacion['estado'] === 'Confirmada') {
            $this->redirect('/reservation/show/' . $id);
        }

        if ($reservacion['estado'] !== 'Pendiente') {
            $this->redirect('/reservation/index');
        }

        $this->view('reservations/pay', ['id' => (int)$id, 'records' => [
            'reservaciones' => [$reservacion], 'detalles' => $this->model('Reservation')->getDetails($id)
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
        $reservacion = $this->owned($id, true);

        $this->view('reservations/show', [
            'reservation' => $reservacion,
            'details' => $this->model('Reservation')->getDetails($id)
        ]);
    }
}