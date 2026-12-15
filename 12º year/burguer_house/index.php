<?php
$pasta = "";
include "header.php";
?>

<div class="banner">
    <h2>Burger House de Évora </h2>
    <p>Hamburgueria GGGD, comidinha Gostosa. Gostoso e Guloso, uma delicia.</p>
</div>

<h3 class="subtitulo">Registar Dados</h3>
<div class="lista-cartoes">
    <div class="cartao amarelo">
        <h4>Novo Cliente</h4>
        <p>Inserir um novo cliente na base de dados.</p>
        <a href="clientes/inserir_cliente.php" class="botao">Abrir Formulario</a>
    </div>
    <div class="cartao amarelo">
        <h4>Novo Cartao de Pontos</h4>
        <p>Associar um cartao de pontos a um cliente.</p>
        <a href="cartoes/inserir_cartao.php" class="botao">Abrir Formulario</a>
    </div>
    <div class="cartao amarelo">
        <h4>Novo Produto</h4>
        <p>Adicionar produtos ao menu da hamburgueria.</p>
        <a href="menu/inserir_menu.php" class="botao">Abrir Formulario</a>
    </div>
    <div class="cartao amarelo">
        <h4>Nova Compra</h4>
        <p>Registar uma compra feita por um cliente.</p>
        <a href="compras/inserir_compra.php" class="botao">Abrir Formulario</a>
    </div>
</div>

<h3 class="subtitulo">Consultas SQL</h3>
<div class="lista-cartoes">
    <div class="cartao">
        <h4>01. Listar Clientes</h4>
        <p>Mostrar todos os clientes por ordem alfabetica.</p>
        <a href="consultas/01_clientes.php" class="botao botao-escuro">Consultar</a>
    </div>
    <div class="cartao">
        <h4>02. Pesquisar Cliente</h4>
        <p>Procurar clientes pelo nome.</p>
        <a href="consultas/02_pesquisar_cliente.php" class="botao botao-escuro">Consultar</a>
    </div>
    <div class="cartao">
        <h4>03. Cartoes de Pontos</h4>
        <p>Ver todos os cartoes, pontos e data de adesao.</p>
        <a href="consultas/03_cartoes.php" class="botao botao-escuro">Consultar</a>
    </div>
    <div class="cartao">
        <h4>04. Clientes com Mais Pontos</h4>
        <p>Filtrar clientes por numero minimo de pontos.</p>
        <a href="consultas/04_pontos.php" class="botao botao-escuro">Consultar</a>
    </div>
    <div class="cartao">
        <h4>05. Menu por Categoria</h4>
        <p>Ver produtos de uma categoria escolhida.</p>
        <a href="consultas/05_menu_categoria.php" class="botao botao-escuro">Consultar</a>
    </div>
    <div class="cartao">
        <h4>06. Compras por Data</h4>
        <p>Consultar compras realizadas num determinado dia.</p>
        <a href="consultas/06_compras_data.php" class="botao botao-escuro">Consultar</a>
    </div>
    <div class="cartao">
        <h4>07. Compras de um Cliente</h4>
        <p>Ver historico de compras de um cliente.</p>
        <a href="consultas/07_compras_cliente.php" class="botao botao-escuro">Consultar</a>
    </div>
    <div class="cartao">
        <h4>08. Total Gasto por Cliente</h4>
        <p>Total gasto por cada cliente registado.</p>
        <a href="consultas/08_total_cliente.php" class="botao botao-escuro">Consultar</a>
    </div>
    <div class="cartao">
        <h4>09. Produtos Mais Vendidos</h4>
        <p>Ranking de produtos por quantidade vendida.</p>
        <a href="consultas/09_produtos_vendidos.php" class="botao botao-escuro">Consultar</a>
    </div>
    <div class="cartao">
        <h4>10. Clientes Sem Compras</h4>
        <p>Listar clientes que ainda nao fizeram compras.</p>
        <a href="consultas/10_clientes_sem_compras.php" class="botao botao-escuro">Consultar</a>
    </div>
</div>

<?php include "footer.php"; ?>