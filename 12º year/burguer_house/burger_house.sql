CREATE DATABASE IF NOT EXISTS burger_house;
USE burger_house;

CREATE TABLE cliente (
    id_cliente INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100),
    morada VARCHAR(200),
    contacto VARCHAR(20),
    email VARCHAR(100)
);

CREATE TABLE cartao_pontos (
    id_cliente INT PRIMARY KEY,
    estado BOOLEAN,
    pontos INT,
    data_adesao DATE,
    FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente)
);

CREATE TABLE menu (
    id_menu INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100),
    categoria VARCHAR(50),
    descricao VARCHAR(200),
    preco DECIMAL(6,2)
);

CREATE TABLE compra (
    id_compra INT PRIMARY KEY AUTO_INCREMENT,
    data_compra DATETIME,
    quantidade INT,
    id_cliente INT,
    id_menu INT,
    FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente),
    FOREIGN KEY (id_menu) REFERENCES menu(id_menu)
);

INSERT INTO cliente (nome, morada, contacto, email) VALUES
('Ana Silva', 'Rua das Flores 12, Evora', '912345678', 'ana@gmail.com'),
('Bruno Costa', 'Av. da Liberdade 45, Lisboa', '923456789', 'bruno@gmail.com'),
('Carla Mendes', 'Praca do Giraldo 8, Evora', '934567890', 'carla@gmail.com'),
('Diogo Santos', 'Rua Direita 102, Setubal', '965432109', 'diogo@gmail.com'),
('Elena Ferreira', 'Travessa do Sol 3, Beja', '918765432', 'elena@gmail.com'),
('Filipe Almeida', 'Rua Nova 77, Porto', '927654321', 'filipe@gmail.com'),
('Gabriela Rocha', 'Alameda Central 19, Faro', '936543210', 'gabriela@gmail.com'),
('Hugo Martins', 'Largo da Se 5, Coimbra', '961234567', 'hugo@gmail.com');

INSERT INTO cartao_pontos (id_cliente, estado, pontos, data_adesao) VALUES
(1, true, 150, '2025-01-15'),
(2, true, 80, '2025-03-22'),
(3, true, 320, '2024-11-10'),
(4, false, 45, '2025-05-04'),
(6, true, 210, '2025-02-18'),
(7, true, 10, '2026-01-09');

INSERT INTO menu (nome, categoria, descricao, preco) VALUES
('Classic Burger', 'hamburguer', 'Carne de novilho, queijo cheddar, alface, tomate e molho da casa', 8.50),
('Bacon BBQ Burger', 'hamburguer', 'Dupla carne, bacon crocante, cebola caramelizada e molho barbecue', 10.90),
('Veggie Burger', 'hamburguer', 'Hamburguer de grao e cogumelos com abacate e maionese de alho', 9.20),
('Truffle Smash', 'hamburguer', 'Dois hamburgueres smash, queijo suico e molho de trufa', 11.50),
('Batatas Rusticas', 'acompanhamento', 'Batatas fritas com pele, alecrim e sal grosso', 3.00),
('Onion Rings', 'acompanhamento', '8 aneis de cebola panados com molho tartaro', 3.80),
('Nuggets de Frango', 'acompanhamento', '6 unidades de peito de frango panado', 4.20),
('Limonada Caseira', 'bebida', 'Limao espremido na hora com hortela', 2.80),
('Refrigerante Lata', 'bebida', 'Coca-Cola, Iced Tea ou Sumol 330ml', 2.00),
('Cerveja Artesanal', 'bebida', 'Cerveja fresca de pressao 330ml', 3.90),
('Brownie de Chocolate', 'sobremesa', 'Brownie quente com bola de gelado de baunilha', 4.50),
('Cheesecake Frutos Vermelhos', 'sobremesa', 'Base de bolacha com creme e compota de frutos vermelhos', 4.80);

INSERT INTO compra (data_compra, quantidade, id_cliente, id_menu) VALUES
('2026-02-10 13:15:00', 2, 1, 1),
('2026-02-10 13:15:00', 2, 1, 5),
('2026-02-10 13:15:00', 2, 1, 8),
('2026-02-10 20:30:00', 1, 2, 2),
('2026-02-10 20:30:00', 1, 2, 6),
('2026-02-11 12:45:00', 3, 3, 4),
('2026-02-11 12:45:00', 3, 3, 10),
('2026-02-11 12:45:00', 2, 3, 11),
('2026-02-12 19:50:00', 1, 4, 3),
('2026-02-12 19:50:00', 1, 4, 9),
('2026-02-13 13:00:00', 2, 5, 1),
('2026-02-13 13:00:00', 1, 5, 7),
('2026-02-14 21:10:00', 2, 6, 2),
('2026-02-14 21:10:00', 2, 6, 5),
('2026-02-14 21:10:00', 2, 6, 12),
('2026-02-15 14:05:00', 1, 1, 4),
('2026-02-15 14:05:00', 1, 1, 9),
('2026-02-16 20:00:00', 4, 3, 1),
('2026-02-16 20:00:00', 2, 3, 6),
('2026-02-16 20:00:00', 2, 3, 8);