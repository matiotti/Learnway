<?php
// php/update_post.php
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
        
        $post_id = $_POST['post_id'];
        $title = $_POST['title'] ?? '';
        $content = $_POST['content'] ?? '';
        
        // Verificar se o usuário é o dono da postagem ou professor
        $checkQuery = "SELECT user_id FROM posts WHERE id = :post_id";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(':post_id', $post_id);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() === 0) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Postagem não encontrada'
            ]);
            exit();
        }
        
        $post = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        // Verificar permissões: dono da postagem ou professor
        if ($post['user_id'] != $_SESSION['user_id'] && $_SESSION['user_type'] != 'teacher') {
            echo json_encode([
                'status' => 'error',
                'message' => 'Sem permissão para editar esta postagem'
            ]);
            exit();
        }
        
        $query = "UPDATE posts SET title = :title, content = :content, updated_at = NOW() WHERE id = :post_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':post_id', $post_id);
        
        if ($stmt->execute()) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Postagem atualizada com sucesso!'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Erro ao atualizar postagem'
            ]);
        }
        
    } catch (PDOException $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro ao atualizar postagem: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Dados não recebidos'
    ]);
}
?>