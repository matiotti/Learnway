<?php
// php/delete_student.php
session_start();
include 'config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'teacher') {
    echo json_encode(['status' => 'error', 'message' => 'Acesso não autorizado']);
    exit();
}

if ($_POST) {
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        $student_id = $_POST['student_id'] ?? '';
        
        if (empty($student_id)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'ID do aluno não informado'
            ]);
            exit();
        }
        
        // Verificar se o aluno existe
        $checkQuery = "SELECT id FROM users WHERE id = ? AND user_type = 'student'";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->execute([$student_id]);
        
        if ($checkStmt->rowCount() === 0) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Aluno não encontrado'
            ]);
            exit();
        }
        
        // Deletar aluno (isso também deletará posts e favoritos devido às foreign keys)
        $query = "DELETE FROM users WHERE id = ? AND user_type = 'student'";
        $stmt = $db->prepare($query);
        
        if ($stmt->execute([$student_id])) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Aluno removido com sucesso!'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Erro ao remover aluno'
            ]);
        }
        
    } catch (PDOException $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro ao remover aluno: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Dados não recebidos'
    ]);
}
?>