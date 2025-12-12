<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once 'database.php';
include_once 'Personas.php';

// Conexión
$db = new DataBase();
$instant = $db->getConnection();

// Instancia de Personas
$pinst = new Personas($instant);

// Obtener datos de entrada
$data = json_decode(file_get_contents("php://input"));

// Validar que se reciba el ID
if (isset($data) && !empty($data->id)) {
    $pinst->id = $data->id;
    $pinst->foto = $data->foto ?? '';

    // Actualizar solo la foto
    if ($pinst->updateFoto()) { // <-- aquí llamamos a un método que actualice solo la foto en la DB
        http_response_code(200);
        echo json_encode([
            "issuccess" => true,
            "message" => "Foto actualizada correctamente"
        ]);
    } else {
        http_response_code(503);
        echo json_encode([
            "issuccess" => false,
            "message" => "No se pudo actualizar la foto"
        ]);
    }
} else {
    http_response_code(400);
    echo json_encode([
        "issuccess" => false,
        "message" => "ID de persona requerido"
    ]);
}
