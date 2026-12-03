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

if (isset($_POST['pesquisar'])) {
    $nome = $_POST['nome'];
    $query = "SELECT * FROM clientes WHERE nome LIKE '%$nome%'";
    $result = mysqli_query($conn, $query);
}
?>