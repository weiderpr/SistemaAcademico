-- Script de criação do banco de dados e tabelas - Gestão de Alunos

CREATE DATABASE IF NOT EXISTS gestao_alunos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestao_alunos;

-- 1. Instituições
CREATE TABLE IF NOT EXISTS instituicoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    endereco TEXT NOT NULL,
    cnpj VARCHAR(20) NOT NULL UNIQUE,
    logotipo_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Usuários (Admin, Coordenadores, Professores, etc)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    instituicao_id INT NOT NULL,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    papel ENUM('admin', 'coordenador', 'coordenador_pedagogico', 'psicologo', 'assistente_social', 'pedagogo', 'professor') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (instituicao_id) REFERENCES instituicoes(id) ON DELETE CASCADE
);

-- 3. Cursos
CREATE TABLE IF NOT EXISTS cursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    instituicao_id INT NOT NULL,
    nome VARCHAR(255) NOT NULL,
    periodo_funcionamento VARCHAR(100) NOT NULL,
    qtd_bimestres INT NOT NULL DEFAULT 4,
    nota_maxima DECIMAL(5,2) NOT NULL DEFAULT 100.00,
    nota_media DECIMAL(5,2) NOT NULL DEFAULT 60.00,
    coordenador_id INT,
    sub_coordenador_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (instituicao_id) REFERENCES instituicoes(id) ON DELETE CASCADE,
    FOREIGN KEY (coordenador_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    FOREIGN KEY (sub_coordenador_id) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- 4. Relação Curso <-> Usuários (Acesso aos cursos)
CREATE TABLE IF NOT EXISTS curso_usuario (
    curso_id INT NOT NULL,
    usuario_id INT NOT NULL,
    PRIMARY KEY (curso_id, usuario_id),
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- 5. Séries / Turmas (Mantidas para histórico mesmo após finalizadas)
CREATE TABLE IF NOT EXISTS series (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_id INT NOT NULL,
    instituicao_id INT NOT NULL,
    ano INT NOT NULL,
    status ENUM('aberta', 'finalizada') DEFAULT 'aberta',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE,
    FOREIGN KEY (instituicao_id) REFERENCES instituicoes(id) ON DELETE CASCADE
);

-- 6. Alunos (Dados Cadastrais Únicos)
CREATE TABLE IF NOT EXISTS alunos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(50) NOT NULL UNIQUE,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    telefone VARCHAR(50),
    endereco TEXT,
    foto_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 7. Relação Aluno <-> Série (Histórico de Progressão)
CREATE TABLE IF NOT EXISTS aluno_serie (
    aluno_id INT NOT NULL,
    serie_id INT NOT NULL,
    data_vinculo TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (aluno_id, serie_id),
    FOREIGN KEY (aluno_id) REFERENCES alunos(id) ON DELETE CASCADE,
    FOREIGN KEY (serie_id) REFERENCES series(id) ON DELETE CASCADE
);

-- Inserindo um Admin inicial padrão (Senha: 'admin123')
-- Nota: O hash da senha deve ser gerado pelo PHP password_hash, o hash abaixo é o equivalente bcrypt de 'admin123'
INSERT INTO instituicoes (nome, endereco, cnpj) VALUES ('Instituição de Exemplo', 'Rua Exemplo, 123', '00.000.000/0001-00')
ON DUPLICATE KEY UPDATE id=id;

INSERT INTO usuarios (instituicao_id, nome, email, senha_hash, papel) 
VALUES (1, 'Administrador do Sistema', 'admin@gestaoalunos.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE id=id;
