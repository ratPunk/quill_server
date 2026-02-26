<?php
function registerUser($connect, $data) {
    $username = $data['username'] ?? '';
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    
    // Валидация
    if (empty($username) || empty($email) || empty($password)) {
        http_response_code(400);
        return json_encode([
            'success' => false,
            'message' => 'Все поля обязательны для заполнения'
        ]);
    }
    
    // Проверка email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        return json_encode([
            'success' => false,
            'message' => 'Некорректный email'
        ]);
    }
    
    // Проверка длины пароля
    if (strlen($password) < 6) {
        http_response_code(400);
        return json_encode([
            'success' => false,
            'message' => 'Пароль должен быть не менее 6 символов'
        ]);
    }
    
    // Экранируем данные
    $username = mysqli_real_escape_string($connect, $username);
    $email = mysqli_real_escape_string($connect, $email);
    
    // Проверяем, существует ли пользователь
    $checkUser = mysqli_query($connect, 
        "SELECT id FROM users WHERE username = '$username' OR email = '$email'"
    );
    
    if (mysqli_num_rows($checkUser) > 0) {
        http_response_code(400);
        return json_encode([
            'success' => false,
            'message' => 'Пользователь с таким именем или email уже существует'
        ]);
    }
    
    // Хешируем пароль
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Создаем пользователя
    $query = "INSERT INTO users (username, email, password) 
              VALUES ('$username', '$email', '$hashedPassword')";
    
    if (mysqli_query($connect, $query)) {
        $userId = mysqli_insert_id($connect);
        
        http_response_code(201);
        return json_encode([
            'success' => true,
            'message' => 'Регистрация успешна',
            'data' => [
                'user_id' => $userId,
                'username' => $username,
                'email' => $email
            ]
        ]);
    } else {
        http_response_code(500);
        return json_encode([
            'success' => false,
            'message' => 'Ошибка при регистрации: ' . mysqli_error($connect)
        ]);
    }
}
?>