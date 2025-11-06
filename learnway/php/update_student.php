<?php
// php/update_student.php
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
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        
        if (empty($student_id) || empty($name) || empty($email)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Todos os campos são obrigatórios'
            ]);
            exit();
        }
        
        // Verificar se o email já existe em outro usuário
        $checkQuery = "SELECT id FROM users WHERE email = ? AND id != ?";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->execute([$email, $student_id]);
        
        if ($checkStmt->rowCount() > 0) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Este email já está em uso por outro usuário'
            ]);
            exit();
        }
        
        // Atualizar aluno
        $query = "UPDATE users SET name = ?, email = ? WHERE id = ? AND user_type = 'student'";
        $stmt = $db->prepare($query);
        
        if ($stmt->execute([$name, $email, $student_id])) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Aluno atualizado com sucesso!'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Erro ao atualizar aluno'
            ]);
        }
        
    } catch (PDOException $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro ao atualizar aluno: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Dados não recebidos'
    ]);
}
?>