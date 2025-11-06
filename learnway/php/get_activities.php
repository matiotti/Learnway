<?php
// php/get_activities.php
session_start();
include 'config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Não autenticado']);
    exit();
}

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "
        SELECT 
            p.*, 
            u.name as user_name,
            u.user_type,
            (SELECT COUNT(*) FROM interactions i WHERE i.post_id = p.id AND i.interaction_type = 'like') as likes,
            (SELECT COUNT(*) FROM interactions i WHERE i.post_id = p.id AND i.interaction_type = 'comment') as comments,
            (SELECT COUNT(*) FROM favorites f WHERE f.post_id = p.id) as shares,
            EXISTS(SELECT 1 FROM favorites f WHERE f.post_id = p.id AND f.user_id = :user_id) as is_favorited,
            EXISTS(SELECT 1 FROM interactions i WHERE i.post_id = p.id AND i.user_id = :user_id AND i.interaction_type = 'like') as is_liked
        FROM posts p 
        JOIN users u ON p.user_id = u.id 
        ORDER BY p.created_at DESC
        LIMIT 20
    ";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->execute();
    
    $activities = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $activities[] = [
            'id' => $row['id'],
            'user' => $row['user_name'],
            'avatar' => getInitials($row['user_name']),
            'date' => date('d/m/Y H:i', strtotime($row['created_at'])),
            'content' => $row['content'],
            'title' => $row['title'],
            'type' => $row['post_type'],
            'likes' => $row['likes'],
            'comments' => $row['comments'],
            'shares' => $row['shares'],
            'liked' => $row['is_liked'],
            'favorited' => $row['is_favorited'],
            'isOwner' => $row['user_id'] == $_SESSION['user_id']
        ];
    }
    
    echo json_encode([
        'status' => 'success',
        'activities' => $activities
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Erro ao carregar atividades: ' . $e->getMessage()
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