

-- Tabela de usuários (Alunos e Monitores)
CREATE TABLE IF NOT EXISTS usuarios (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(120) UNIQUE NOT NULL,
  senha VARCHAR(255) NOT NULL,
  tipo ENUM('aluno', 'monitor') NOT NULL,
  disciplina VARCHAR(100),
  avatar VARCHAR(255),
  ativo BOOLEAN DEFAULT TRUE,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de conversas (entre dois usuários)
CREATE TABLE IF NOT EXISTS conversas (
  id INT PRIMARY KEY AUTO_INCREMENT,
  usuario1_id INT NOT NULL,
  usuario2_id INT NOT NULL,
  criada_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario1_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (usuario2_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  UNIQUE KEY unique_conversa (usuario1_id, usuario2_id),
  INDEX idx_usuario1 (usuario1_id),
  INDEX idx_usuario2 (usuario2_id)
);

-- Tabela de mensagens
CREATE TABLE IF NOT EXISTS mensagens (
  id INT PRIMARY KEY AUTO_INCREMENT,
  conversa_id INT NOT NULL,
  remetente_id INT NOT NULL,
  conteudo TEXT,
  tipo ENUM('texto', 'imagem') DEFAULT 'texto',
  imagem_url VARCHAR(500),
  lida BOOLEAN DEFAULT FALSE,
  criada_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (conversa_id) REFERENCES conversas(id) ON DELETE CASCADE,
  FOREIGN KEY (remetente_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  INDEX idx_conversa (conversa_id),
  INDEX idx_remetente (remetente_id),
  INDEX idx_lida (lida),
  INDEX idx_criada (criada_em)
);

-- Inserir dados de teste
INSERT INTO usuarios (nome, email, senha, tipo, disciplina) VALUES
('Monitor João', 'joao@monitor.com', SHA2('123456', 256), 'monitor', 'Matemática'),
('Monitor Maria', 'maria@monitor.com', SHA2('123456', 256), 'monitor', 'Português'),
('Aluno Pedro', 'pedro@aluno.com', SHA2('123456', 256), 'aluno', 'Matemática'),
('Aluno Ana', 'ana@aluno.com', SHA2('123456', 256), 'aluno', 'Português'),
('Aluno Carlos', 'carlos@aluno.com', SHA2('123456', 256), 'aluno', 'Matemática');
