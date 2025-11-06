<?php
// php/toggle_favorite.php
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
        
        // Verificar se já é favorito
        $checkQuery = "SELECT id FROM favorites WHERE user_id = :user_id AND post_id = :post_id";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(':user_id', $user_id);
        $checkStmt->bindParam(':post_id', $post_id);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            // Remover dos favoritos
            $deleteQuery = "DELETE FROM favorites WHERE user_id = :user_id AND post_id = :post_id";
            $deleteStmt = $db->prepare($deleteQuery);
            $deleteStmt->bindParam(':user_id', $user_id);
            $deleteStmt->bindParam(':post_id', $post_id);
            $deleteStmt->execute();
            
            echo json_encode([
                'status' => 'success',
                'action' => 'removed',
                'message' => 'Removido dos favoritos'
            ]);
        } else {
            // Adicionar aos favoritos
            $insertQuery = "INSERT INTO favorites (user_id, post_id) VALUES (:user_id, :post_id)";
            $insertStmt = $db->prepare($insertQuery);
            $insertStmt->bindParam(':user_id', $user_id);
            $insertStmt->bindParam(':post_id', $post_id);
            $insertStmt->execute();
            
            echo json_encode([
                'status' => 'success',
                'action' => 'added',
                'message' => 'Adicionado aos favoritos'
            ]);
        }
        
    } catch (PDOException $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro ao atualizar favoritos: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Dados não recebidos'
    ]);
}
?>