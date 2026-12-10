<?php
// Calcula o prefixo relativo consoante a profundidade da pasta atual
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$base = '';
if (
    preg_match('#/(clientes|cartoes|menu|compras|consultas)$#', $scriptDir)
) {
    $base = '../';
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger House — Gestão</title>
    <link rel="stylesheet" href="<?= $base ?>css/estilos.css">
</head>

<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="<?= $base ?>index.php" class="brand">
                <span class="brand-badge">BH</span>
                <span>
                    <span class="brand-title">BURGER HOUSE</span>
                    <span class="brand-sub">Sistema de Gestão • Clientes, Cartões, Menu e Compras</span>
                </span>
            </a>
            <a href="<?= $base ?>index.php" class="btn btn-secondary">Página Inicial</a>
        </div>
    </header>

    <nav class="nav-bar" aria-label="Navegação principal">
        <div class="nav-inner">
            <div class="nav-group">
                <span class="nav-label">Inserir:</span>
                <a href="<?= $base ?>index.php" class="nav-link home-link">Início</a>
                <a href="<?= $base ?>clientes/inserir_cliente.php" class="nav-link">Cliente</a>
                <a href="<?= $base ?>cartoes/inserir_cartao.php" class="nav-link">Cartão de Pontos</a>
                <a href="<?= $base ?>menu/inserir_menu.php" class="nav-link">Produto do Menu</a>
                <a href="<?= $base ?>compras/inserir_compra.php" class="nav-link">Compra</a>
            </div>
            <div class="nav-group">
                <span class="nav-label">Consultas:</span>
                <a href="<?= $base ?>consultas/01_clientes.php" class="nav-link">01 Clientes</a>
                <a href="<?= $base ?>consultas/02_pesquisar_cliente.php" class="nav-link">02 Pesquisar</a>
                <a href="<?= $base ?>consultas/03_cartoes.php" class="nav-link">03 Cartões</a>
                <a href="<?= $base ?>consultas/04_pontos.php" class="nav-link">04 Pontos</a>
                <a href="<?= $base ?>consultas/05_menu_categoria.php" class="nav-link">05 Categoria</a>
                <a href="<?= $base ?>consultas/06_compras_data.php" class="nav-link">06 Por Data</a>
                <a href="<?= $base ?>consultas/07_compras_cliente.php" class="nav-link">07 Por Cliente</a>
                <a href="<?= $base ?>consultas/08_total_cliente.php" class="nav-link">08 Total Gasto</a>
                <a href="<?= $base ?>consultas/09_produtos_vendidos.php" class="nav-link">09 Mais Vendidos</a>
                <a href="<?= $base ?>consultas/10_clientes_sem_compras.php" class="nav-link">10 Sem Compras</a>
            </div>
        </div>
    </nav>

    <main class="main-container">
        <section class="page-sheet">