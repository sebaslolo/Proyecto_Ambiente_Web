<?php
require_once '../app/core/Controller.php';

class AssignmentController extends Controller {
    private $assignmentModel;

    public function __construct() {
        parent::__construct();
        $this->requireRole('ADMIN');
        $this->assignmentModel = $this->model('Assignment');
    }

    public function index() {
        $this->view('assignments/index', ['records' => [
            'actividades' => $this->model('Activity')->getAll(),
            'guias' => $this->assignmentModel->getGuides(), 'asignaciones' => $this->assignmentModel->getAll()
        ]]);
    }

    public function apiStore() {
        $data = $this->input();
        $activity = filter_var($data['idActividad'] ?? null, FILTER_VALIDATE_INT);
        $guide = filter_var($data['idGuia'] ?? null, FILTER_VALIDATE_INT);
        if (!$activity || !$guide || $activity < 1 || $guide < 1 || ($data['idEstado'] ?? '') !== 'Activo') {
            throw new DomainException('Revise la actividad, el guía y el estado.');
        }
        $this->assignmentModel->create($activity, $guide);
        $this->json(['success' => true, 'message' => 'Colaborador asignado.']);
    }

    public function apiDelete($activity, $guide) {
        $this->post();
        $this->assignmentModel->delete($activity, $guide);
        $this->json(['success' => true, 'message' => 'Asignación retirada.']);
    }
}
