<?php
require_once '../app/core/Controller.php';

class DashboardController extends Controller {
    public function index() {
        $this->requireRole('ADMIN');
        $reservations = $this->model('Reservation');
        $guides = $this->model('Assignment');
        $this->view('dashboard/index', ['records' => [
            'totalUsuarios' => $this->model('User')->countAll(),
            'actividades' => $this->model('Activity')->getAll(true),
            'reservaciones' => $reservations->getAll(), 'importes' => $reservations->confirmedByType(),
            'guias' => $guides->getGuides(), 'asignaciones' => $guides->getAll()
        ]]);
    }
}
