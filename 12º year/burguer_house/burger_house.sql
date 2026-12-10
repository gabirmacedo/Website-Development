DROP DATABASE IF EXISTS burger_house;
CREATE DATABASE burger_house CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE burger_house;

-- 2.1. Tabela cliente
CREATE TABLE cliente (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    morada VARCHAR(200) NOT NULL,
    contacto VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- 2.2. Tabela cartao_pontos
CREATE TABLE cartao_pontos (
    id_cliente INT PRIMARY KEY,
    estado BOOLEAN NOT NULL DEFAULT TRUE,
    pontos INT NOT NULL DEFAULT 0,
    data_adesao DATE NOT NULL,
    CONSTRAINT fk_cartao_cliente
        FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 2.3. Tabela menu
CREATE TABLE menu (
    id_menu INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    descricao VARCHAR(200) NOT NULL,
    preco DECIMAL(6,2) NOT NULL
) ENGINE=InnoDB;

-- 2.4. Tabela compra
CREATE TABLE compra (
    id_compra INT AUTO_INCREMENT PRIMARY KEY,
    data_compra DATETIME NOT NULL,
    quantidade INT NOT NULL,
    id_cliente INT NOT NULL,
    id_menu INT NOT NULL,
    CONSTRAINT fk_compra_cliente
        FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_compra_menu
        FOREIGN KEY (id_menu) REFERENCES menu(id_menu)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Dados de teste: 9 Clientes (mínimo 8)
INSERT INTO cliente (nome, morada, contacto, email) VALUES
('Ana Rita Mendes', 'Rua da República 14, Évora', '912345601', 'ana.mendes@exemplo.pt'),
('Bruno Miguel Costa', 'Av. de São Sebastião 88, Évora', '912345602', 'bruno.costa@exemplo.pt'),
('Carla Sofia Almeida', 'Rua do Raimundo 23, Évora', '912345603', 'carla.almeida@exemplo.pt'),
('Diogo Rafael Pereira', 'Praça do Giraldo 5, Évora', '912345604', 'diogo.pereira@exemplo.pt'),
('Elena Beatriz Sousa', 'Rua 5 de Outubro 41, Évora', '912345605', 'elena.sousa@exemplo.pt'),
('Fábio André Martins', 'Bairro da Malagueira 19, Évora', '912345606', 'fabio.martins@exemplo.pt'),
('Gabriela Inês Rocha', 'Rua das Fontes 72, Évora', '912345607', 'gabriela.rocha@exemplo.pt'),
('Henrique José Lopes', 'Av. dos Combatentes 102, Évora', '912345608', 'henrique.lopes@exemplo.pt'),
('Inês Margarida Ferreira', 'Rua Nova 9, Évora', '912345609', 'ines.ferreira@exemplo.pt');

-- Dados de teste: 6 Cartões de pontos (mínimo 6; clientes 6, 8 e 9 sem cartão)
INSERT INTO cartao_pontos (id_cliente, estado, pontos, data_adesao) VALUES
(1, TRUE, 180, '2026-01-15'),
(2, TRUE, 95, '2026-02-03'),
(3, TRUE, 240, '2026-02-20'),
(4, FALSE, 40, '2026-03-10'),
(5, TRUE, 310, '2026-04-01'),
(7, TRUE, 120, '2026-05-12');

-- Dados de teste: 12 Produtos do menu (mínimo 12)
INSERT INTO menu (nome, categoria, descricao, preco) VALUES
('Classic House Burger', 'hambúrguer', 'Carne bovina grelhada 160g, queijo cheddar, alface, tomate e molho da casa', 8.50),
('Double Smash Bacon', 'hambúrguer', 'Dois smash burgers, bacon crocante, cebola caramelizada e cheddar duplo', 11.20),
('Spicy Jalapeño Burger', 'hambúrguer', 'Carne bovina, jalapeños, queijo pepper jack e maionese picante', 9.90),
('Crispy Chicken Burger', 'hambúrguer', 'Peito de frango panado estaladiço, coleslaw fresco e mel mostarda', 8.90),
('Veggie Portobello', 'hambúrguer', 'Cogumelo portobello assado, queijo feta, rúcula e pesto de manjericão', 9.20),
('Batatas Rústicas', 'acompanhamento', 'Batatas cortadas à mão com casca, alecrim e flor de sal', 3.50),
('Onion Rings Crocantes', 'acompanhamento', 'Anéis de cebola dourados e estaladiços com molho barbecue', 3.90),
('Batatas com Cheddar e Bacon', 'acompanhamento', 'Batatas fritas cobertas com creme de queijo cheddar e bacon picado', 4.80),
('Limonada de Hortelã', 'bebida', 'Limonada fresca preparada na hora com folhas de hortelã e gelo', 2.80),
('Coca-Cola Zero 33cl', 'bebida', 'Refrigerante servido bem fresco', 2.00),
('Brownie com Gelado Baunilha', 'sobremesa', 'Brownie de chocolate negro quente com bola de gelado de baunilha', 4.50),
('Milkshake de Morango', 'sobremesa', 'Batido cremoso de morango natural com chantilly', 4.20);

-- Dados de teste: 22 Compras (mínimo 20; clientes 8 e 9 sem compras)
INSERT INTO compra (data_compra, quantidade, id_cliente, id_menu) VALUES
('2026-10-02 13:15:00', 2, 1, 1),
('2026-10-02 13:15:00', 1, 1, 6),
('2026-10-02 13:15:00', 2, 1, 9),
('2026-10-05 20:30:00', 1, 2, 2),
('2026-10-05 20:30:00', 1, 2, 8),
('2026-10-10 19:45:00', 3, 3, 1),
('2026-10-10 19:45:00', 2, 3, 7),
('2026-10-10 19:45:00', 2, 3, 11),
('2026-10-14 21:00:00', 1, 4, 3),
('2026-10-14 21:00:00', 1, 4, 10),
('2026-11-01 12:50:00', 2, 5, 4),
('2026-11-01 12:50:00', 2, 5, 6),
('2026-11-01 12:50:00', 2, 5, 12),
('2026-11-08 20:10:00', 1, 6, 2),
('2026-11-08 20:10:00', 1, 6, 9),
('2026-11-15 13:40:00', 2, 7, 5),
('2026-11-15 13:40:00', 1, 7, 8),
('2026-11-20 21:20:00', 2, 1, 2),
('2026-11-20 21:20:00', 2, 1, 11),
('2026-11-25 19:05:00', 4, 3, 6),
('2026-11-28 20:45:00', 2, 5, 1),
('2026-11-28 20:45:00', 1, 6, 11);
