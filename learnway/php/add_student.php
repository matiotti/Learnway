<?php
// php/add_student.php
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
        
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '123456'; // Senha padrão
        
        if (empty($name) || empty($email)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Nome e email são obrigatórios'
            ]);
            exit();
        }
        
        // Verificar se o email já existe
        $checkQuery = "SELECT id FROM users WHERE email = ?";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->execute([$email]);
        
        if ($checkStmt->rowCount() > 0) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Este email já está em uso por outro usuário'
            ]);
            exit();
        }
        
        // Hash da senha
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Inserir novo aluno
        $query = "INSERT INTO users (name, email, password, user_type) VALUES (?, ?, ?, 'student')";
        $stmt = $db->prepare($query);
        
        if ($stmt->execute([$name, $email, $hashed_password])) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Aluno adicionado com sucesso! Senha padrão: 123456'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Erro ao adicionar aluno'
            ]);
        }
        
    } catch (PDOException $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro ao adicionar aluno: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Dados não recebidos'
    ]);
}
?>