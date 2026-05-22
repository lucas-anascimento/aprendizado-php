CREATE DATABASE IF NOT EXISTS chocolates_nobre;
USE chocolates_nobre;

CREATE TABLE cliente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL,
    cpf VARCHAR (15) NOT NULL,
    email VARCHAR (50) NOT NULL,
    senha VARCHAR(255) NOT NULL,
    
);

CREATE TABLE categoria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR (50) NOT NULL
);

CREATE TABLE marca (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR (50) NOT NULL
);

CREATE TABLE produto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR (100) NOT NULL,
    descricao VARCHAR (255),
    preco DECIMAL (10,2),
    imagem VARCHAR (255),
    qtd_estoque INT NOT NULL,
    marcaId INT NOT NULL,
    categoriaId INT NOT NULL,
    FOREIGN KEY (marcaId) REFERENCES marca(id),
    FOREIGN KEY (categoriaId) REFERENCES categoria(id)
);

CREATE TABLE estado (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_estado VARCHAR (60) NOT NULL,
    sigla_estado VARCHAR (20) NOT NULL
);

CREATE TABLE cidade (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_cidade VARCHAR (100) NOT NULL,
    estadoId INT,
    FOREIGN KEY (estadoId) REFERENCES estado (id)
);

CREATE TABLE endereco (
    id INT AUTO_INCREMENT PRIMARY KEY,
    logradouro VARCHAR (60) NOT NULL,
    nome VARCHAR (100) NOT NULL,
    numero INT NOT NULL,
    cep VARCHAR (100) NOT NULL,
    cidadeId INT NOT NULL,
    estadoId INT NOT NULL,
    FOREIGN KEY (cidadeId) REFERENCES cidade (id),
    FOREIGN KEY (estadoId) REFERENCES estado (id)
);

CREATE TABLE carrinho (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quantidade INT NOT NULL,
    data_adicao DATE
    clienteId INT NOT NULL,
    produtoId INT NOT NULL,
    FOREIGN KEY (clienteId) REFERENCES cliente (id),
    FOREIGN KEY (produtoId) REFERENCES produto (id)
);

CREATE TABLE status (
    id INT AUTO_INCREMENT PRIMARY KEY,
    status_do_pedido VARCHAR (60) NOT NULL
);

CREATE TABLE pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_pedido VARCHAR (20) NOT NULL,
    data_compra DATE NOT NULL,
    clienteId INT NOT NULL,
    carrinhoId INT NOT NULL,
    statusId INT NOT NULL,
    FOREIGN KEY (clienteId) REFERENCES cliente (id),
    FOREIGN KEY (carrinhoId) REFERENCES carrinho (id),
    FOREIGN KEY (statusId) REFERENCES status (id)
);

CREATE TABLE itens_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,

    pedidoId INT NOT NULL,
    produtoId INT NOT NULL,

    quantidade INT NOT NULL,
    preco_unitario DECIMAL(10,2) NOT NULL,

    FOREIGN KEY (pedidoId) REFERENCES pedido(id),
    FOREIGN KEY (produtoId) REFERENCES produto(id)
);


CREATE TABLE entrega (
    id INT AUTO_INCREMENT PRIMARY KEY,
    status_entrega VARCHAR (60) NOT NULL,
    enderecoId INT NOT NULL,
    compraId INT NOT NULL,
    FOREIGN KEY (enderecoId) REFERENCES endereco (id),
    FOREIGN KEY (compraId) REFERENCES compra (id)
);


CREATE TABLE faleConosco (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR (100) NOT NULL,
    email VARCHAR (100) NOT NULL,
    assunto VARCHAR (100) NOT NULL,
    mensagem VARCHAR (255),
    status VARCHAR(50) NOT NULL DEFAULT 'Pendente'
);




INSERT INTO produto (nome, descricao, preco, imagem, qtd_estoque, marcaId, categoriaId) 
VALUES 
("Barra de Chocolate ao Leite Suflair 80g - Nestlé", "A Barra de Chocolate Suflair ao Leite 80g - Nestlé é um chocolate aerado que derrete suavemente na boca, com fórmula cremosa e sabor ao leite.", 9.99, "produto1.png", 100, 1, 1),
("Barra de Chocolate ao Leite Garoto 80g", "A Barra de Chocolate ao Leite Garoto 80g é um clássico da marca Garoto, reconhecida pela qualidade e sabor marcante.", 8.99, "produto2.png", 100, 2, 1),
("Barra de Chocolate Alpino Nestlé - 85g", "A Barra de Chocolate Alpino Nestlé Ao Leite 85g oferece o sabor clássico dos Alpes Suíços, com chocolate puro, suave e cremoso que derrete na boca. ", 9.99, "produto3.png", 100, 1, 1),
("Barra de Chocolate Branco Garoto 80g", "A Barra de Chocolate Branco Garoto 80g é um chocolate branco cremoso e saboroso da marca Garoto.", 8.99, "produto4.png", 100, 2, 1),
("Barra de Chocolate Galak Nestlé 80g", "A Barra de Chocolate Galak Nestlé 80g é um chocolate branco cremoso, com sabor marcante e textura que derrete na boca.", 9.99, "produto5.png", 100, 1, 1);