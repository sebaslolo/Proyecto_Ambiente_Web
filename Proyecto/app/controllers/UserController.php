<?php
require_once '../app/core/Controller.php';

class UserController extends Controller {
    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->requireRole('ADMIN');
        $this->userModel = $this->model('User');
    }

    public function index() {
        $this->view('users/index', ['records' => [
            'usuarios' => $this->userModel->getAll(),
            'roles' => $this->model('Role')->getAll()
        ]]);
    }

    public function apiList() {
        $this->requireMethod('GET');
        $this->json($this->userModel->getAll());
    }

    public function apiShow($id) {
        $this->requireMethod('GET');
        $row = $this->userModel->getById($id);
        if (!$row) {
            $this->json(['success' => false, 'message' => 'Registro no encontrado.'], 404);
        }
        $this->json(['success' => true, 'data' => $row]);
    }

    public function apiStore() {
        $data = $this->userData($this->input(), false, true);
        $id = $this->userModel->create($data);
        $this->json(['success' => true, 'id' => $id, 'message' => 'Registro creado.']);
    }

    public function apiUpdate($id) {
        $data = $this->userData($this->input(), false, false);
        if ((int)$id === (int)$this->user['idUsuario'] && ($data['rol'] !== 'ADMIN' || $data['idEstado'] !== $this->model('State')->getId('Activo'))) {
            throw new DomainException('Conserve su cuenta activa y su rol de administrador.');
        }
        $this->userModel->update($id, $data);
        $this->json(['success' => true, 'message' => 'Cambios guardados.']);
    }

    public function apiDelete($id) {
        $this->post();
        if ((int)$id === (int)$this->user['idUsuario']) {
            throw new DomainException('No puede eliminar su propia cuenta.');
        }
        $this->userModel->delete($id);
        $this->json(['success' => true, 'message' => 'Registro eliminado.']);
    }
}
