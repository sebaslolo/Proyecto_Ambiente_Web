<?php
require_once '../app/core/Controller.php';

class ReservationController extends Controller {

    public function index() {
        $this->requireRole('CLIENTE');
        $modelo = $this->model('Reservation');
        $id = $this->user['idUsuario'];

        $this->view('reservations/index', ['records' => [
            'reservaciones' => $modelo->getByUser($id),
            'detalles' => $modelo->getDetails($id, true)
        ]]);
    }
}