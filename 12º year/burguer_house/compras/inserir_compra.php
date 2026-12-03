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

$query = "INSERT INTO Compras (id_cliente, id_menu, quantidade, data_compra) VALUES 
(1, 1, 2, '2024-06-01'),
(2, 3, 1, '2024-06-02'),
(3, 2, 3, '2024-06-03'),
(4, 5, 1, '2024-06-04'),
(5, 4, 2, '2024-06-05')
(6, 1, 1, '2024-06-06'),
(7, 2, 2, '2024-06-07'),
(8, 3, 1, '2024-06-08'),
(9, 4, 3, '2024-06-09'),
(10, 5, 2, '2024-06-10')
(11, 1, 1, '2024-06-11'),
(12, 2, 2, '2024-06-12')
(13, 3, 1, '2024-06-13'),
(14, 4, 3, '2024-06-14'),
(15, 5, 2, '2024-06-15')
(16, 1, 1, '2024-06-16'),
(17, 2, 2, '2024-06-17'),
(18, 3, 1, '2024-06-18'),
(19, 4, 3, '2024-06-19'),
(20, 5, 2, '2024-06-20')";
if (mysqli_query($conn, $query)) {
    echo "Compra inserida com sucesso!";
} else {
    echo "Erro ao inserir a compra: " . mysqli_error($conn);
    }
?>