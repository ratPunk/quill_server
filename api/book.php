<?php
function getBooks($connect, $book_id) {

    if(is_numeric($book_id) && !empty($book_id)) {
        $query = "SELECT * FROM books WHERE id = $book_id";

        $result = mysqli_query($connect, $query);

        if (!$result || mysqli_num_rows($result) === 0) {
            http_response_code(404);
            return json_encode([
                'success' => false,
                'message' => 'Book not found'
            ]);
        }

        $book = mysqli_fetch_assoc($result);
        http_response_code(200);
        return json_encode([
            'success' => true,
            'message' => 'Book found',
            'data' => $book
        ]);
    } else {
        $query = "SELECT * FROM books";
        $result = mysqli_query($connect, $query);

        if (!$result) {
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

        $books = [];
        while ($book = mysqli_fetch_assoc($result)) {
            $books[] = $book;
        }
        http_response_code(200);
        return json_encode([
            'success' => true,
            'message' => 'Books found',
            'data' => $books
        ]);
    }
    http_response_code(200);
    return json_encode([
        'success' => true,
        'message' => 'Тестовый эндпоинт работает!',
        'data' => [
            'time' => date('Y-m-d H:i:s'),
            'php_version' => phpversion()
        ]
    ], JSON_UNESCAPED_UNICODE);
}
?>