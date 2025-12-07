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

if (!empty($data->nombre_de_usuario) || !empty($data->password)) {
    $updates = [];
    $params = [];
    
    if (!empty($data->nombre_de_usuario)) {
        $checkQuery = "SELECT id FROM usuarios WHERE nombre_de_usuario = ? AND id != ?";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->execute([$data->nombre_de_usuario, $user_id]);
        
        if ($checkStmt->rowCount() > 0) {
            http_response_code(409);
            echo json_encode(["success" => false, "message" => "El nombre de usuario ya está en uso"]);
            exit;
        }
        
        $updates[] = "nombre_de_usuario = ?";
        $params[] = $data->nombre_de_usuario;
    }
    
    if (!empty($data->password)) {
        $updates[] = "password = ?";
        $params[] = password_hash($data->password, PASSWORD_DEFAULT);
    }
    
    if (count($updates) > 0) {
        $params[] = $user_id;
        
        $query = "UPDATE usuarios SET " . implode(", ", $updates) . " WHERE id = ?";
        $stmt = $db->prepare($query);
        
        if ($stmt->execute($params)) {
            http_response_code(200);
            echo json_encode(["success" => true, "message" => "Perfil actualizado exitosamente"]);
        } else {
            http_response_code(503);
            echo json_encode(["success" => false, "message" => "Error al actualizar perfil"]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "No se proporcionaron datos para actualizar"]);
    }
} else {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Datos incompletos"]);
}
?>