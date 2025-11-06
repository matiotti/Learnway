<?php
// php/test_connection.php
include 'config/database.php';

header('Content-Type: text/plain');

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "✅ Conexão com o banco de dados bem-sucedida!\n\n";
        
        // Testar se a tabela users existe
        $stmt = $db->query("SHOW TABLES LIKE 'users'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Tabela 'users' encontrada!\n";
            
            // Contar usuários
            $stmt = $db->query("SELECT COUNT(*) as count FROM users");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            echo "📊 Usuários no banco: " . $result['count'] . "\n";
            
            // Listar usuários
            $stmt = $db->query("SELECT id, name, email, user_type FROM users");
            echo "\n👥 Lista de usuários:\n";
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo " - {$row['name']} ({$row['email']}) - {$row['user_type']}\n";
            }
        } else {
            echo "❌ Tabela 'users' não encontrada!\n";
        }
    } else {
        echo "❌ Falha na conexão com o banco de dados!\n";
    }
} catch (PDOException $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
}
?>