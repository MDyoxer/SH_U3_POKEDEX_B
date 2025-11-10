<?php
require_once 'conn.php'; 

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: http://localhost:4200"); 
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

function sendResponse(bool $success, string $message, int $code = 200, array $data = []) {
    http_response_code($code);
    echo json_encode(array_merge(["success" => $success, "message" => $message], $data));
    exit();
}

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->username) || !isset($data->password)) {
    sendResponse(false, "Datos de entrada incompletos.", 400); 
}

$username = $data->username;
$password_ingresada = $data->password;

try {
    $database = new Database();
    $pdo = $database->getConnection();

    $stmt = $pdo->prepare("SELECT id, entrenador, contrasena_hash FROM usuarios WHERE entrenador = ?");
    $stmt->execute([$username]); 
    $user = $stmt->fetch();

    if ($user && password_verify($password_ingresada, $user['contrasena_hash'])) {
        
        sendResponse(true, "Login exitoso. Bienvenido a la Pokedex.", 200, ["user_id" => $user['id']]);

    } else {
        sendResponse(false, "Usuario o contraseña incorrectos.", 401); 
    }

} catch (PDOException $e) {
    sendResponse(false, "Error interno del servidor: " . $e->getMessage(), 500); 
}

?>