<?php
require_once '../app/core/Controller.php';

class ActivityTypeController extends Controller {
    private $activityTypeModel;

    public function __construct() {
        parent::__construct();
        $this->requireRole('ADMIN');
        $this->activityTypeModel = $this->model('ActivityType');
    }

    public function index() {
        $this->view('activityTypes/index', ['records' => [
            'tiposActividad' => $this->activityTypeModel->getAll()
        ]]);
    }

    public function apiList() {
        $this->requireMethod('GET');
        $this->json($this->activityTypeModel->getAll());
    }

    public function apiShow($id) {
        $this->requireMethod('GET');
        $row = $this->activityTypeModel->getById($id);
        if (!$row) {
            $this->json(['success' => false, 'message' => 'Registro no encontrado.'], 404);
        }
        $this->json(['success' => true, 'data' => $row]);
    }

    private function formData() {
        $data = $this->input();
        return [
            'nombre' => $this->text($data, 'nombreTipoActividad', 100),
            'descripcion' => $this->text($data, 'descripcionTipoActividad', 255),
            'precio' => $this->amount($data, 'precioBase'),
            'duracion' => $this->text($data, 'duracionEstimada', 50),
            'imagen' => $this->imageUrl($data, 'imagenTipoActividad'),
            'estado' => $this->activeState($data)
        ];
    }

    public function apiStore() {
        $data = $this->formData();
        $id = $this->activityTypeModel->create($data);
        $this->json(['success' => true, 'id' => $id, 'message' => 'Registro creado.']);
    }

    public function apiUpdate($id) {
        $data = $this->formData();
        $this->activityTypeModel->update($id, $data);
        $this->json(['success' => true, 'message' => 'Cambios guardados.']);
    }

    public function apiDelete($id) {
        $this->post();
        $this->activityTypeModel->delete($id);
        $this->json(['success' => true, 'message' => 'Registro eliminado.']);
    }
}
