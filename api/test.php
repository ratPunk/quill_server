<?php
function test($connect) {
    http_response_code(200);
    return json_encode([
        'success' => true,
        'message' => 'Тестовый эндпоинт работает!',
        'data' => [
            'time' => date('Y-m-d H:i:s'),
            'php_version' => phpversion()
        ]
    ]);
}
?>