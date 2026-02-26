<?php
function getUsers($connect, $user_id) {
    
    // Устанавливаем заголовок JSON (на всякий случай)
    header('Content-Type: application/json');

    if(is_numeric($user_id) && !empty($user_id)) {
        // Получаем одного пользователя по ID
        $query = "SELECT id, username, email, created_at FROM users WHERE id = $user_id";
        $result = mysqli_query($connect, $query);

        if(!$result) {
            http_response_code(500);
            return json_encode([
                'success' => false,
                'message' => 'Database error',
                'debug' => [
                    'query' => $query,
                    'error' => mysqli_error($connect)
                ]
            ]);
        }

        if (mysqli_num_rows($result) === 0) {
            http_response_code(404);
            return json_encode([
                'success' => false,
                'message' => 'User not found'
            ]);
        }

        $user = mysqli_fetch_assoc($result);
        
        http_response_code(200);
        return json_encode([
            'success' => true,
            'data' => $user
        ]);
        
    } else {
        // Получаем всех пользователей
        $query = "SELECT id, username, email, created_at FROM users ORDER BY id";
        $result = mysqli_query($connect, $query);

        if(!$result) {
            http_response_code(500);
            return json_encode([
                'success' => false,
                'message' => 'Database error',
                'debug' => [
                    'query' => $query,
                    'error' => mysqli_error($connect)
                ]
            ]);
        }

        $users = mysqli_fetch_all($result, MYSQLI_ASSOC);
        
        http_response_code(200);
        return json_encode([
            'success' => true,
            'count' => count($users),
            'data' => $users
        ]);
    }
}
?>