<?php
require_once 'config.php';

// Se autenticado, redireciona para chat
if (isset($_SESSION['usuario_id'])) {
  header('Location: chat.php');
  exit;
}

// Se é POST, faz login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = sanitizar($_POST['email'] ?? '');
  $senha = sanitizar($_POST['senha'] ?? '');

  $query = $conn->prepare("SELECT id, nome, email, tipo, disciplina FROM usuarios WHERE email = ? AND senha = SHA2(?, 256)");
  $query->bind_param("ss", $email, $senha);
  $query->execute();
  $result = $query->get_result();

  if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $_SESSION['usuario_id'] = $user['id'];
    $_SESSION['usuario_nome'] = $user['nome'];
    $_SESSION['usuario_tipo'] = $user['tipo'];
    $_SESSION['usuario_disciplina'] = $user['disciplina'];
    header('Location: chat.php');
    exit;
  } else {
    $erro = 'Email ou senha incorretos';
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chat de Monitoria - Login</title>
  <style>
    :root {
      --primary: #6366f1;
      --primary-dark: #4f46e5;
      --secondary: #8b5cf6;
      --success: #10b981;
      --danger: #ef4444;
      --background: #ffffff;
      --surface: #f9fafb;
      --text-primary: #1f2937;
      --text-secondary: #6b7280;
      --border: #e5e7eb;
      --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
      --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--text-primary);
    }

    .login-container {
      background: var(--background);
      border-radius: 16px;
      box-shadow: var(--shadow-lg);
      width: 100%;
      max-width: 420px;
      padding: 48px 32px;
      animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .login-header {
      text-align: center;
      margin-bottom: 32px;
    }

    .login-header h1 {
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 8px;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .login-header p {
      color: var(--text-secondary);
      font-size: 14px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      display: block;
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 8px;
      color: var(--text-primary);
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px 16px;
      border: 1px solid var(--border);
      border-radius: 8px;
      font-size: 16px;
      transition: all 0.2s;
      background: var(--surface);
    }

    input[type="email"]:focus,
    input[type="password"]:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .btn-login {
      width: 100%;
      padding: 12px 16px;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      margin-top: 24px;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-lg);
    }

    .btn-login:active {
      transform: translateY(0);
    }

    .error-message {
      background: #fee2e2;
      color: var(--danger);
      padding: 12px 16px;
      border-radius: 8px;
      font-size: 14px;
      margin-bottom: 20px;
      border-left: 4px solid var(--danger);
    }

    .demo-info {
      background: var(--surface);
      padding: 16px;
      border-radius: 8px;
      margin-top: 24px;
      font-size: 13px;
      color: var(--text-secondary);
      border-left: 4px solid var(--primary);
    }

    .demo-info strong {
      color: var(--text-primary);
      display: block;
      margin-bottom: 8px;
    }

    .demo-users {
      margin-top: 8px;
      line-height: 1.6;
    }

    .demo-user {
      font-family: 'Courier New', monospace;
      font-size: 12px;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-header">
      <h1>Chat Monitoria</h1>
      <p>Conecte-se com seus monitores ou alunos</p>
    </div>

    <?php if (isset($erro)): ?>
      <div class="error-message"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
      </div>

      <div class="form-group">
        <label for="senha">Senha</label>
        <input type="password" id="senha" name="senha" required>
      </div>

      <button type="submit" class="btn-login">Entrar</button>
    </form>

    <div class="demo-info">
      <strong>Dados de Teste:</strong>
      <div class="demo-users">
        <div class="demo-user">📚 Monitor João: joao@monitor.com / 123456</div>
        <div class="demo-user">📚 Monitor Maria: maria@monitor.com / 123456</div>
        <div class="demo-user">👨‍🎓 Aluno Pedro: pedro@aluno.com / 123456</div>
        <div class="demo-user">👩‍🎓 Aluno Ana: ana@aluno.com / 123456</div>
        <div class="demo-user">👨‍🎓 Aluno Carlos: carlos@aluno.com / 123456</div>
      </div>
    </div>
  </div>
</body>
</html>
