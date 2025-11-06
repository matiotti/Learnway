<?php
// php/get_projects.php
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
            u.name as author,
            (SELECT COUNT(*) FROM favorites f WHERE f.post_id = p.id) as favorites_count,
            EXISTS(SELECT 1 FROM favorites f WHERE f.post_id = p.id AND f.user_id = :user_id) as is_favorited
        FROM posts p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.post_type = 'project'
        ORDER BY p.created_at DESC
    ";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->execute();
    
    $projects = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $projects[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'description' => $row['content'],
            'date' => date('d/m/Y', strtotime($row['created_at'])),
            'author' => $row['author'],
            'isOwner' => $row['user_id'] == $_SESSION['user_id'],
            'favorites' => $row['favorites_count'],
            'favorited' => $row['is_favorited']
        ];
    }
    
    echo json_encode([
        'status' => 'success',
        'projects' => $projects
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Erro ao carregar projetos: ' . $e->getMessage()
    ]);
}
?>