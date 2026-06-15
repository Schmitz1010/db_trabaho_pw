CREATE DATABASE IF NOT EXISTS db_trabalho_pw;
USE db_trabalho_pw;

DROP TABLE IF EXISTS reserva;
DROP TABLE IF EXISTS espaco;
DROP TABLE IF EXISTS `show`;
DROP TABLE IF EXISTS usuario;

CREATE TABLE usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    login VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE `show` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    artista VARCHAR(100) NOT NULL,
    data_show DATE NOT NULL,
    hora_show TIME NOT NULL,
    descricao TEXT NOT NULL
);

CREATE TABLE espaco (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_mesa VARCHAR(10) NOT NULL,
    setor VARCHAR(50) NOT NULL,
    capacidade INT NOT NULL,
    preco DECIMAL(10,2) NOT NULL
);

CREATE TABLE reserva (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_show INT NOT NULL,
    id_espaco INT NOT NULL,
    quantidade_pessoas INT NOT NULL,
    data_reserva DATE NOT NULL,
    nome_cliente VARCHAR(100) NOT NULL,
    telefone_cliente VARCHAR(20) NOT NULL,
    FOREIGN KEY (id_show) REFERENCES `show`(id) ON DELETE CASCADE,
    FOREIGN KEY (id_espaco) REFERENCES espaco(id) ON DELETE CASCADE
);


INSERT INTO usuario (nome, telefone, email, login, senha) 
VALUES ('Administrador', '49999999999', 'admin@guris.com', 'admin', '123');


INSERT INTO espaco (numero_mesa, setor, capacidade, preco) 
VALUES ('1', 'Premium Frente Palco', 15, 6000.00);

INSERT INTO espaco (numero_mesa, setor, capacidade, preco) 
VALUES ('2', 'VIP', 10, 1000.00);

INSERT INTO espaco (numero_mesa, setor, capacidade, preco) 
VALUES ('3', 'Pista', 4, 150.00);

INSERT INTO `show` (titulo, artista, data_show, hora_show, descricao) 
VALUES ('O melhor do borma', 'Gui do borma', '2026-07-15', '21:30:00', 'Somente as melhores historias do borma');

INSERT INTO `show` (titulo, artista, data_show, hora_show, descricao) 
VALUES ('os patetas', 'Patati, Patata, Patate, Patatu', '2026-07-22', '20:00:00', 'Sim eles são patetas');

INSERT INTO `show` (titulo, artista, data_show, hora_show, descricao) 
VALUES ('A vida de um mano de pinhalzinho', 'João Pinheirense', '2026-08-25', '20:00:00', 'Pqp o cara mora em pinhalzinho');