<?php
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

$action = sanitizar($_GET['action'] ?? '');

switch ($action) {
  case 'login':
    login();
    break;
  case 'logout':
    logout();
    break;
  case 'obterUsuario':
    obterUsuario();
    break;
  case 'obterContatos':
    obterContatos();
    break;
  case 'obterMensagens':
    obterMensagens();
    break;
  case 'enviarMensagem':
    enviarMensagem();
    break;
  case 'enviarImagem':
    enviarImagem();
    break;
  case 'marcarComoLida':
    marcarComoLida();
    break;
  default:
    echo json_encode(['sucesso' => false, 'erro' => 'Ação não encontrada']);
}

function login() {
  global $conn;
  $email = sanitizar($_POST['email'] ?? '');
  $senha = sanitizar($_POST['senha'] ?? '');

  if (empty($email) || empty($senha)) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'Email e senha obrigatórios']);
    return;
  }

  $query = $conn->prepare("SELECT id, nome, email, tipo, disciplina, avatar FROM usuarios WHERE email = ? AND senha = SHA2(?, 256)");
  $query->bind_param("ss", $email, $senha);
  $query->execute();
  $result = $query->get_result();

  if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $_SESSION['usuario_id'] = $user['id'];
    $_SESSION['usuario_nome'] = $user['nome'];
    $_SESSION['usuario_tipo'] = $user['tipo'];
    $_SESSION['usuario_disciplina'] = $user['disciplina'];

    echo json_encode([
      'sucesso' => true,
      'usuario' => $user
    ]);
  } else {
    http_response_code(401);
    echo json_encode(['sucesso' => false, 'erro' => 'Email ou senha incorretos']);
  }
}

function logout() {
  session_destroy();
  echo json_encode(['sucesso' => true, 'mensagem' => 'Desconectado com sucesso']);
}

function obterUsuario() {
  if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['sucesso' => false, 'erro' => 'Não autenticado']);
    return;
  }

  global $conn;
  $usuario_id = $_SESSION['usuario_id'];

  $query = $conn->prepare("SELECT id, nome, email, tipo, disciplina, avatar FROM usuarios WHERE id = ?");
  $query->bind_param("i", $usuario_id);
  $query->execute();
  $result = $query->get_result();

  if ($result->num_rows === 1) {
    echo json_encode(['sucesso' => true, 'usuario' => $result->fetch_assoc()]);
  } else {
    http_response_code(404);
    echo json_encode(['sucesso' => false, 'erro' => 'Usuário não encontrado']);
  }
}

