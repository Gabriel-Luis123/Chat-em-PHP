<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Configurações do banco de dados
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'chat_monitoria');
define('UPLOAD_DIR', 'uploads/');

// Criar conexão
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Verificar conexão
if ($conn->connect_error) {
  die(json_encode(['sucesso' => false, 'erro' => 'Erro na conexão: ' . $conn->connect_error]));
}

$conn->set_charset("utf8mb4");

// Função para sanitizar entrada
function sanitizar($data) {
  return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Função para validar token de sessão
function validarSessao() {
  if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    die(json_encode(['sucesso' => false, 'erro' => 'Não autenticado']));
  }
}
?>
