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

$query = "INSERT INTO menu (nome, categoria, descricao, preco) VALUES 
('Hamburguer Clássico', 'Hamburguer', 'Hamburguer de carne bovina com queijo, alface e tomate', 5.99),
('Hamburguer Vegetariano', 'Hamburguer', 'Hamburguer de grão-de-bico com alface e tomate', 6.49),
('Batatas Fritas', 'Acompanhamento', 'Batatas fritas crocantes', 2.99),
('Refrigerante', 'Bebida', 'Refrigerante de cola em lata', 1.49),
('Milkshake de Chocolate', 'Bebida', 'Milkshake cremoso de chocolate', 3.99)
('Salada Caesar', 'Acompanhamento', 'Salada com alface, frango grelhado, croutons e molho Caesar', 4.99),";
if (mysqli_query($conn, $query)) {
    echo "Menu inserido com sucesso!";
} else {
    echo "Erro ao inserir o menu: " . mysqli_error($conn);
}

?>