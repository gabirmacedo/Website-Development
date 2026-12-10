<?php
require_once "ligacao.php";
require_once "cabecalho.php";
?>

<div class="page-header">
    <div>
        <h1>Bem-vindo à Burger House</h1>
        <p>Gestão de clientes, cartões de pontos, produtos do menu e registo de compras.</p>
    </div>
</div>

<div class="cards-grid">
    <article class="info-card">
        <span class="pill">Inserção</span>
        <h2>Inserir Cliente</h2>
        <p>Registe novos clientes com nome, morada, contacto e e-mail.</p>
        <div class="back-row">
            <a href="clientes/inserir_cliente.php" class="btn btn-primary">Abrir Formulário</a>
        </div>
    </article>

    <article class="info-card">
        <span class="pill">Inserção</span>
        <h2>Inserir Cartão de Pontos</h2>
        <p>Associe um cartão de pontos, saldo inicial, estado e data de adesão a um cliente.</p>
        <div class="back-row">
            <a href="cartoes/inserir_cartao.php" class="btn btn-primary">Abrir Formulário</a>
        </div>
    </article>

    <article class="info-card">
        <span class="pill">Inserção</span>
        <h2>Inserir Produto do Menu</h2>
        <p>Adicione hambúrgueres, acompanhamentos, bebidas ou sobremesas com preço.</p>
        <div class="back-row">
            <a href="menu/inserir_menu.php" class="btn btn-primary">Abrir Formulário</a>
        </div>
    </article>

    <article class="info-card">
        <span class="pill">Inserção</span>
        <h2>Inserir Compra</h2>
        <p>Registe compras indicando o cliente, o produto, a quantidade e a data/hora.</p>
        <div class="back-row">
            <a href="compras/inserir_compra.php" class="btn btn-primary">Abrir Formulário</a>
        </div>
    </article>
</div>

<div class="back-row">
    <a href="consultas/01_clientes.php" class="btn btn-secondary">Explorar Consultas SQL</a>
</div>

<?php
require_once "rodape.php";
mysqli_close($ligacao);
?>