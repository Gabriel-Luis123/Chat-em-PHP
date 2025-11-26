<?php
require_once 'config.php';

// Verificar se usuário está autenticado
if (!isset($_SESSION['usuario_id'])) {
  header('Location: index.php');
  exit;
}

$usuario_id = $_SESSION['usuario_id'];
$usuario_nome = $_SESSION['usuario_nome'];
$usuario_tipo = $_SESSION['usuario_tipo'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chat - Monitoria</title>
  <style>
    :root {
      --primary: #6366f1;
      --primary-dark: #4f46e5;
      --secondary: #8b5cf6;
      --background: #ffffff;
      --surface: #f9fafb;
      --surface-dark: #f3f4f6;
      --sidebar-bg: #111827;
      --text-primary: #1f2937;
      --text-secondary: #6b7280;
      --text-light: #9ca3af;
      --border: #e5e7eb;
      --border-dark: #d1d5db;
      --message-sent: #dbeafe;
      --message-received: #f3f4f6;
      --shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
      --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
      background: var(--background);
      color: var(--text-primary);
      overflow: hidden;
    }

    .chat-container {
      display: flex;
      height: 100vh;
      width: 100%;
    }

    /* SIDEBAR - CONTATOS */
    .sidebar {
      width: 320px;
      background: var(--sidebar-bg);
      display: flex;
      flex-direction: column;
      border-right: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-header {
      padding: 16px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-header h1 {
      font-size: 20px;
      font-weight: 700;
      color: #ffffff;
      margin-bottom: 4px;
    }

    .sidebar-header p {
      font-size: 12px;
      color: rgba(255, 255, 255, 0.6);
    }

    .search-box {
      padding: 12px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .search-box input {
      width: 100%;
      padding: 10px 12px;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 8px;
      color: #ffffff;
      font-size: 14px;
      transition: all 0.2s;
    }

    .search-box input::placeholder {
      color: rgba(255, 255, 255, 0.5);
    }

    .search-box input:focus {
      outline: none;
      background: rgba(255, 255, 255, 0.15);
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
    }

    .contacts-list {
      flex: 1;
      overflow-y: auto;
      padding: 8px;
    }

    .contact-item {
      padding: 12px;
      margin-bottom: 4px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 10px;
      cursor: pointer;
      transition: all 0.2s;
      display: flex;
      align-items: center;
      gap: 12px;
      color: #ffffff;
    }

    .contact-item:hover {
      background: rgba(99, 102, 241, 0.15);
      border-color: rgba(99, 102, 241, 0.3);
      transform: translateX(4px);
    }

    .contact-item.active {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      border-color: var(--primary);
    }

    .contact-avatar {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      font-weight: 600;
      flex-shrink: 0;
      border: 2px solid rgba(255, 255, 255, 0.2);
      color: #ffffff;
    }

    .contact-info {
      flex: 1;
      min-width: 0;
    }

    .contact-name {
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 4px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .contact-discipline {
      font-size: 12px;
      color: rgba(255, 255, 255, 0.6);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .contact-unread {
      width: 20px;
      height: 20px;
      background: var(--primary);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      font-weight: 700;
      color: #ffffff;
      flex-shrink: 0;
    }

    .sidebar-footer {
      padding: 12px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      display: flex;
      gap: 8px;
    }

    .btn-logout {
      flex: 1;
      padding: 10px;
      background: rgba(239, 68, 68, 0.2);
      border: 1px solid rgba(239, 68, 68, 0.3);
      color: #fca5a5;
      border-radius: 8px;
      cursor: pointer;
      font-size: 13px;
      font-weight: 600;
      transition: all 0.2s;
    }

    .btn-logout:hover {
      background: rgba(239, 68, 68, 0.3);
      border-color: rgba(239, 68, 68, 0.5);
    }

    /* MAIN CHAT AREA */
    .chat-main {
      flex: 1;
      display: flex;
      flex-direction: column;
      background: var(--background);
    }

    .chat-header {
      padding: 16px 20px;
      background: var(--background);
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: var(--shadow);
    }

    .chat-header-left {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .chat-header-avatar {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      font-weight: 600;
      border: 2px solid var(--border);
      color: #ffffff;
    }

    .chat-header-info h2 {
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 4px;
    }

    .chat-header-info p {
      font-size: 12px;
      color: var(--text-secondary);
    }

    .chat-messages {
      flex: 1;
      overflow-y: auto;
      padding: 20px;
      display: flex;
      flex-direction: column;
      gap: 12px;
      background: var(--surface);
    }

    .chat-empty {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100%;
      color: var(--text-secondary);
      font-size: 16px;
      text-align: center;
    }

    .message-group {
      display: flex;
      gap: 8px;
      align-items: flex-end;
      margin-bottom: 8px;
    }

    .message-group.sent {
      justify-content: flex-end;
    }

    .message-avatar {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--secondary), var(--primary));
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      font-weight: 600;
      color: #ffffff;
      flex-shrink: 0;
    }

    .message-bubble {
      max-width: 50%;
      padding: 10px 14px;
      border-radius: 12px;
      word-wrap: break-word;
      animation: messageIn 0.3s ease-out;
    }

    @keyframes messageIn {
      from {
        opacity: 0;
        transform: translateY(8px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .message-bubble.received {
      background: var(--message-received);
      color: var(--text-primary);
    }

    .message-bubble.sent {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: #ffffff;
    }

    .message-image {
      max-width: 100%;
      border-radius: 8px;
      margin-bottom: 8px;
      border: 1px solid var(--border);
    }

    .message-time {
      font-size: 11px;
      margin-top: 4px;
      opacity: 0.7;
    }

    .message-date-separator {
      text-align: center;
      margin: 16px 0;
      font-size: 12px;
      color: var(--text-secondary);
      font-weight: 500;
    }

    .date-badge {
      background: var(--primary);
      color: #ffffff;
      padding: 4px 8px;
      border-radius: 4px;
    }

    /* INPUT AREA */
    .chat-input-area {
      padding: 16px 20px;
      background: var(--background);
      border-top: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .file-preview {
      padding: 12px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 8px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .file-preview-image {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 6px;
      border: 1px solid var(--border);
    }

    .file-preview-info {
      flex: 1;
      min-width: 0;
    }

    .file-preview-name {
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 4px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .file-preview-size {
      font-size: 11px;
      color: var(--text-secondary);
    }

    .btn-remove-file {
      padding: 6px 10px;
      background: #fee2e2;
      color: #dc2626;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 12px;
      font-weight: 600;
      transition: all 0.2s;
    }

    .btn-remove-file:hover {
      background: #fecaca;
    }

    .input-form {
      display: flex;
      gap: 8px;
      align-items: flex-end;
    }

    .file-input-wrapper {
      position: relative;
    }

    .btn-attach {
      width: 40px;
      height: 40px;
      border: none;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      border-radius: 8px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #ffffff;
      font-size: 18px;
      transition: all 0.2s;
    }

    .btn-attach:hover {
      transform: scale(1.05);
    }

    input[type="file"] {
      display: none;
    }

    #messageInput {
      flex: 1;
      padding: 10px 14px;
      border: 1px solid var(--border);
      border-radius: 8px;
      font-size: 14px;
      font-family: inherit;
      resize: none;
      max-height: 100px;
      transition: all 0.2s;
    }

    #messageInput:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .btn-send {
      width: 40px;
      height: 40px;
      border: none;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      border-radius: 8px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #ffffff;
      font-size: 18px;
      transition: all 0.2s;
    }

    .btn-send:hover:not(:disabled) {
      transform: scale(1.05);
    }

    .btn-send:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }

    /* SCROLLBAR */
    .contacts-list::-webkit-scrollbar,
    .chat-messages::-webkit-scrollbar {
      width: 6px;
    }

    .contacts-list::-webkit-scrollbar-track,
    .chat-messages::-webkit-scrollbar-track {
      background: transparent;
    }

    .contacts-list::-webkit-scrollbar-thumb {
      background: rgba(255, 255, 255, 0.2);
      border-radius: 3px;
    }

    .contacts-list::-webkit-scrollbar-thumb:hover {
      background: rgba(255, 255, 255, 0.3);
    }

    .chat-messages::-webkit-scrollbar-thumb {
      background: rgba(0, 0, 0, 0.1);
      border-radius: 3px;
    }

    .chat-messages::-webkit-scrollbar-thumb:hover {
      background: rgba(0, 0, 0, 0.15);
    }

    /* RESPONSIVO */
    @media (max-width: 768px) {
      .sidebar {
        width: 280px;
      }

      .message-bubble {
        max-width: 70%;
      }
    }
  </style>
</head>
<body>
  <div class="chat-container">
    <!-- SIDEBAR -->
    <div class="sidebar">
      <div class="sidebar-header">
        <h1>Conversas</h1>
        <p><?php echo ucfirst($usuario_tipo); ?></p>
      </div>

      <div class="search-box">
        <input type="text" id="searchInput" placeholder="Pesquisar...">
      </div>

      <div class="contacts-list" id="contactsList">
        <!-- Contatos carregados via JS -->
      </div>

      <div class="sidebar-footer">
        <button class="btn-logout" onclick="logout()">Sair</button>
      </div>
    </div>

    <!-- MAIN CHAT -->
    <div class="chat-main">
      <div class="chat-header">
        <div class="chat-header-left">
          <div class="chat-header-avatar" id="headerAvatar">👤</div>
          <div class="chat-header-info">
            <h2 id="headerName">Selecione um contato</h2>
            <p id="headerType">Escolha uma conversa para começar</p>
          </div>
        </div>
      </div>

      <div class="chat-messages" id="messagesContainer">
        <div class="chat-empty">
          <p>📬 Selecione um contato para começar a conversar</p>
        </div>
      </div>

      <div class="chat-input-area">
        <div id="filePreview" class="file-preview" style="display: none;">
          <img id="previewImage" class="file-preview-image" alt="">
          <div class="file-preview-info">
            <div class="file-preview-name" id="previewName"></div>
            <div class="file-preview-size" id="previewSize"></div>
          </div>
          <button class="btn-remove-file" onclick="removeFilePreview()">Remover</button>
        </div>

        <form class="input-form" id="messageForm" onsubmit="sendMessage(event)">
          <div class="file-input-wrapper">
            <button type="button" class="btn-attach" onclick="document.getElementById('fileInput').click()" title="Enviar imagem">
              📎
            </button>
            <input type="file" id="fileInput" accept="image/*" onchange="handleFileSelect(event)">
          </div>

          <input type="text" id="messageInput" placeholder="Digite sua mensagem..." autocomplete="off">

          <button type="submit" class="btn-send" title="Enviar mensagem">
            ✈️
          </button>
        </form>
      </div>
    </div>
  </div>

  <script>
    let currentContactId = null;
    let currentConversaId = null;
    let selectedFile = null;
    let messageRefreshInterval = null;
    let lastMessageTimestamp = null;

    const userId = <?php echo json_encode($usuario_id); ?>;
    const userName = <?php echo json_encode($usuario_nome); ?>;

    document.addEventListener('DOMContentLoaded', () => {
      loadContacts();
      setupEventListeners();
    });

    function setupEventListeners() {
      const searchInput = document.getElementById('searchInput');
      if (searchInput) {
        searchInput.addEventListener('input', filterContacts);
      }
    }

    async function loadContacts() {
      try {
        const response = await fetch('api.php?action=obterContatos');
        const data = await response.json();

        if (data.sucesso) {
          renderContacts(data.contatos);
        }
      } catch (error) {
        console.error('[v0] Erro ao carregar contatos:', error);
      }
    }

    function renderContacts(contatos) {
      const container = document.getElementById('contactsList');
      if (!contatos || contatos.length === 0) {
        container.innerHTML = '<div class="chat-empty" style="height: auto; padding: 20px; font-size: 14px;">Nenhum contato disponível</div>';
        return;
      }

      container.innerHTML = contatos.map(contato => {
        const initials = contato.nome.split(' ').map(n => n[0]).join('').toUpperCase();
        const unreadBadge = contato.nao_lidas > 0 ? `<div class="contact-unread">${contato.nao_lidas}</div>` : '';

        return `
          <div class="contact-item" data-id="${contato.id}" data-name="${contato.nome.toLowerCase()}" onclick="selectContact(${contato.id}, '${contato.nome}', '${contato.disciplina || 'Sem disciplina'}')">
            <div class="contact-avatar">${initials}</div>
            <div class="contact-info">
              <div class="contact-name">${contato.nome}</div>
              <div class="contact-discipline">${contato.disciplina || 'Sem disciplina'}</div>
            </div>
            ${unreadBadge}
          </div>
        `;
      }).join('');
    }

    function filterContacts() {
      const searchTerm = document.getElementById('searchInput').value.toLowerCase();
      const items = document.querySelectorAll('.contact-item');

      items.forEach(item => {
        const name = item.dataset.name;
        item.style.display = name.includes(searchTerm) ? 'flex' : 'none';
      });
    }

    async function selectContact(contactId, nome, disciplina) {
      currentContactId = contactId;

      document.querySelectorAll('.contact-item').forEach(item => item.classList.remove('active'));
      document.querySelector(`[data-id="${contactId}"]`).classList.add('active');

      if (messageRefreshInterval) clearInterval(messageRefreshInterval);

      try {
        // Obter mensagens para criar/atualizar conversa
        await loadMessages();

        messageRefreshInterval = setInterval(() => {
          checkForNewMessages();
        }, 3000); // Aumentado para 3 segundos e mais inteligente

        updateChatHeader(contactId, nome, disciplina);
      } catch (error) {
        console.error('[v0] Erro ao selecionar contato:', error);
      }
    }

    async function loadMessages() {
      try {
        const response = await fetch('api.php?action=obterMensagens&usuario_id=' + currentContactId);
        const data = await response.json();

        if (data.sucesso) {
          currentConversaId = data.conversa_id;
          lastMessageTimestamp = null;
          renderMessages(data.mensagens);
        }
      } catch (error) {
        console.error('[v0] Erro ao carregar mensagens:', error);
      }
    }

    async function checkForNewMessages() {
      try {
        const url = lastMessageTimestamp 
          ? `api.php?action=obterMensagens&usuario_id=${currentContactId}&desde=${lastMessageTimestamp}`
          : `api.php?action=obterMensagens&usuario_id=${currentContactId}`;
          
        const response = await fetch(url);
        const data = await response.json();

        if (data.sucesso && data.mensagens.length > 0) {
          // Se há novas mensagens, recarrega tudo
          if (data.mensagens.some(m => m.criada_em > (lastMessageTimestamp || '1970-01-01'))) {
            await loadMessages();
          }
        }
      } catch (error) {
        console.error('[v0] Erro ao verificar novas mensagens:', error);
      }
    }

    async function loadMessagesUpdate() {
      await loadMessages();
    }

    function renderMessages(mensagens) {
      const container = document.getElementById('messagesContainer');

      if (!mensagens || mensagens.length === 0) {
        container.innerHTML = '<div class="chat-empty"><p>📬 Nenhuma mensagem ainda</p></div>';
        return;
      }

      if (mensagens.length > 0) {
        lastMessageTimestamp = mensagens[mensagens.length - 1].criada_em;
      }

      let html = '';
      let lastDate = null;

      mensagens.forEach((msg, index) => {
        const isSent = msg.remetente_id === userId;
        const hora = msg.hora || '00:00';
        const dataMensagem = msg.criada_em?.substring(0, 10);

        console.log("[v0] Mensagem:", msg.criada_em, "Data formatada:", formatDate(msg.criada_em));

        if (lastDate !== dataMensagem) {
          lastDate = dataMensagem;
          const dataFormatada = formatDate(msg.criada_em);
          html += `<div class="message-date-separator"><span class="date-badge">${dataFormatada}</span></div>`;
        }

        if (msg.tipo === 'imagem' && msg.imagem_url) {
          html += `
            <div class="message-group ${isSent ? 'sent' : ''}">
              ${!isSent ? '<div class="message-avatar">👤</div>' : ''}
              <div class="message-bubble ${isSent ? 'sent' : 'received'}">
                <img src="${msg.imagem_url}" class="message-image" alt="Imagem" loading="lazy">
                <div class="message-time">${hora}</div>
              </div>
              ${isSent ? '<div class="message-avatar">👤</div>' : ''}
            </div>
          `;
        } else {
          html += `
            <div class="message-group ${isSent ? 'sent' : ''}">
              ${!isSent ? '<div class="message-avatar">👤</div>' : ''}
              <div class="message-bubble ${isSent ? 'sent' : 'received'}">
                <div>${escapeHtml(msg.conteudo)}</div>
                <div class="message-time">${hora}</div>
              </div>
              ${isSent ? '<div class="message-avatar">👤</div>' : ''}
            </div>
          `;
        }
      });

      container.innerHTML = html;
      container.scrollTop = container.scrollHeight;
    }

    async function sendMessage(e) {
      e.preventDefault();

      if (!currentConversaId) {
        alert('Selecione um contato primeiro');
        return;
      }

      if (selectedFile) {
        await sendImage();
        return;
      }

      const input = document.getElementById('messageInput');
      const message = input.value.trim();

      if (!message) return;

      try {
        const formData = new FormData();
        formData.append('conversa_id', currentConversaId);
        formData.append('conteudo', message);

        const response = await fetch('api.php?action=enviarMensagem', {
          method: 'POST',
          body: formData
        });

        const data = await response.json();

        if (data.sucesso) {
          input.value = '';
          loadMessagesUpdate();
        } else {
          alert('Erro: ' + data.erro);
        }
      } catch (error) {
        console.error('[v0] Erro ao enviar mensagem:', error);
      }
    }

    function handleFileSelect(e) {
      selectedFile = e.target.files[0];
      if (!selectedFile) return;

      const preview = document.getElementById('filePreview');
      const previewImage = document.getElementById('previewImage');
      const previewName = document.getElementById('previewName');
      const previewSize = document.getElementById('previewSize');

      previewImage.src = URL.createObjectURL(selectedFile);
      previewName.textContent = selectedFile.name;
      previewSize.textContent = (selectedFile.size / 1024 / 1024).toFixed(2) + ' MB';
      preview.style.display = 'flex';
    }

    function removeFilePreview() {
      selectedFile = null;
      document.getElementById('fileInput').value = '';
      document.getElementById('filePreview').style.display = 'none';
    }

    async function sendImage() {
      if (!currentConversaId || !selectedFile) {
        alert('Erro ao enviar imagem');
        return;
      }

      try {
        const formData = new FormData();
        formData.append('conversa_id', currentConversaId);
        formData.append('imagem', selectedFile);

        const response = await fetch('api.php?action=enviarImagem', {
          method: 'POST',
          body: formData
        });

        const data = await response.json();

        if (data.sucesso) {
          removeFilePreview();
          loadMessagesUpdate();
        } else {
          alert('Erro: ' + data.erro);
        }
      } catch (error) {
        console.error('[v0] Erro ao enviar imagem:', error);
      }
    }

    function escapeHtml(text) {
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
    }

    function formatDate(dateString) {
      if (!dateString) return 'Data inválida';
      
      const [dia, mes, ano] = dateString.split('/');
      const msgDate = new Date(ano, mes - 1, dia);
      
      const today = new Date();
      today.setHours(0, 0, 0, 0);
      
      const yesterday = new Date(today);
      yesterday.setDate(yesterday.getDate() - 1);
      
      msgDate.setHours(0, 0, 0, 0);
      
      if (msgDate.getTime() === today.getTime()) {
        return 'Hoje';
      } else if (msgDate.getTime() === yesterday.getTime()) {
        return 'Ontem';
      } else {
        const meses = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
        const dias = ['dom', 'seg', 'ter', 'qua', 'qui', 'sex', 'sab'];
        const diaSemana = dias[msgDate.getDay()];
        const diaNum = String(msgDate.getDate()).padStart(2, '0');
        const mes = meses[msgDate.getMonth()];
        return `${diaSemana}, ${diaNum} de ${mes}`;
      }
    }

    function updateChatHeader(contactId, nome, disciplina) {
      // Encontrar contato na lista para pegar dados
      document.getElementById('headerAvatar').textContent = nome.split(' ').map(n => n[0]).join('').toUpperCase();
      document.getElementById('headerName').textContent = nome;
      document.getElementById('headerType').textContent = disciplina;
    }

    function logout() {
      if (confirm('Tem certeza que deseja sair?')) {
        fetch('api.php?action=logout').then(() => {
          window.location.href = 'index.php';
        });
      }
    }
  </script>
</body>
</html>
