<?php
// check_session.php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(['status' => 'error', 'message' => 'Não autenticado']);
    exit();
}

echo json_encode([
    'status' => 'success',
    'user' => [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'type' => $_SESSION['user_type'],
        'email' => $_SESSION['user_email']
    ]
]);
?>