<?php
require_once __DIR__ . "/ligacao.php";
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger House — Página Inicial</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header>
    <div class="topo">
        <a href="index.php" class="logo-area">
            <span class="logo-simbolo">BH</span>
            <span>
                <span class="logo-titulo">BURGER HOUSE</span>
                <span class="logo-subtitulo">Gestão de Clientes, Cartões de Pontos, Menu e Compras</span>
            </span>
        </a>
        <a href="index.php" class="botao botao-amarelo">Página Inicial</a>
    </div>
</header>

<nav>
    <div class="menu-navegacao">
        <div class="grupo-links">
            <span class="etiqueta-menu">Inserir:</span>
            <a href="index.php" class="link-inicio">Início</a>
            <a href="clientes/inserir_cliente.php">Inserir Cliente</a>
            <a href="cartoes/inserir_cartao.php">Inserir Cartão</a>
            <a href="menu/inserir_menu.php">Inserir Produto</a>
            <a href="compras/inserir_compra.php">Inserir Compra</a>
        </div>
        <div class="grupo-links">
            <span class="etiqueta-menu">Consultas:</span>
            <a href="consultas/01_clientes.php">01. Listar Clientes</a>
            <a href="consultas/02_pesquisar_cliente.php">02. Pesquisar Cliente</a>
            <a href="consultas/03_cartoes.php">03. Cartões</a>
            <a href="consultas/04_pontos.php">04. Mais Pontos</a>
            <a href="consultas/05_menu_categoria.php">05. Menu por Categoria</a>
            <a href="consultas/06_compras_data.php">06. Compras por Data</a>
            <a href="consultas/07_compras_cliente.php">07. Compras de Cliente</a>
            <a href="consultas/08_total_cliente.php">08. Total por Cliente</a>
            <a href="consultas/09_produtos_vendidos.php">09. Mais Vendidos</a>
            <a href="consultas/10_clientes_sem_compras.php">10. Sem Compras</a>
        </div>
    </div>
</nav>

<main>
    <section class="conteudo">
        <div class="cabecalho-pagina">
            <h1>Bem-vindo à Burger House</h1>
            <p>Selecione uma opção para inserir dados ou executar consultas na base de dados.</p>
        </div>

        <div class="grelha-cartoes">
            <article class="cartao">
                <span class="etiqueta">Formulário 1</span>
                <h2>Inserir Cliente</h2>
                <ul>
                    <li>Registar nome, morada, contacto e e-mail de novos clientes.</li>
                </ul>
                <div class="voltar-inicio">
                    <a href="clientes/inserir_cliente.php" class="botao">Abrir</a>
                </div>
            </article>

            <article class="cartao">
                <span class="etiqueta">Formulário 2</span>
                <h2>Inserir Cartão de Pontos</h2>
                <ul>
                    <li>Associar cartão de pontos, estado e data de adesão a um cliente.</li>
                </ul>
                <div class="voltar-inicio">
                    <a href="cartoes/inserir_cartao.php" class="botao">Abrir</a>
                </div>
            </article>

            <article class="cartao">
                <span class="etiqueta">Formulário 3</span>
                <h2>Inserir Produto</h2>
                <ul>
                    <li>Adicionar hambúrgueres, acompanhamentos, bebidas ou sobremesas.</li>
                </ul>
                <div class="voltar-inicio">
                    <a href="menu/inserir_menu.php" class="botao">Abrir</a>
                </div>
            </article>

            <article class="cartao">
                <span class="etiqueta">Formulário 4</span>
                <h2>Inserir Compra</h2>
                <ul>
                    <li>Registar cliente, produto adquirido, quantidade e data/hora.</li>
                </ul>
                <div class="voltar-inicio">
                    <a href="compras/inserir_compra.php" class="botao">Abrir</a>
                </div>
            </article>
        </div>
    </section>
</main>

<footer>
    Burger House &copy; 2026 &mdash; Projeto Prático PHP e MySQL
</footer>

</body>
</html>
