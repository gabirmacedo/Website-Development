<?php 
$host = "localhost";
$user = "root";
$pass = "root";
$db = "";
$porta = "8889";

$conn = mysqli_connect($host, $user, $pass, $db, $porta);
if (!$conn) {
    die("Falha na conexão: " . mysqli_connect_error());
}
echo "Conexão bem-sucedida!";

$query = "CREATE DATABASE IF NOT EXISTS burguer_house";
if (mysqli_query($conn, $query)) {
    echo "Banco de dados criado com sucesso!";
} else {
    echo "Erro ao criar o banco de dados: " . mysqli_error($conn);
}

$query = "USE burguer_house";
if (mysqli_query($conn, $query)) {
    echo "Banco de dados selecionado com sucesso!";
} else {
    echo "Erro ao selecionar o banco de dados: " . mysqli_error($conn);
}

$query = "CREATE TABLE IF NOT EXISTS clientes (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    morada VARCHAR(200) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL
)";
if (mysqli_query($conn, $query)) {
    echo "Tabela 'clientes' criada com sucesso!";
} else {
    echo "Erro ao criar a tabela 'clientes': " . mysqli_error($conn);
}

$query = "CREATE TABLE IF NOT EXISTS cartao (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    estado BOOLEAN NOT NULL,
    pontos INT NOT NULL,
    data_adesao DATE NOT NULL,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id)
)";
if (mysqli_query($conn, $query)) {
    echo "Tabela 'cartao' criada com sucesso!";
} else {
    echo "Erro ao criar a tabela 'cartao': " . mysqli_error($conn);
}

$query = "CREATE TABLE IF NOT EXISTS menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    descricao VARCHAR(200) NOT NULL,
    preco DECIMAL(6,2) NOT NULL
)";

$query = "CREATE TABLE IF NOT EXISTS compras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_menu INT NOT NULL,
    data_compra DATETIME NOT NULL,
    quantidade INT NOT NULL,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id),
    FOREIGN KEY (id_menu) REFERENCES menu(id)
)";
if (mysqli_query($conn, $query)) {
    echo "Tabela 'compras' criada com sucesso!";
} else {
    echo "Erro ao criar a tabela 'compras': " . mysqli_error($conn);
}

?>