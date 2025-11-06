<?php
// php/get_user_posts.php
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
            (SELECT COUNT(*) FROM interactions i WHERE i.post_id = p.id AND i.interaction_type = 'like') as likes,
            (SELECT COUNT(*) FROM interactions i WHERE i.post_id = p.id AND i.interaction_type = 'comment') as comments,
            (SELECT COUNT(*) FROM favorites f WHERE f.post_id = p.id) as shares
        FROM posts p 
        WHERE p.user_id = :user_id 
        ORDER BY p.created_at DESC
    ";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    
    $posts = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $posts[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'content' => $row['content'],
            'date' => date('d/m/Y H:i', strtotime($row['created_at'])),
            'type' => $row['post_type'],
            'likes' => $row['likes'],
            'comments' => $row['comments'],
            'shares' => $row['shares']
        ];
    }
    
    echo json_encode([
        'status' => 'success',
        'posts' => $posts
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Erro ao carregar postagens: ' . $e->getMessage()
    ]);
}
?>