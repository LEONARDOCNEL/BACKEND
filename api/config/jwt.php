<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

class JWT {
    private $secret_key = "clave_super_secreta_larga_para_produccion_2024!";
    private $algorithm = 'HS256';

    public function generateToken($payload) {
        $header = $this->base64UrlEncode(json_encode(['alg' => $this->algorithm, 'typ' => 'JWT']));
        $payload = $this->base64UrlEncode(json_encode($payload));
        $signature = $this->base64UrlEncode(hash_hmac('sha256', "$header.$payload", $this->secret_key, true));
        
        return "$header.$payload.$signature";
    }

    public function validateToken($token) {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return false;

        list($header, $payload, $signature) = $parts;
        $valid_signature = $this->base64UrlEncode(hash_hmac('sha256', "$header.$payload", $this->secret_key, true));
        
        if ($signature !== $valid_signature) return false;
        
        $payload_data = json_decode($this->base64UrlDecode($payload), true);
        if (isset($payload_data['exp']) && $payload_data['exp'] < time()) return false;
        
        return $payload_data;
    }

    private function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode($data) {
        return base64_decode(str_pad(strtr($data, '-_', '+/'), strlen($data) % 4, '=', STR_PAD_RIGHT));
    }
}

function getUserIdFromToken($headers) {
    if (!isset($headers['Authorization'])) {
        return null;
    }
    
    $authHeader = $headers['Authorization'];
    if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
        $token = $matches[1];
        $jwt = new JWT();
        $payload = $jwt->validateToken($token);
        return $payload ? $payload['user_id'] : null;
    }
    return null;
}

function requireAuth() {
    $user_id = getUserIdFromToken(getallheaders());
    if (!$user_id) {
        http_response_code(401);
        echo json_encode(["success" => false, "message" => "Token inválido o expirado"]);
        exit;
    }
    return $user_id;
}
?>