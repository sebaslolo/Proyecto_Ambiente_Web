<?php
class Controller {
    protected $user;

    public function __construct() {
        if (isset($_SESSION['user_id'])) {
            $user = $this->model('User')->getById($_SESSION['user_id']);
            if ($user && $user['estado'] === 'Activo') {
                $this->user = $user;
            } else {
                $_SESSION = [];
                session_regenerate_id(true);
            }
        }
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    protected function model($model) {
        require_once '../app/models/' . $model . '.php';
        return new $model();
    }

    protected function view($view, $data = []) {
        $data['session'] = $this->user ? array_intersect_key($this->user, array_flip(['idUsuario', 'nombre', 'rol'])) : null;
        require '../app/views/' . $view . '.php';
    }

    protected function redirect($url) {
        header('Location: ' . BASE_URL . $url, true, 303);
        exit;
    }

    protected function requireRole(...$roles) {
        if (!$this->user || !in_array($this->user['rol'], $roles, true)) {
            if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
                $this->json(['success' => false, 'message' => 'Se requiere una sesión con permiso para esta operación.'], $this->user ? 403 : 401);
            }
            if (!$this->user) {
                $_SESSION['volver'] = '/' . ($_GET['url'] ?? '');
                $this->redirect('/auth/index');
            }
            $this->redirect('/auth/denied');
        }
    }

    protected function requireMethod($method) {
        if ($_SERVER['REQUEST_METHOD'] !== $method) {
            header('Allow: ' . $method);
            $this->json(['success' => false, 'message' => 'Método no permitido.'], 405);
        }
    }

    protected function post() {
        $this->requireMethod('POST');
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
            throw new DomainException('La sesión del formulario cambió. Recargue la página.');
        }
    }

    protected function input() {
        $this->post();
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            throw new DomainException('El formulario no es válido.');
        }
        return $data;
    }

    protected function json($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
        exit;
    }

    protected function text($data, $key, $max, $required = true) {
        $value = $data[$key] ?? '';
        if (!is_string($value)) {
            throw new DomainException("Valor inválido para $key.");
        }
        $value = trim($value);
        if (($required && $value === '') || mb_strlen($value) > $max) {
            throw new DomainException("Revise el campo $key (máximo $max caracteres).");
        }
        return $value;
    }

    protected function amount($data, $key) {
        $value = $data[$key] ?? '';
        if (!is_scalar($value) || !preg_match('/^\d{1,8}(\.\d{1,2})?$/D', (string)$value)) {
            throw new DomainException('Ingrese un precio válido con hasta dos decimales.');
        }
        return (string)$value;
    }

    protected function imageUrl($data, $key) {
        $url = $this->text($data, $key, 500, false);
        if ($url !== '' && (!filter_var($url, FILTER_VALIDATE_URL) || !in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true))) {
            throw new DomainException('Ingrese una URL de imagen HTTP o HTTPS.');
        }
        return $url;
    }

    protected function activeState($data) {
        $state = $data['estado'] ?? '';
        if (!in_array($state, ['Activo', 'Inactivo'], true)) {
            throw new DomainException('Seleccione un estado válido.');
        }
        return $this->model('State')->getId($state);
    }

    protected function userData($data, $register, $new) {
        $values = [];
        foreach (['username' => 30, 'nombre' => 20, 'apellidoPaterno' => 30, 'apellidoMaterno' => 30, 'correo' => 75, 'telefono' => 25] as $key => $max) {
            $required = in_array($key, ['username', 'nombre', 'apellidoPaterno'], true) || ($register && $key === 'correo');
            $values[$key] = $this->text($data, $key, $max, $required);
        }
        if ($values['correo'] !== '' && (!filter_var($values['correo'], FILTER_VALIDATE_EMAIL)
            || !preg_match('/^[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$/iD', $values['correo']))) {
            throw new DomainException('Ingrese un correo válido.');
        }
        $values['correo'] = $values['correo'] === '' ? null : $values['correo'];
        $password = $data['password'] ?? '';
        if (!is_string($password) || (($new || $password !== '') && (mb_strlen($password) < 8 || mb_strlen($password) > 512
            || !preg_match('/[0-9]/', $password) || str_contains($password, "\0")))) {
            throw new DomainException('Use una contraseña de 8 a 512 caracteres que incluya un dígito.');
        }
        if ($register && $password !== ($data['confirmar'] ?? null)) {
            throw new DomainException('Las contraseñas no coinciden.');
        }
        $values['password'] = $password;
        $role = $register ? 'CLIENTE' : $this->text($data, 'rol', 20);
        $values['rol'] = $role;
        $values['idRol'] = $this->model('Role')->getId($role);
        $values['idEstado'] = $register ? $this->model('State')->getId('Activo') : $this->activeState($data);
        return $values;
    }
}
