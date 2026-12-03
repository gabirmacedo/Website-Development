<?php
$host = "localhost";
$user = "root";
$pass = "root";
$db   = "burger_house";
$porta = 8889;

$conn = mysqli_connect($host, $user, $pass, $db, $porta);
if (!$conn) {
    die("Falha na conexão: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
echo "Conexão bem-sucedida!<br>";

$query = "INSERT INTO menu (nome, categoria, descricao, preco) VALUES
('Hambúrguer Clássico', 'hambúrguer', 'Hambúrguer de carne bovina com queijo, alface e tomate', 5.99),
('Hambúrguer Vegetariano', 'hambúrguer', 'Hambúrguer de grão-de-bico com alface e tomate', 6.49),
('Batatas Fritas', 'acompanhamento', 'Batatas fritas crocantes', 2.99),
('Refrigerante', 'bebida', 'Refrigerante de cola em lata', 1.49),
('Milkshake de Chocolate', 'bebida', 'Milkshake cremoso de chocolate', 3.99),
('Salada Caesar', 'acompanhamento', 'Salada com alface, frango grelhado, croutons e molho Caesar', 4.99),
('Hambúrguer de Frango', 'hambúrguer', 'Hambúrguer de frango grelhado com queijo, alface e tomate', 6.99),
('Hambúrguer de Peixe', 'hambúrguer', 'Hambúrguer de peixe empanado com alface e molho tártaro', 7.49),
('Onion Rings', 'acompanhamento', 'Anéis de cebola empanados e fritos', 3.49),
('Suco Natural de Laranja', 'bebida', 'Suco natural de laranja fresco', 2.49),
('Hambúrguer de Bacon', 'hambúrguer', 'Hambúrguer de carne bovina com bacon, queijo, alface e tomate', 7.99),
('Hambúrguer de Cogumelos', 'hambúrguer', 'Hambúrguer de cogumelos grelhados com queijo, alface e tomate', 6.49)";

if (mysqli_query($conn, $query)) {
    echo "Menu inserido com sucesso!";
} else {
    echo "Erro ao inserir o menu: " . mysqli_error($conn);
}

mysqli_close($conn);
?>