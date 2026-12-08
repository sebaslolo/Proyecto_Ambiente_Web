<?php
require_once '../app/core/Controller.php';

class AuthController extends Controller {
    private function destination() {
        $role = $this->user['rol'];
        $return = $_SESSION['volver'] ?? '';
        unset($_SESSION['volver']);
        $allowed = [
            'CLIENTE' => '~^/reservation/(index|(?:create|pay|show)/[1-9][0-9]*)$~D',
            'COLABORADOR' => '~^/agenda(?:/index)?$~D',
            'ADMIN' => '~^/(?:(dashboard|user|role|activityType|adminActivity|assignment)(?:/index)?|reservation/show/[1-9][0-9]*)$~D'
        ];
        if (isset($allowed[$role]) && preg_match($allowed[$role], $return)) {
            return $return;
        }
        return ['CLIENTE' => '/activity/index', 'ADMIN' => '/dashboard/index', 'COLABORADOR' => '/agenda/index'][$role] ?? '/';
    }

    public function index() {
        if ($this->user) {
            $this->redirect($this->destination());
        }
        $this->view('auth/login', ['success' => $_SESSION['registered'] ?? false]);
        unset($_SESSION['registered']);
    }

    public function login() {
        $this->post();
        $email = $this->text($_POST, 'username', 75, false);
        $password = $_POST['password'] ?? null;
        $model = $this->model('User');
        $login = filter_var($email, FILTER_VALIDATE_EMAIL) ? $model->getByEmail($email) : null;
        if ($login && is_string($password) && !str_contains($password, "\0") && password_verify($password, $login['password'])) {
            $this->user = $model->getById($login['id_usuario']);
            if ($this->user && $this->user['estado'] === 'Activo') {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $this->user['idUsuario'];
                $_SESSION['csrf'] = bin2hex(random_bytes(32));
                unset($_SESSION['bookings']);
                $this->redirect($this->destination());
            }
        }
        $this->user = null;
        $this->view('auth/login', ['error' => 'Correo o contraseña incorrectos, o cuenta inactiva.', 'old' => ['username' => $email]]);
    }

    public function register() {
        if ($this->user) {
            $this->redirect($this->destination());
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->post();
            try {
                $values = $this->userData($_POST, true, true);
                $this->model('User')->create($values);
                $_SESSION['registered'] = true;
                $this->redirect('/auth/index');
            } catch (DomainException $e) {
                $error = $e->getMessage();
            } catch (PDOException $e) {
                if ((int)($e->errorInfo[1] ?? 0) !== 1062) {
                    throw $e;
                }
                $error = 'El usuario o el correo ya están registrados.';
            }
            $old = array_filter(array_intersect_key($_POST, array_flip(['username','nombre','apellidoPaterno','apellidoMaterno','correo','telefono'])), 'is_string');
            $this->view('auth/register', ['error' => $error, 'old' => $old]);
            return;
        }
        $this->requireMethod('GET');
        $this->view('auth/register');
    }

    public function denied() {
        http_response_code(403);
        $this->view('auth/denied');
    }

    public function logout() {
        $this->post();
        $_SESSION = [];
        session_destroy();
        $this->redirect('/');
    }
}
