<?php
class App {
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();
        if ($url) {
            $name = array_shift($url);
            if (!preg_match('/^[a-z][a-zA-Z]*$/D', $name)) {
                $this->notFound();
            }
            $this->controller = ucfirst($name) . 'Controller';
            $this->method = array_shift($url) ?? 'index';
            $this->params = $url;
        }

        $file = '../app/controllers/' . $this->controller . '.php';
        if (!is_file($file)) {
            $this->notFound();
        }
        require_once $file;
        // Solo las acciones públicas declaradas en el controlador son rutas.
        if (!preg_match('/^[a-z][a-zA-Z]*$/D', $this->method) || !method_exists($this->controller, $this->method)) {
            $this->notFound();
        }
        $action = new ReflectionMethod($this->controller, $this->method);
        if (!$action->isPublic() || $action->getDeclaringClass()->getName() !== $this->controller
            || count($this->params) !== $action->getNumberOfParameters()) {
            $this->notFound();
        }
        foreach ($this->params as $id) {
            if (!ctype_digit($id) || (int)$id < 1 || (int)$id > 2147483647) {
                $this->notFound();
            }
        }
        $controller = new $this->controller;
        call_user_func_array([$controller, $this->method], $this->params);
    }

    protected function parseUrl() {
        $url = $_GET['url'] ?? '';
        if (!is_string($url)) {
            $this->notFound();
        }
        $url = rtrim($url, '/');
        return $url === '' ? [] : explode('/', $url);
    }

    private function notFound() {
        http_response_code(404);
        exit('Página no encontrada.');
    }
}
