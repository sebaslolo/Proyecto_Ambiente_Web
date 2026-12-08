<?php
require_once '../app/core/Controller.php';

class UserController extends Controller {
    private $userModel;

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/auth/index');
        }
        $this->userModel = $this->model('User');
    }

    public function index() {
        // $users = $this->userModel->getAll();
        // $this->view('users/index', ['users' => $users]);
        $this->view('users/index');
    }


    public function apiList() {
        header('Content-Type: application/json');
        $users = $this->userModel->getAll();
        echo json_encode($users);
    }

    public function apiStore() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        if(empty($data['name']) || empty($data['email']) || empty($data['password'])){
            echo json_encode(["success" => false, "message" => 'Todos los campos son requeridos']);
            return;
        }

        $result = $this->userModel->create($data);

        if($result){
            echo json_encode(['success' => true, 'message' => 'Usuario creado correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al acrear el usuario']);
        }

    }

    public function apiShow($id) {
        header('Content-Type: application/json');
        $user = $this->userModel->getById($id);
        if($user) {
            echo json_encode(['success' => true, 'data' => $user]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
        }
    }

    public function apiUpdate($id) {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        if(empty($data['name']) || empty($data['email'])){
            echo json_encode(['success' => false, 'message' => 'Nombre y email son requeridos']);
            return;
        }

        $result = $this->userModel->update($id, $data);

        if($result){
            echo json_encode(['success' => true, 'message' => 'Usuario actualizado correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar el usuario']);
        }

    }


    public function apiDelete($id) {
        header('Content-Type: application/json');

        $result = $this->userModel->delete($id);

        if($result){
            echo json_encode(['success' => true, 'message' => 'Usuario eliminado correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al eliminar el usuario']);
        }
    }









    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'password' => $_POST['password'] ?? ''
            ];
            
            // Validación básica
            if (!empty($data['name']) && !empty($data['email']) && !empty($data['password'])) {
                // Verificar si el email ya existe
                if($this->userModel->getByEmail($data['email'])){
                    $this->view('users/create', ['error' => 'El email ya está registrado']);
                    return;
                }
                
                $this->userModel->create($data);
                $this->redirect('/user/index');
            } else {
                $this->view('users/create', ['error' => 'Todos los campos son obligatorios']);
            }
        } else {
            $this->view('users/create');
        }
    }

    public function edit($id = null) {
        if (!$id) {
            $this->redirect('/user/index');
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'password' => $_POST['password'] ?? '' // Opcional en edición
            ];
            
            if (!empty($data['name']) && !empty($data['email'])) {
                // Verificamos si quiere cambiar el email, que no exista ya en otro usuario
                $existingUser = $this->userModel->getByEmail($data['email']);
                if($existingUser && $existingUser['id'] != $id){
                    $user = $this->userModel->getById($id);
                    $this->view('users/edit', [
                        'user' => $user, 
                        'error' => 'El email ya está en uso por otro usuario'
                    ]);
                    return;
                }

                $this->userModel->update($id, $data);
                $this->redirect('/user/index');
            } else {
                $user = $this->userModel->getById($id);
                $this->view('users/edit', [
                    'user' => $user, 
                    'error' => 'Nombre y Email son obligatorios'
                ]);
            }
        } else {
            $user = $this->userModel->getById($id);
            if ($user) {
                $this->view('users/edit', ['user' => $user]);
            } else {
                $this->redirect('/user/index');
            }
        }
    }

    public function delete($id = null) {
        if ($id) {
            // Evitar que el usuario se elimine a sí mismo
            if ($id != $_SESSION['user_id']) {
                $this->userModel->delete($id);
            }
        }
        $this->redirect('/user/index');
    }
}
