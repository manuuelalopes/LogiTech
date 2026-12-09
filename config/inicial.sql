CREATE TYPE prioridade_chamado AS ENUM('Baixa', 'Media', 'Alta');
CREATE TYPE status_chamado AS ENUM('Aberto', 'Andamento', 'Concluido');

CREATE TABLE IF NOT EXISTS chamados(
    id SERIAL PRIMARY KEY,
    titulo VARCHAR(120) NOT NULL,
    descricao TEXT NOT NULL, 
    prioridade prioridade_chamado NOT NULL DEFAULT 'Media',
    status status_chamado NOT NULL DEFAULT 'Aberto', 
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
);

INSERT INTO chamados(titulo, descricao, prioridade, status) VALUES(
    'servidor de arquivos offline',
    'não acessa \\SRV00',
    'Alta',
    'Aberto'
),
(
    'Troca de teclado',
    'Teclado númerico do funcionario não funciona',
    'Baixa',
    'Concluido'
);