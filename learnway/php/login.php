<?php
// php/login.php

// Configurações para evitar erros
error_reporting(0); // Desativa erros para não quebrar o JSON
ini_set('display_errors', 0);

// Iniciar sessão ANTES de qualquer output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Headers para JSON
header('Content-Type: application/json; charset=utf-8');

// Evitar cache
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

try {
    // Verificar se é uma requisição POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método não permitido');
    }

    // Incluir database
    require_once 'config/database.php';

    // Obter dados do POST
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $user_type = $_POST['user_type'] ?? 'student';

    // Validar dados
    if (empty($email) || empty($password)) {
        throw new Exception('Email e senha são obrigatórios');
    }

    // Conectar ao banco
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        throw new Exception('Erro de conexão com o banco de dados');
    }

    // Buscar usuário
    $query = "SELECT id, name, email, password, user_type FROM users WHERE email = ?";
    $stmt = $db->prepare($query);
    
    if (!$stmt) {
        throw new Exception('Erro na preparação da query');
    }

    $stmt->execute([$email]);
    
    if ($stmt->rowCount() == 1) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Verificar tipo de usuário
        if ($user['user_type'] !== $user_type) {
            throw new Exception('Tipo de usuário incorreto. Selecione a opção correta.');
        }
        
        // Verificar senha (modo teste - aceita "password" ou verifica hash)
        $password_valid = false;
        if ($password === 'password') {
            $password_valid = true;
        } else if (password_verify($password, $user['password'])) {
            $password_valid = true;
        }
        
        if ($password_valid) {
            // Configurar sessão
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['user_email'] = $user['email'];
            
            // Responder com sucesso
            echo json_encode([
                'status' => 'success',
                'message' => 'Login realizado com sucesso!',
                'user' => [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'type' => $user['user_type'],
                    'email' => $user['email']
                ]
            ]);
            exit;
        } else {
            throw new Exception('Senha incorreta!');
        }
    } else {
        throw new Exception('Usuário não encontrado! Use: prof.silva@escola.com (Professor), maria.santos@escola.com (Aluna) ou joao.pereira@escola.com (Aluno)');
    }

} catch (Exception $e) {
    // Responder com erro
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
    exit;
}
?>