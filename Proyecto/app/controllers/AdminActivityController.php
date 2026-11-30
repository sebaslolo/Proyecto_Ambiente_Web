<?php
require_once '../app/core/Controller.php';

class AdminActivityController extends Controller {
    private $activityModel;

    public function __construct() {
        parent::__construct();
        $this->requireRole('ADMIN');
        $this->activityModel = $this->model('Activity');
    }

    public function index() {
        $this->view('adminActivities/index', ['records' => [
            'actividades' => $this->activityModel->getAll(),
            'tiposActividad' => $this->model('ActivityType')->getAll()
        ]]);
    }

    public function apiList() {
        $this->requireMethod('GET');
        $this->json($this->activityModel->getAll());
    }

    public function apiShow($id) {
        $this->requireMethod('GET');
        $row = $this->activityModel->getById($id);
        if (!$row) {
            $this->json(['success' => false, 'message' => 'Registro no encontrado.'], 404);
        }
        $this->json(['success' => true, 'data' => $row]);
    }

    private function dateTime($data, $key) {
        $value = $this->text($data, $key, 16);
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value);
        if (!$date || $date->format('Y-m-d\TH:i') !== $value) {
            throw new DomainException('Ingrese una fecha y hora válidas.');
        }
        return $date;
    }

    private function formData() {
        $data = $this->input();
        $start = $this->dateTime($data, 'fechaHoraInicio');
        $end = $this->dateTime($data, 'fechaHoraFin');
        if ($start <= new DateTimeImmutable() || $end <= $start) {
            throw new DomainException('El inicio debe ser futuro y el fin posterior al inicio.');
        }
        $range = ['options' => ['min_range' => 1, 'max_range' => 2147483647]];
        $capacity = filter_var($data['cupoMaximo'] ?? null, FILTER_VALIDATE_INT, $range);
        $type = filter_var($data['idTipoActividad'] ?? null, FILTER_VALIDATE_INT, $range);
        if (!$capacity || !$type || !$this->model('ActivityType')->getById($type)) {
            throw new DomainException('Revise el tipo de actividad y el cupo máximo.');
        }
        return [
            'nombre' => $this->text($data, 'nombreActividad', 100), 'tipo' => $type,
            'inicio' => $start->format('Y-m-d H:i:s'), 'fin' => $end->format('Y-m-d H:i:s'),
            'cupo' => $capacity, 'precio' => $this->amount($data, 'precioActual'),
            'imagen' => $this->imageUrl($data, 'imagenActividad'), 'estado' => $this->activeState($data)
        ];
    }

    public function apiStore() {
        $data = $this->formData();
        $id = $this->activityModel->create($data);
        $this->json(['success' => true, 'id' => $id, 'message' => 'Registro creado.']);
    }

    public function apiUpdate($id) {
        $data = $this->formData();
        $this->activityModel->update($id, $data);
        $this->json(['success' => true, 'message' => 'Cambios guardados.']);
    }

    public function apiDelete($id) {
        $this->post();
        $message = $this->activityModel->delete($id);
        $this->json(['success' => true, 'message' => $message]);
    }
}
