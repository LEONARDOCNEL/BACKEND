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

$id = $_GET['id'] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "ID de contacto no especificado"]);
    exit;
}

$checkQuery = "SELECT id FROM contactos WHERE id = ? AND usuario_id = ?";
$checkStmt = $db->prepare($checkQuery);
$checkStmt->execute([$id, $user_id]);

if ($checkStmt->rowCount() == 0) {
    http_response_code(404);
    echo json_encode(["success" => false, "message" => "Contacto no encontrado"]);
    exit;
}

$query = "DELETE FROM contactos WHERE id = ? AND usuario_id = ?";
$stmt = $db->prepare($query);

if ($stmt->execute([$id, $user_id])) {
    http_response_code(200);
    echo json_encode(["success" => true, "message" => "Contacto eliminado exitosamente"]);
} else {
    http_response_code(503);
    echo json_encode(["success" => false, "message" => "Error al eliminar contacto"]);
}
?>