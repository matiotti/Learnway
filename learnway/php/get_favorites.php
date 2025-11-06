<?php
// php/get_favorites.php
session_start();
include 'config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Não autenticado']);
    exit();
}

$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : $_SESSION['user_id'];

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "
        SELECT 
            p.*, 
            u.name as author,
            u.user_type
        FROM posts p 
        JOIN favorites f ON p.id = f.post_id 
        JOIN users u ON p.user_id = u.id 
        WHERE f.user_id = :user_id 
        ORDER BY f.created_at DESC
    ";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    
    $favorites = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $favorites[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'content' => $row['content'],
            'date' => date('d/m/Y H:i', strtotime($row['created_at'])),
            'author' => $row['author'],
            'type' => $row['post_type'],
            'avatar' => getInitials($row['author'])
        ];
    }
    
    echo json_encode([
        'status' => 'success',
        'favorites' => $favorites
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Erro ao carregar favoritos: ' . $e->getMessage()
    ]);
}

function getInitials($name) {
    $initials = '';
    $words = explode(' ', $name);
    foreach ($words as $word) {
        $initials .= strtoupper(substr($word, 0, 1));
    }
    return substr($initials, 0, 2);
}
?>