function obterContatos() {
  validarSessao();
  global $conn;
  $usuario_id = $_SESSION['usuario_id'];
  $tipo_usuario = $_SESSION['usuario_tipo'];

  if ($tipo_usuario === 'aluno') {
    $query = $conn->prepare("
      SELECT u.id, u.nome, u.tipo, u.disciplina, u.avatar,
      COALESCE((
        SELECT COUNT(*) FROM mensagens m 
        JOIN conversas c ON m.conversa_id = c.id
        WHERE c.id IN (
          SELECT id FROM conversas 
          WHERE (usuario1_id = ? AND usuario2_id = u.id) 
             OR (usuario1_id = u.id AND usuario2_id = ?)
        )
        AND m.remetente_id = u.id 
        AND m.lida = FALSE
      ), 0) as nao_lidas
      FROM usuarios u
      WHERE u.tipo = 'monitor' 
      AND u.disciplina = ?
      AND u.id != ?
      ORDER BY u.nome ASC
    ");
    $disciplina = $_SESSION['usuario_disciplina'];
    $query->bind_param("iisi", $usuario_id, $usuario_id, $disciplina, $usuario_id);
  } else {
    $query = $conn->prepare("
      SELECT u.id, u.nome, u.tipo, u.disciplina, u.avatar,
      COALESCE((
        SELECT COUNT(*) FROM mensagens m 
        JOIN conversas c ON m.conversa_id = c.id
        WHERE (c.usuario1_id = ? AND c.usuario2_id = u.id) 
           OR (c.usuario1_id = u.id AND c.usuario2_id = ?)
        AND m.remetente_id = u.id 
        AND m.lida = FALSE
      ), 0) as nao_lidas
      FROM usuarios u
      WHERE u.tipo = 'aluno'
      AND u.disciplina = ?
      AND u.id != ?
      ORDER BY u.nome ASC
    ");
    $disciplina = $_SESSION['usuario_disciplina'];
    $query->bind_param("iisi", $usuario_id, $usuario_id, $disciplina, $usuario_id);
  }

  $query->execute();
  $result = $query->get_result();
  $contatos = $result->fetch_all(MYSQLI_ASSOC);

  echo json_encode(['sucesso' => true, 'contatos' => $contatos]);
}

function obterMensagens() {
  validarSessao();
  global $conn;
  $usuario_id = $_SESSION['usuario_id'];
  $outro_usuario_id = sanitizar($_GET['usuario_id'] ?? '');
  $limite = intval($_GET['limite'] ?? 50);

  if (empty($outro_usuario_id)) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'usuario_id obrigatório']);
    return;
  }

  // Obter ou criar conversa
  $query_conversa = $conn->prepare("
    SELECT id FROM conversas 
    WHERE (usuario1_id = ? AND usuario2_id = ?) 
       OR (usuario1_id = ? AND usuario2_id = ?)
    LIMIT 1
  ");
  $query_conversa->bind_param("iiii", $usuario_id, $outro_usuario_id, $outro_usuario_id, $usuario_id);
  $query_conversa->execute();
  $resultado = $query_conversa->get_result();

  if ($resultado->num_rows === 0) {
    // Criar conversa
    $query_criar = $conn->prepare("INSERT INTO conversas (usuario1_id, usuario2_id) VALUES (?, ?)");
    $query_criar->bind_param("ii", $usuario_id, $outro_usuario_id);
    $query_criar->execute();
    $conversa_id = $conn->insert_id;
  } else {
    $conversa = $resultado->fetch_assoc();
    $conversa_id = $conversa['id'];
  }

  // Obter mensagens
  $query = $conn->prepare("
    SELECT m.id, m.remetente_id, m.conteudo, m.tipo, m.imagem_url, 
           DATE_FORMAT(m.criada_em, '%H:%i') as hora,
           DATE_FORMAT(m.criada_em, '%d/%m/%Y') as data,
           u.nome, u.avatar
    FROM mensagens m
    JOIN usuarios u ON m.remetente_id = u.id
    WHERE m.conversa_id = ?
    ORDER BY m.criada_em ASC
    LIMIT ?
  ");
  $query->bind_param("ii", $conversa_id, $limite);
  $query->execute();
  $mensagens = $query->get_result()->fetch_all(MYSQLI_ASSOC);

  // Marcar como lidas
  $query_atualizar = $conn->prepare("
    UPDATE mensagens 
    SET lida = TRUE 
    WHERE conversa_id = ? AND remetente_id != ?
  ");
  $query_atualizar->bind_param("ii", $conversa_id, $usuario_id);
  $query_atualizar->execute();

  echo json_encode([
    'sucesso' => true,
    'conversa_id' => $conversa_id,
    'mensagens' => $mensagens
  ]);
}

function enviarMensagem() {
  validarSessao();
  global $conn;
  $usuario_id = $_SESSION['usuario_id'];
  $conversa_id = intval($_POST['conversa_id'] ?? 0);
  $conteudo = sanitizar($_POST['conteudo'] ?? '');

  if (empty($conversa_id) || empty($conteudo)) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'conversa_id e conteudo obrigatórios']);
    return;
  }

  $tipo = 'texto';
  $query = $conn->prepare("INSERT INTO mensagens (conversa_id, remetente_id, conteudo, tipo) VALUES (?, ?, ?, ?)");
  $query->bind_param("iiss", $conversa_id, $usuario_id, $conteudo, $tipo);

  if ($query->execute()) {
    $mensagem_id = $conn->insert_id;
    echo json_encode([
      'sucesso' => true,
      'mensagem_id' => $mensagem_id,
      'mensagem' => 'Mensagem enviada com sucesso'
    ]);
  } else {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao enviar mensagem']);
  }
}

function enviarImagem() {
  validarSessao();
  global $conn;
  $usuario_id = $_SESSION['usuario_id'];
  $conversa_id = intval($_POST['conversa_id'] ?? 0);

  if (empty($conversa_id) || !isset($_FILES['imagem'])) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'conversa_id e imagem obrigatórios']);
    return;
  }

  $arquivo = $_FILES['imagem'];
  $tipos_permitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
  $tamanho_maximo = 5 * 1024 * 1024; // 5MB

  if (!in_array($arquivo['type'], $tipos_permitidos)) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'Tipo de arquivo não permitido']);
    return;
  }

  if ($arquivo['size'] > $tamanho_maximo) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'Arquivo muito grande']);
    return;
  }

  if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
  }

  $nome_arquivo = uniqid() . '_' . basename($arquivo['name']);
  $caminho_arquivo = UPLOAD_DIR . $nome_arquivo;

  if (move_uploaded_file($arquivo['tmp_name'], $caminho_arquivo)) {
    $tipo = 'imagem';
    $query = $conn->prepare("INSERT INTO mensagens (conversa_id, remetente_id, tipo, imagem_url) VALUES (?, ?, ?, ?)");
    $query->bind_param("iiss", $conversa_id, $usuario_id, $tipo, $caminho_arquivo);

    if ($query->execute()) {
      echo json_encode([
        'sucesso' => true,
        'mensagem_id' => $conn->insert_id,
        'imagem_url' => $caminho_arquivo,
        'mensagem' => 'Imagem enviada com sucesso'
      ]);
    } else {
      unlink($caminho_arquivo);
      http_response_code(500);
      echo json_encode(['sucesso' => false, 'erro' => 'Erro ao salvar mensagem']);
    }
  } else {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao enviar arquivo']);
  }
}

function marcarComoLida() {
  validarSessao();
  global $conn;
  $mensagem_id = intval($_POST['mensagem_id'] ?? 0);

  if (empty($mensagem_id)) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'mensagem_id obrigatório']);
    return;
  }

  $query = $conn->prepare("UPDATE mensagens SET lida = TRUE WHERE id = ?");
  $query->bind_param("i", $mensagem_id);

  if ($query->execute()) {
    echo json_encode(['sucesso' => true]);
  } else {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao atualizar mensagem']);
  }
}
?>
