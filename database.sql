-- Banco de dados da loja TechStore
CREATE DATABASE IF NOT EXISTS loja_db
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE loja_db;

-- categorias dos produtos (1 categoria tem varios produtos)
CREATE TABLE categorias (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(60) NOT NULL UNIQUE
);

-- clientes da loja (1 cliente pode ter varias compras)
CREATE TABLE clientes (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nome        VARCHAR(120) NOT NULL,
  cpf         CHAR(11)     NOT NULL UNIQUE,
  email       VARCHAR(120) NOT NULL UNIQUE,
  telefone    VARCHAR(20),
  cep         CHAR(8)      NOT NULL,
  logradouro  VARCHAR(150),
  numero      VARCHAR(10),
  bairro      VARCHAR(80),
  cidade      VARCHAR(80),
  uf          CHAR(2),
  criado_em   DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- produtos (cada produto pertence a uma categoria)
CREATE TABLE produtos (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT NOT NULL,
  nome         VARCHAR(120)  NOT NULL,
  descricao    TEXT,
  preco        DECIMAL(10,2) NOT NULL,
  estoque      INT NOT NULL DEFAULT 0,
  peso_kg      DECIMAL(6,3) NOT NULL DEFAULT 0.5,
  imagem       VARCHAR(255),
  FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

-- compras (cada compra pertence a um cliente)
CREATE TABLE compras (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id  INT NOT NULL,
  data_compra DATETIME DEFAULT CURRENT_TIMESTAMP,
  subtotal    DECIMAL(10,2) NOT NULL,
  frete       DECIMAL(10,2) NOT NULL,
  total       DECIMAL(10,2) NOT NULL,
  cep_entrega CHAR(8) NOT NULL,
  endereco_entrega VARCHAR(255) NOT NULL,
  status ENUM('Pendente','Pago','Enviado','Entregue') DEFAULT 'Pendente',
  FOREIGN KEY (cliente_id) REFERENCES clientes(id)
);

-- itens de cada compra (liga compras e produtos: relacionamento N:N)
CREATE TABLE itens_compra (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  compra_id      INT NOT NULL,
  produto_id     INT NOT NULL,
  quantidade     INT NOT NULL,
  preco_unitario DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (compra_id)  REFERENCES compras(id) ON DELETE CASCADE,
  FOREIGN KEY (produto_id) REFERENCES produtos(id)
);

-- dados de exemplo
INSERT INTO categorias (nome) VALUES ('Celulares'), ('Notebooks'), ('Acessórios');
INSERT INTO produtos (categoria_id, nome, descricao, preco, estoque, peso_kg) VALUES
 (1, 'Smartphone X10', '128GB, tela 6.5"', 1499.90, 10, 0.4),
 (2, 'Notebook Pro 15', 'i5, 16GB RAM, SSD 512GB', 3899.00, 5, 2.1),
 (3, 'Fone Bluetooth', 'Cancelamento de ruído', 199.90, 30, 0.2);
