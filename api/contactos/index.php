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

$query = "SELECT id, nombre, apellido, telefono, email, direccion, notas, fecha_creacion 
          FROM contactos WHERE usuario_id = ? ORDER BY fecha_creacion DESC";
$stmt = $db->prepare($query);
$stmt->execute([$user_id]);

$contactos = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $contactos[] = $row;
}

http_response_code(200);
echo json_encode(["success" => true, "data" => $contactos]);
?>