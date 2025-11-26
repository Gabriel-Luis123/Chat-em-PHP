<?php
/**
 * Script de Setup - Verifica requisitos e cria pastas necessárias
 * Acesse: http://localhost/seu-projeto/setup.php
 */

$errors = [];
$warnings = [];
$success = [];

echo "<!DOCTYPE html>";
echo "<html lang='pt-BR'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>Setup - Chat Monitoria</title>";
echo "<style>";
echo "body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; padding: 40px; background: #f3f4f6; }";
echo ".container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }";
echo "h1 { color: #1f2937; margin-bottom: 30px; }";
echo ".check { padding: 12px; margin: 10px 0; border-radius: 8px; border-left: 4px solid; }";
echo ".success { background: #dcfce7; border-color: #10b981; color: #065f46; }";
echo ".error { background: #fee2e2; border-color: #ef4444; color: #7f1d1d; }";
echo ".warning { background: #fef3c7; border-color: #f59e0b; color: #92400e; }";
echo ".check strong { display: block; margin-bottom: 4px; }";
echo ".actions { margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; }";
echo ".btn { display: inline-block; padding: 10px 20px; background: #6366f1; color: white; text-decoration: none; border-radius: 8px; margin-right: 10px; border: none; cursor: pointer; font-size: 14px; }";
echo ".btn:hover { background: #4f46e5; }";
echo "</style>";
echo "</head>";
echo "<body>";
echo "<div class='container'>";
echo "<h1>🔧 Setup - Chat de Monitoria</h1>";

// 1. Verificar PHP
$php_version = phpversion();
if (version_compare($php_version, '7.4', '>=')) {
    $success[] = "✓ PHP {$php_version} (OK)";
} else {
    $errors[] = "✗ PHP {$php_version} (mínimo 7.4 necessário)";
}

// 2. Verificar extensões
$required_extensions = ['mysqli', 'pdo'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        $success[] = "✓ Extensão '{$ext}' instalada";
    } else {
        $errors[] = "✗ Extensão '{$ext}' não encontrada";
    }
}

// 3. Verificar permissões da pasta
if (!is_dir('uploads')) {
    if (@mkdir('uploads', 0755)) {
        $success[] = "✓ Pasta 'uploads/' criada com sucesso";
    } else {
        $warnings[] = "⚠ Não foi possível criar pasta 'uploads/'. Execute manualmente: mkdir uploads && chmod 755 uploads";
    }
} else {
    $success[] = "✓ Pasta 'uploads/' existe";
}

if (is_dir('uploads') && !is_writable('uploads')) {
    $warnings[] = "⚠ Pasta 'uploads/' não tem permissão de escrita. Execute: chmod 755 uploads";
} else if (is_dir('uploads')) {
    $success[] = "✓ Pasta 'uploads/' tem permissão de escrita";
}

// 4. Verificar arquivos necessários
$required_files = ['config.php', 'api.php', 'index.php', 'chat.php', 'database.sql'];
foreach ($required_files as $file) {
    if (file_exists($file)) {
        $success[] = "✓ Arquivo '{$file}' encontrado";
    } else {
        $errors[] = "✗ Arquivo '{$file}' não encontrado";
    }
}

// 5. Testar conexão com banco de dados
if (file_exists('config.php')) {
    require_once 'config.php';
    
    if ($conn->connect_error) {
        $errors[] = "✗ Erro ao conectar no banco: " . $conn->connect_error;
    } else {
        $success[] = "✓ Conexão com banco de dados funcionando";
        
        // Verificar se o banco tem as tabelas
        $result = $conn->query("SHOW TABLES FROM " . DB_NAME);
        if ($result && $result->num_rows >= 3) {
            $success[] = "✓ Tabelas do banco criadas";
        } else {
            $warnings[] = "⚠ Execute database.sql para criar as tabelas";
        }
    }
}

// Exibir resultados
if (!empty($success)) {
    echo "<h2>✅ Verificações OK</h2>";
    foreach ($success as $msg) {
        echo "<div class='check success'>{$msg}</div>";
    }
}

if (!empty($warnings)) {
    echo "<h2>⚠️ Avisos</h2>";
    foreach ($warnings as $msg) {
        echo "<div class='check warning'><strong>Atenção:</strong> {$msg}</div>";
    }
}

if (!empty($errors)) {
    echo "<h2>❌ Erros</h2>";
    foreach ($errors as $msg) {
        echo "<div class='check error'><strong>Erro:</strong> {$msg}</div>";
    }
}

echo "<div class='actions'>";
if (empty($errors)) {
    echo "<a href='index.php' class='btn'>Ir para Login →</a>";
} else {
    echo "<p>⚠️ Corrija os erros acima antes de continuar</p>";
}
echo "<a href='setup.php' class='btn' style='background: #6b7280;'>Atualizar Verificação</a>";
echo "</div>";

echo "</div>";
echo "</body>";
echo "</html>";
?>
