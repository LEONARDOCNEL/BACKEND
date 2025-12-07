<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Credentials: true");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once __DIR__ . '/../config/database.php';
include_once __DIR__ . '/../config/jwt.php';

$user_id = requireAuth();

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->nombre) && !empty($data->telefono)) {
    $query = "INSERT INTO contactos (usuario_id, nombre, apellido, telefono, email, direccion, notas) 
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $db->prepare($query);
    
    $success = $stmt->execute([
        $user_id,
        $data->nombre,
        $data->apellido ?? '',
        $data->telefono,
        $data->email ?? '',
        $data->direccion ?? '',
        $data->notas ?? ''
    ]);
    
    if ($success) {
        http_response_code(201);
        echo json_encode(["success" => true, "message" => "Contacto creado exitosamente"]);
    } else {
        http_response_code(503);
        echo json_encode(["success" => false, "message" => "Error al crear contacto"]);
    }
} else {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Datos incompletos. Nombre y teléfono son obligatorios"]);
}
?>