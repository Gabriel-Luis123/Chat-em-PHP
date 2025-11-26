# 🎓 Chat de Monitoria - Sistema Completo

Um sistema de chat moderno e sofisticado para comunicação entre monitores e alunos, com design profissional, envio de imagens e histórico de mensagens.

## ✨ Funcionalidades

- ✅ Autenticação segura (Monitores e Alunos)
- ✅ Lista de contatos por disciplina
- ✅ Envio de mensagens em tempo real
- ✅ Envio de imagens (até 5 MB)
- ✅ Busca de contatos
- ✅ Histórico completo de mensagens
- ✅ Indicador de mensagens não lidas
- ✅ Design moderno, responsivo e sofisticado
- ✅ Interface dark/light com gradientes

## 📋 Requisitos

- **PHP:** 7.4 ou superior
- **MySQL:** 5.7 ou superior
- **Navegador:** Moderno (Chrome, Firefox, Safari, Edge)

## 🚀 Instalação Rápida

### 1. Preparar o Banco de Dados

Abra o phpMyAdmin ou acesse MySQL e execute:

\`\`\`sql
-- Opção 1: No phpMyAdmin - importar o arquivo database.sql
-- Opção 2: No terminal:
mysql -u root -p < database.sql
\`\`\`

### 2. Configurar Credenciais (config.php)

Edite `config.php` e configure suas credenciais do MySQL:

\`\`\`php
define('DB_HOST', 'localhost');      // Host do MySQL
define('DB_USER', 'root');           // Usuário MySQL
define('DB_PASS', '');               // Senha MySQL (deixe vazio se não tiver)
define('DB_NAME', 'chat_monitoria'); // Nome do banco
\`\`\`

### 3. Criar Pasta de Uploads

Na raiz do projeto, crie a pasta para armazenar imagens:

\`\`\`bash
mkdir uploads
chmod 755 uploads
\`\`\`

### 4. Acessar o Sistema

Acesse no navegador:
\`\`\`
http://localhost/seu-projeto-chat
\`\`\`

## 👥 Dados de Teste

### Monitores
| Email | Senha | Disciplina |
|-------|-------|-----------|
| joao@monitor.com | 123456 | Matemática |
| maria@monitor.com | 123456 | Português |

### Alunos
| Email | Senha | Disciplina |
|-------|-------|-----------|
| pedro@aluno.com | 123456 | Matemática |
| ana@aluno.com | 123456 | Português |
| carlos@aluno.com | 123456 | Matemática |

## 📁 Estrutura do Projeto

\`\`\`
chat-monitoria/
├── config.php              # Configurações do banco de dados
├── api.php                 # Backend - API REST
├── index.php               # Página de login
├── chat.php                # Interface do chat (frontend)
├── database.sql            # Script de criação do banco
├── uploads/                # Pasta para imagens (criar manualmente)
└── README.md               # Este arquivo
\`\`\`

## 🎯 Como Usar

1. **Fazer Login:** Entre com email e senha de teste
2. **Selecionar Contato:** Clique em um contato na sidebar esquerda
3. **Enviar Mensagem:** 
   - Digite a mensagem e clique em "✈️"
   - Ou use Enter (Shift+Enter para quebra de linha)
4. **Enviar Imagem:**
   - Clique em "📎"
   - Selecione uma imagem (PNG, JPG, GIF, WebP)
   - Clique em "✈️"
5. **Pesquisar:** Use a barra de busca para filtrar contatos
6. **Sair:** Clique em "Sair" no rodapé da sidebar

## 🔒 Segurança

- Senhas hasheadas com **SHA2(256)**
- Validação de sessão em todas as requisições
- Sanitização de entrada HTML
- Validação de tipos de arquivo para uploads
- Limite de tamanho: **5 MB por imagem**

## ⚙️ Limitações

- **Imagens:** JPEG, PNG, GIF, WebP (máx. 5 MB)
- **Atualização de mensagens:** A cada 2 segundos
- **Caracteres:** Sem limite, mas recomendado < 5000 por mensagem

## 🛠️ Troubleshooting

### Erro "Erro na conexão"
- Verifique se o MySQL está rodando
- Confira as credenciais em `config.php`
- Verifique se o banco `chat_monitoria` existe

### Erro "Pasta uploads não existe"
\`\`\`bash
mkdir uploads
chmod 755 uploads
\`\`\`

### Imagens não aparecem
- Verifique permissões: `chmod 755 uploads`
- Certifique-se que o servidor pode escrever na pasta
- Tamanho da imagem não ultrapassa 5 MB

### Login não funciona
- Confirme que o `database.sql` foi executado
- Verifique a senha: `123456` (padrão nos testes)
- Certifique-se de usar email correto

## 🌟 Dicas

- **Monitores veem:** Alunos da mesma disciplina
- **Alunos veem:** Todos os monitores da sua disciplina
- **Mensagens:** Carregadas automaticamente a cada 2 segundos
- **Histórico:** Completo e permanente (armazenado no banco)

## 📞 Suporte

Em caso de problemas:
1. Verifique o console do navegador (F12)
2. Confira as logs do PHP no servidor
3. Revise este README e o arquivo `config.php`

---

**Desenvolvido com ❤️ para sistemas de monitoria educacional**
