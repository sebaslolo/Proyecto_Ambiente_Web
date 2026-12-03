<?php
require_once '../app/core/Controller.php';

class RoleController extends Controller {
    private $roleModel;

    public function __construct() {
        parent::__construct();
        $this->requireRole('ADMIN');
        $this->roleModel = $this->model('Role');
    }

    public function index() {
        $this->view('roles/index', ['records' => [
            'roles' => $this->roleModel->getAll()
        ]]);
    }

    public function apiList() {
        $this->requireMethod('GET');
        $this->json($this->roleModel->getAll());
    }

    public function apiShow($id) {
        $this->requireMethod('GET');
        $row = $this->roleModel->getById($id);
        if (!$row) {
            $this->json(['success' => false, 'message' => 'Registro no encontrado.'], 404);
        }
        $this->json(['success' => true, 'data' => $row]);
    }

    private function roleName() {
        $name = mb_strtoupper($this->text($this->input(), 'rol', 20));
        if (str_starts_with($name, 'ROLE_') || mb_strlen($name) > 20) {
            throw new DomainException('Ingrese el nombre del rol sin prefijo ROLE_ y hasta 20 caracteres.');
        }
        return $name;
    }

    public function apiStore() {
        $data = $this->roleName();
        $id = $this->roleModel->create($data);
        $this->json(['success' => true, 'id' => $id, 'message' => 'Registro creado.']);
    }

    public function apiUpdate($id) {
        $data = $this->roleName();
        $this->roleModel->update($id, $data);
        $this->json(['success' => true, 'message' => 'Cambios guardados.']);
    }

    public function apiDelete($id) {
        $this->post();
        $this->roleModel->delete($id);
        $this->json(['success' => true, 'message' => 'Registro eliminado.']);
    }
}
