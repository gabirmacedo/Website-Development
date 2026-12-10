<?php
$servidor = "localhost";
$utilizador = "root";
$palavra_passe = "root";
$base_dados = "burger_house";
$porta = 8889;

$ligacao = mysqli_connect($servidor, $utilizador, $palavra_passe, "", $porta);

if (!$ligacao) {
    die("Erro ao ligar ao servidor MySQL: " . mysqli_connect_error());
}

mysqli_set_charset($ligacao, "utf8mb4");

// Garante que a base de dados e as tabelas existem automaticamente
mysqli_query($ligacao, "CREATE DATABASE IF NOT EXISTS burger_house CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
mysqli_select_db($ligacao, $base_dados);

mysqli_query($ligacao, "CREATE TABLE IF NOT EXISTS cliente (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    morada VARCHAR(200) NOT NULL,
    contacto VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL
) ENGINE=InnoDB");

mysqli_query($ligacao, "CREATE TABLE IF NOT EXISTS cartao_pontos (
    id_cliente INT PRIMARY KEY,
    estado BOOLEAN NOT NULL DEFAULT TRUE,
    pontos INT NOT NULL DEFAULT 0,
    data_adesao DATE NOT NULL,
    CONSTRAINT fk_cartao_cliente FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB");

mysqli_query($ligacao, "CREATE TABLE IF NOT EXISTS menu (
    id_menu INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    descricao VARCHAR(200) NOT NULL,
    preco DECIMAL(6,2) NOT NULL
) ENGINE=InnoDB");

mysqli_query($ligacao, "CREATE TABLE IF NOT EXISTS compra (
    id_compra INT AUTO_INCREMENT PRIMARY KEY,
    data_compra DATETIME NOT NULL,
    quantidade INT NOT NULL,
    id_cliente INT NOT NULL,
    id_menu INT NOT NULL,
    CONSTRAINT fk_compra_cliente FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_compra_menu FOREIGN KEY (id_menu) REFERENCES menu(id_menu) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB");

// Fecha a ligação automaticamente no fim do pedido sem dar erro
register_shutdown_function(function () use (&$ligacao) {
    if (isset($ligacao) && $ligacao instanceof mysqli) {
        mysqli_close($ligacao);
    }
});
?>