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

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->nombre_de_usuario) && !empty($data->password)) {
    $checkQuery = "SELECT id FROM usuarios WHERE nombre_de_usuario = ?";
    $checkStmt = $db->prepare($checkQuery);
    $checkStmt->execute([$data->nombre_de_usuario]);
    
    if ($checkStmt->rowCount() > 0) {
        http_response_code(409);
        echo json_encode(["success" => false, "message" => "El nombre de usuario ya existe"]);
        exit;
    }
    
    $query = "INSERT INTO usuarios (nombre_de_usuario, password) VALUES (?, ?)";
    $stmt = $db->prepare($query);
    
    $password_hash = password_hash($data->password, PASSWORD_DEFAULT);
    
    if ($stmt->execute([$data->nombre_de_usuario, $password_hash])) {
        http_response_code(201);
        echo json_encode(["success" => true, "message" => "Usuario registrado exitosamente"]);
    } else {
        http_response_code(503);
        echo json_encode(["success" => false, "message" => "Error al registrar usuario"]);
    }
} else {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Datos incompletos"]);
}
?>