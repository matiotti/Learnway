<?php
// php/add_post.php
session_start();
include 'config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Não autenticado']);
    exit();
}

if ($_POST) {
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        $user_id = $_SESSION['user_id'];
        $title = $_POST['title'] ?? '';
        $content = $_POST['content'] ?? '';
        $post_type = $_POST['post_type'] ?? 'project';
        
        $query = "INSERT INTO posts (user_id, title, content, post_type) VALUES (:user_id, :title, :content, :post_type)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':post_type', $post_type);
        
        if ($stmt->execute()) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Postagem criada com sucesso!',
                'post_id' => $db->lastInsertId()
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Erro ao criar postagem'
            ]);
        }
        
    } catch (PDOException $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro ao criar postagem: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Dados não recebidos'
    ]);
}
?>