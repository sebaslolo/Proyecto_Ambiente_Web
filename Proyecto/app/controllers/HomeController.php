<?php
require_once '../app/core/Controller.php';

class HomeController extends Controller {
    public function index() {
        $this->view('home/index', ['records' => ['actividades' => $this->model('Activity')->getAll(true)]]);
    }
}
