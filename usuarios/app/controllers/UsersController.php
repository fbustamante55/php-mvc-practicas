<?php
require_once '../app/core/Controller.php';

class UsersController extends Controller {
    private $userModel;

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            if ($this->isApiRequest()) {
                $this->jsonResponse(false, 'No autorizado. Por favor inicia sesión de nuevo.', null, 401);
            }
            $this->redirect('/auth/index');
        }
        $this->userModel = $this->model('User');
    }

    private function isApiRequest() {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        return $method === 'POST' || strpos($_SERVER['REQUEST_URI'] ?? '', '/api') !== false;
    }

    private function jsonResponse($success, $message = '', $data = null, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $success,
            'message' => $message,
            'data' => $data
        ]);
        exit;
    }

    private function getJsonInput() {
        $input = json_decode(file_get_contents('php://input'), true);
        return is_array($input) ? $input : [];
    }

    public function index() {
        $this->view('users/index');
    }

    // GET /users/apiIndex -> lista todos los usuarios
    public function apiIndex() {
        $users = $this->userModel->getAll();
        foreach ($users as &$user) {
            unset($user['password']);
        }
        $this->jsonResponse(true, 'Usuarios obtenidos correctamente', $users);
    }

    // GET /users/apiShow/{id} -> obtiene un usuario
    public function apiShow($id = null) {
        if (!$id) {
            $this->jsonResponse(false, 'ID de usuario no proporcionado', null, 400);
        }

        $user = $this->userModel->getById($id);
        if ($user) {
            unset($user['password']);
            $this->jsonResponse(true, 'Usuario encontrado', $user);
        } else {
            $this->jsonResponse(false, 'Usuario no encontrado', null, 404);
        }
    }

    // POST /users/apiStore -> crea un usuario
    public function apiStore() {
        $input = $this->getJsonInput();

        $data = [
            'name' => trim($input['name'] ?? ''),
            'email' => trim($input['email'] ?? ''),
            'password' => $input['password'] ?? ''
        ];

        if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
            $this->jsonResponse(false, 'Todos los campos son obligatorios', null, 422);
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $this->jsonResponse(false, 'El email no es válido', null, 422);
        }

        if ($this->userModel->getByEmail($data['email'])) {
            $this->jsonResponse(false, 'El email ya está registrado', null, 422);
        }

        if ($this->userModel->create($data)) {
            $this->jsonResponse(true, 'Usuario creado correctamente');
        } else {
            $this->jsonResponse(false, 'Ocurrió un error al crear el usuario', null, 500);
        }
    }

    // POST /users/apiUpdate/{id} -> actualiza un usuario
    public function apiUpdate($id = null) {
        if (!$id) {
            $this->jsonResponse(false, 'ID de usuario no proporcionado', null, 400);
        }

        $existing = $this->userModel->getById($id);
        if (!$existing) {
            $this->jsonResponse(false, 'Usuario no encontrado', null, 404);
        }

        $input = $this->getJsonInput();

        $data = [
            'name' => trim($input['name'] ?? ''),
            'email' => trim($input['email'] ?? ''),
            'password' => $input['password'] ?? ''
        ];

        if (empty($data['name']) || empty($data['email'])) {
            $this->jsonResponse(false, 'Nombre y Email son obligatorios', null, 422);
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $this->jsonResponse(false, 'El email no es válido', null, 422);
        }

        $emailOwner = $this->userModel->getByEmail($data['email']);
        if ($emailOwner && $emailOwner['id'] != $id) {
            $this->jsonResponse(false, 'El email ya está en uso por otro usuario', null, 422);
        }

        if ($this->userModel->update($id, $data)) {
            $this->jsonResponse(true, 'Usuario actualizado correctamente');
        } else {
            $this->jsonResponse(false, 'Ocurrió un error al actualizar el usuario', null, 500);
        }
    }

    // POST /users/apiDelete/{id} -> elimina un usuario
    public function apiDelete($id = null) {
        if (!$id) {
            $this->jsonResponse(false, 'ID de usuario no proporcionado', null, 400);
        }

        if ($id == $_SESSION['user_id']) {
            $this->jsonResponse(false, 'No puedes eliminar tu propio usuario', null, 422);
        }

        if (!$this->userModel->getById($id)) {
            $this->jsonResponse(false, 'Usuario no encontrado', null, 404);
        }

        if ($this->userModel->delete($id)) {
            $this->jsonResponse(true, 'Usuario eliminado correctamente');
        } else {
            $this->jsonResponse(false, 'Ocurrió un error al eliminar el usuario', null, 500);
        }
    }
}
