<?php
require_once '../app/core/Controller.php';

class NavesController extends Controller {
    private $navesModel;

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/auth/index');
        }
        $this->navesModel = $this->model('NavesModel');
    }

    // GET /naves/index -> Modulo 1: Consulta de naves
    public function index() {
        $naves = $this->navesModel->listar();
        $this->view('naves/index', ['naves' => $naves]);
    }

    // GET /naves/buscar?estado=&nombre= -> JSON usado por fetch para filtrar/buscar
    public function buscar() {
        $estado = trim($_GET['estado'] ?? '');
        $nombre = trim($_GET['nombre'] ?? '');

        $naves = $this->navesModel->listar($estado, $nombre);
        $this->jsonResponse(['success' => true, 'naves' => $naves]);
    }

    // GET /naves/asignar -> Modulo 2: formulario de asignacion de mision
    public function asignar() {
        $disponibles = $this->navesModel->obtenerDisponibles();
        $this->view('naves/asignar', [
            'naves' => $disponibles,
            'fecha' => date('Y-m-d H:i:s'),
        ]);
    }

    // POST /naves/asignarSubmit -> JSON usado por fetch para asignar la mision
    public function asignarSubmit() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Método no permitido.'], 405);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!is_array($input)) {
            $input = [];
        }

        $idNave = filter_var($input['idNave'] ?? $_POST['idNave'] ?? null, FILTER_VALIDATE_INT);
        $piloto = trim($input['piloto'] ?? $_POST['piloto'] ?? '');
        $destino = trim($input['destino'] ?? $_POST['destino'] ?? '');

        if (!$idNave || $piloto === '' || $destino === '') {
            $this->jsonResponse(['success' => false, 'message' => 'Nave, piloto y destino son obligatorios.'], 400);
            return;
        }

        if (mb_strlen($piloto) > 50 || mb_strlen($destino) > 50) {
            $this->jsonResponse(['success' => false, 'message' => 'Piloto y destino deben tener máximo 50 caracteres.'], 400);
            return;
        }

        $resultado = $this->navesModel->asignarMision($idNave, $piloto, $destino);
        $this->jsonResponse($resultado, $resultado['success'] ? 200 : 409);
    }

    private function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }
}
