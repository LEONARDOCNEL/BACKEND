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

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->nombre_de_usuario) && !empty($data->password)) {
    $query = "SELECT id, nombre_de_usuario, password FROM usuarios WHERE nombre_de_usuario = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$data->nombre_de_usuario]);
    
    if ($stmt->rowCount() == 1) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (password_verify($data->password, $row['password'])) {
            $jwt = new JWT();
            $token = $jwt->generateToken([
                'user_id' => $row['id'],
                'username' => $row['nombre_de_usuario'],
                'exp' => time() + (60 * 60 * 24)
            ]);
            
            $updateQuery = "UPDATE usuarios SET token = ? WHERE id = ?";
            $updateStmt = $db->prepare($updateQuery);
            $updateStmt->execute([$token, $row['id']]);
            
            http_response_code(200);
            echo json_encode([
                "success" => true,
                "message" => "Login exitoso",
                "token" => $token,
                "user" => [
                    "id" => $row['id'],
                    "username" => $row['nombre_de_usuario']
                ]
            ]);
        } else {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Contraseña incorrecta"]);
        }
    } else {
        http_response_code(404);
        echo json_encode(["success" => false, "message" => "Usuario no encontrado"]);
    }
} else {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Datos incompletos"]);
}
?>