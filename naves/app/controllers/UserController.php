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
        $users = $this->userModel->getAll();
        $this->view('users/index', ['users' => $users]);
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
