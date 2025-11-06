<?php
// php/toggle_like.php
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
        $post_id = $_POST['post_id'];
        
        // Verificar se já curtiu
        $checkQuery = "SELECT id FROM interactions WHERE user_id = :user_id AND post_id = :post_id AND interaction_type = 'like'";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(':user_id', $user_id);
        $checkStmt->bindParam(':post_id', $post_id);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            // Remover like
            $deleteQuery = "DELETE FROM interactions WHERE user_id = :user_id AND post_id = :post_id AND interaction_type = 'like'";
            $deleteStmt = $db->prepare($deleteQuery);
            $deleteStmt->bindParam(':user_id', $user_id);
            $deleteStmt->bindParam(':post_id', $post_id);
            $deleteStmt->execute();
            
            echo json_encode([
                'status' => 'success',
                'action' => 'unliked',
                'message' => 'Like removido'
            ]);
        } else {
            // Adicionar like
            $insertQuery = "INSERT INTO interactions (user_id, post_id, interaction_type) VALUES (:user_id, :post_id, 'like')";
            $insertStmt = $db->prepare($insertQuery);
            $insertStmt->bindParam(':user_id', $user_id);
            $insertStmt->bindParam(':post_id', $post_id);
            $insertStmt->execute();
            
            echo json_encode([
                'status' => 'success',
                'action' => 'liked',
                'message' => 'Post curtido'
            ]);
        }
        
    } catch (PDOException $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro ao atualizar like: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Dados não recebidos'
    ]);
}
?>