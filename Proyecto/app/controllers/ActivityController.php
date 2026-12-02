<?php
require_once '../app/core/Controller.php';

class ActivityController extends Controller {
    public function index() {
        $this->view('activities/index', ['records' => [
            'actividades' => $this->model('Activity')->getAll(true),
            'tiposActividad' => $this->model('ActivityType')->getAll()
        ]]);
    }

    public function show($id) {
        $activity = $this->model('Activity')->getById($id);
        $visible = $activity && $activity['estado'] === 'Activo';
        if (!$visible) {
            http_response_code(404);
        }
        $this->view('activities/show', [
            'activity' => $visible ? $activity : null,
            'guides' => $visible ? $this->model('Assignment')->getByActivity($id) : []
        ]);
    }
}
