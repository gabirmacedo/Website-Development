<?php 
$host = "localhost";
$user = "root";
$pass = "root";
$db = "burguer_house";
$porta = "8889";

$conn = mysqli_connect($host, $user, $pass, $db, $porta);
if (!$conn) {
    die("Falha na conexão: " . mysqli_connect_error());
}
echo "Conexão bem-sucedida!";

$query = "INSERT INTO cartoes (numero_cartao, nome_titular, validade, cvv) VALUES 
('1234567890123456','João Silva','2025-12-31','123'),
('9876543210987654','Maria Santos','2024-06-30','456'),
('1111222233334444','Pedro Oliveira','2023-09-30','789')";
if (mysqli_query($conn, $query)) {
    echo "Cartão inserido com sucesso!";
} else {
    echo "Erro ao inserir o cartão: " . mysqli_error($conn);\ 