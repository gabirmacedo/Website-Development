<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Burger House</title>
    <link rel="stylesheet" href="<?php echo $pasta; ?>css/estilos.css">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
</head>
<body>
    <header>
        <div class="topo">
            <img src="imagens/burger_122704.png" height="50px" alt="">
            <h1><a href="<?php echo $pasta; ?>index.php">BURGER <span>HOUSE</span></a></h1>
            <nav>
                <a href="<?php echo $pasta; ?>index.php">Inicio</a>
                <a href="<?php echo $pasta; ?>clientes/inserir_cliente.php">+ Cliente</a>
                <a href="<?php echo $pasta; ?>cartoes/inserir_cartao.php">+ Cartao</a>
                <a href="<?php echo $pasta; ?>menu/inserir_menu.php">+ Produto</a>
                <a href="<?php echo $pasta; ?>compras/inserir_compra.php">+ Compra</a>
            </nav>
        </div>
    </header>
    <main class="conteudo">