<?php
$servidor = "localhost";
$utilizador = "root";
$senha = "";
$bd = "burger_house";
$porta = 3306;

$ligacao = mysqli_connect($servidor, $utilizador, $senha, $bd, $porta);

if (!$ligacao) {
    die("Erro na ligacao: " . mysqli_connect_error());
}

mysqli_set_charset($ligacao, "utf8");
?>