<?php
// php/get_students.php
session_start();
include 'config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'teacher') {
    echo json_encode(['status' => 'error', 'message' => 'Acesso não autorizado']);
    exit();
}

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "
        SELECT 
            id, 
            name, 
            email,
            user_type,
            created_at,
            (SELECT COUNT(*) FROM posts p WHERE p.user_id = u.id) as posts_count,
            (SELECT COUNT(*) FROM favorites f WHERE f.user_id = u.id) as favorites_count
        FROM users u 
        WHERE user_type = 'student'
        ORDER BY name
    ";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $students = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $students[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'email' => $row['email'],
            'type' => $row['user_type'],
            'join_date' => date('d/m/Y', strtotime($row['created_at'])),
            'posts_count' => $row['posts_count'],
            'favorites_count' => $row['favorites_count']
        ];
    }
    
    echo json_encode([
        'status' => 'success',
        'students' => $students
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Erro ao carregar alunos: ' . $e->getMessage()
    ]);
}
?>