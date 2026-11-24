<?php 
$query = "CREATE TABLE IF NOT EXISTS cartoes (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    numero_cartao VARCHAR(16) NOT NULL,
    nome_titular VARCHAR(100) NOT NULL,
    validade DATE NOT NULL,
    cvv VARCHAR(4) NOT NULL
)";
?>