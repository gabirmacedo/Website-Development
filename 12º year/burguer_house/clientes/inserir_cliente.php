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

$query = "INSERT INTO clientes (nome, morada, email, telefone) VALUES 
('luis','rua luis stau monteiro','luis@email.com','768976765'),
('joao','rua joao stau monteiro','joao@email.com','768976766'),
('maria','rua maria stau monteiro','maria@email.com','768976767'),
('ana','rua ana stau monteiro','ana@email.com','768976768'),
('pedro','rua pedro stau monteiro','pedro@email.com','768976769'),
('carlos','rua carlos stau monteiro','carlos@email.com','768976770'),
('sofia','rua sofia stau monteiro','sofia@email.com','768976771'),
('bruno','rua bruno stau monteiro','bruno@email.com','768976772')";
if (mysqli_query($conn, $query)) {
    echo "Cliente inserido com sucesso!";
} else {
    echo "Erro ao inserir o cliente: " . mysqli_error($conn); 
}
?>