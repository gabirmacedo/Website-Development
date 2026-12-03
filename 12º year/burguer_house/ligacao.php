<?php
$host = "localhost";
$user = "root";
$pass = "root";
$porta = 8889;

$conn = mysqli_connect($host, $user, $pass, "", $porta);
if (!$conn) {
    die("Falha na conexão: " . mysqli_connect_error());
}

if (!mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS burger_house CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    die("Erro ao criar a base de dados: " . mysqli_error($conn));
}

if (!mysqli_select_db($conn, "burger_house")) {
    die("Erro ao selecionar a base de dados: " . mysqli_error($conn));
}

$sql_cliente = "CREATE TABLE IF NOT EXISTS cliente (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    morada VARCHAR(200) NOT NULL,
    contacto VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL
)";

$sql_cartao = "CREATE TABLE IF NOT EXISTS cartao_pontos (
    id_cliente INT PRIMARY KEY,
    estado BOOLEAN NOT NULL DEFAULT TRUE,
    pontos INT NOT NULL DEFAULT 0,
    data_adesao DATE NOT NULL,
    CONSTRAINT fk_cartao_cliente FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente)
)";

$sql_menu = "CREATE TABLE IF NOT EXISTS menu (
    id_menu INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    descricao VARCHAR(200) NOT NULL,
    preco DECIMAL(6,2) NOT NULL
)";

$sql_compra = "CREATE TABLE IF NOT EXISTS compra (
    id_compra INT AUTO_INCREMENT PRIMARY KEY,
    data_compra DATETIME NOT NULL,
    quantidade INT NOT NULL,
    id_cliente INT NOT NULL,
    id_menu INT NOT NULL,
    CONSTRAINT fk_compra_cliente FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente),
    CONSTRAINT fk_compra_menu FOREIGN KEY (id_menu) REFERENCES menu(id_menu)
)";

foreach (["cliente" => $sql_cliente, "cartao_pontos" => $sql_cartao, "menu" => $sql_menu, "compra" => $sql_compra] as $nome_tab => $sql) {
    if (mysqli_query($conn, $sql)) {
        echo "Tabela '{$nome_tab}' pronta.<br>";
    } else {
        echo "Erro na tabela '{$nome_tab}': " . mysqli_error($conn) . "<br>";
    }
}