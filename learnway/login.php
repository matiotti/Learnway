<?php
// login.php
session_start();
include 'config/database.php';

if ($_POST) {
    $database = new Database();
    $db = $database->getConnection();
    
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $query = "SELECT id, name, email, password, user_type FROM users WHERE email = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$email]);
    
    if ($stmt->rowCount() == 1) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['user_email'] = $user['email'];
            
            echo json_encode([
                'status' => 'success',
                'message' => 'Login realizado com sucesso!',
                'user' => $user
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Senha incorreta!'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Usuário não encontrado!'
        ]);
    }
}
?>