<?php
require_once '../app/config/config.php';

class NavesModel {
    private $db;
    private $estadosValidos = ['Disponible', 'En misión', 'Mantenimiento'];

    public function __construct() {
        mysqli_report(MYSQLI_REPORT_STRICT | MYSQLI_REPORT_ERROR);

        try {
            $this->db = new mysqli(DB_HOST, DB_USER, DB_PASS, 'CasoEstudioNaves');
            $this->db->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $e) {
            die("Error de conexión a la base de datos 'CasoEstudioNaves'. Verifica que exista (ver database_naves.sql). Detalle: " . $e->getMessage());
        }
    }

    public function listar($estado = '', $nombre = '') {
        $estado = ($estado !== '' && in_array($estado, $this->estadosValidos, true)) ? $estado : null;
        $nombre = ($nombre !== '') ? $nombre : null;

        $stmt = $this->db->prepare('CALL sp_ListarNaves(?, ?)');
        $stmt->bind_param('ss', $estado, $nombre);
        $stmt->execute();
        $result = $stmt->get_result();

        $naves = [];
        while ($row = $result->fetch_assoc()) {
            $naves[] = $row;
        }
        $stmt->close();
        $this->db->next_result();

        return $naves;
    }

    public function obtenerDisponibles() {
        return $this->listar('Disponible', '');
    }

    public function asignarMision($idNave, $piloto, $destino) {
        $stmt = $this->db->prepare('CALL sp_AsignarMision(?, ?, ?, @exito, @mensaje)');
        $stmt->bind_param('iss', $idNave, $piloto, $destino);
        $stmt->execute();
        $stmt->close();
        $this->db->next_result();

        $result = $this->db->query('SELECT @exito AS exito, @mensaje AS mensaje');
        $row = $result->fetch_assoc();

        return [
            'success' => (bool) $row['exito'],
            'message' => $row['mensaje'],
        ];
    }
}
