<?php
function loginUser($connect, $data) {
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        http_response_code(400);
        return json_encode([
            'success' => false,
            'message' => 'Email и пароль обязательны'
        ]);
    }
    
    // Экранируем данные
    $email = mysqli_real_escape_string($connect, $email);
    
    // Ищем пользователя по email
    $query = "SELECT id, username, email, password FROM users WHERE email = '$email'";
    $result = mysqli_query($connect, $query);
    
    if (!$result || mysqli_num_rows($result) === 0) {
        http_response_code(401);
        return json_encode([
            'success' => false,
            'message' => 'Неверный email или пароль'
        ]);
    }
    
    $user = mysqli_fetch_assoc($result);
    
    // Проверяем пароль
    if (password_verify($password, $user['password'])) {
        // Удаляем пароль из ответа
        unset($user['password']);
        
        http_response_code(200);
        return json_encode([
            'success' => true,
            'message' => 'Вход выполнен успешно',
            'data' => $user
        ]);
    } else {
        http_response_code(401);
        return json_encode([
            'success' => false,
            'message' => 'Неверный email или пароль'
        ]);
    }
}
?>