<?php
/**
 * recintos/api.php
 *
 * API para gestionar recintos (acciones: list, get)
 */

require_once '../lib/conf.php';
require_once '../lib/conexionDB.php';

header('Content-Type: application/json');

$conex = new ConexionDB();
$conex->conectar();
$con = $conex->conexion;

if ($con->connect_error) {
    echo json_encode([
        'rows' => 0,
        'data' => [],
        'msg' => 'Error de conexión a la base de datos ' . $con->connect_error,
        'status' => 'FAIL'
    ]);
    exit();
}

$action = $_REQUEST['action'] ?? '';

$response = [
    'rows' => 0,
    'data' => [],
    'msg' => '',
    'status' => 'FAIL'
];

switch ($action) {
    case 'list':
        $sql = "SELECT * FROM recintos";
        $rs = $con->query($sql);

        if ($rs) {
            $recintos = [];
            while ($fila = $rs->fetch_assoc()) {
                $recintos[] = $fila;
            }
            $rs->free();

            $response['status'] = 'OK';
            $response['data'] = $recintos;
            $response['rows'] = count($recintos);
            $response['msg'] = 'Lista de recintos obtenida con éxito.';
        } else {
            $response['msg'] = 'Error al leer recintos: ' . $con->error;
        }
        break;

    case 'get':
        $id = $_GET['id'] ?? 0;
        if ($id > 0) {
            $id = intval($id);
            $sql = "SELECT * FROM recintos WHERE id = $id";
            $rs = $con->query($sql);

            if ($rs) {
                if ($rs->num_rows > 0) {
                    $recinto = $rs->fetch_assoc();
                    $response['status'] = 'OK';
                    $response['data'] = $recinto;
                    $response['rows'] = 1;
                    $response['msg'] = 'recinto obtenida con éxito.';
                } else {
                    $response['msg'] = 'recinto no encontrada.';
                }
                $rs->free();
            } else {
                $response['msg'] = 'Error al obtener recinto: ' . $con->error;
            }
        } else {
            $response['msg'] = 'ID de recinto no proporcionado o inválido.';
        }
        break;

    default:
        $response['msg'] = 'Acción no reconocida o no válida.';
        break;
}

echo json_encode($response);
