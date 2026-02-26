<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Для preflight запросов OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/api/register.php';
require_once __DIR__ . '/api/login.php';
require_once __DIR__ . '/api/test.php';
require_once __DIR__ . '/api/user.php';
require_once __DIR__ . '/api/book.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);
$pathParts = explode('/', trim($path, '/'));

// Убираем название папки проекта из пути
// Если путь начинается с quill_server, удаляем первый элемент
if ($pathParts[0] === 'quill_server') {
    array_shift($pathParts); // Удаляем 'quill_server'
}

// Теперь ожидаем: api/auth/test
// $pathParts[0] = 'api'
// $pathParts[1] = 'auth'
// $pathParts[2] = 'test' (endpoint)

$endpoint = $pathParts[2] ?? ''; // test, login, register
$id = $pathParts[3] ?? ''; // ID может быть пустым

if ($method === 'POST') {
    $jsonData = file_get_contents('php://input');
    $data = json_decode($jsonData, true);
    
    if ($endpoint === 'register') {
        echo registerUser($connect, $data);
    } elseif ($endpoint === 'login') {
        echo loginUser($connect, $data);
    } elseif($endpoint === 'users'){
        echo getUsers($connect, $id);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Endpoint not found',
            'debug' => [
                'endpoint' => $endpoint,
                'pathParts' => $pathParts
            ]
        ]);
    }
} elseif ($method === 'GET') {
    if ($endpoint === 'test') {
        echo test($connect);
    } elseif($endpoint === 'books'){
        echo getBooks($connect, $id);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Endpoint not found',
            'debug' => [
                'endpoint' => $endpoint,
                'pathParts' => $pathParts
            ]
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
}
?>