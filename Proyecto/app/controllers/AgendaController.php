<?php
require_once '../app/core/Controller.php';

class AgendaController extends Controller {
    public function index() {
        $this->requireRole('COLABORADOR');
        $this->view('agenda/index', ['records' => ['asignaciones' => $this->model('Assignment')->getByUser($this->user['idUsuario'])]]);
    }
}
