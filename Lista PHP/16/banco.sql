CREATE DATABASE IF NOT EXISTS loja CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE loja;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL
);

-- dados de exemplo (opcional)
INSERT INTO usuarios (nome, email, telefone) VALUES
    ('Maria Silva', 'maria@email.com', '47 99999-1111'),
    ('João Souza', 'joao@email.com', '47 99999-2222');
