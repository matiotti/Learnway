<?php
// php/test_sessions.php
session_start();

echo "<h2>Teste de Sessões</h2>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n";
echo "Session Status: " . session_status() . "\n";
echo "Session Name: " . session_name() . "\n";
echo "Session Cookie:\n";
print_r($_COOKIE);
echo "\nSession Data:\n";
print_r($_SESSION);
echo "</pre>";

// Testar se consegue manter sessão
if (!isset($_SESSION['test_count'])) {
    $_SESSION['test_count'] = 1;
} else {
    $_SESSION['test_count']++;
}

echo "<p>Contador de sessão: " . $_SESSION['test_count'] . "</p>";
echo "<p><a href='test_sessions.php'>Recarregar esta página</a></p>";
echo "<p><a href='../home.html'>Ir para Home</a></p>";
?>