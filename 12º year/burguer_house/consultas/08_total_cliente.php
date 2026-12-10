<?php
require_once __DIR__ . "/../ligacao.php";

$sql = "SELECT c.id_cliente,
               c.nome,
               SUM(co.quantidade * m.preco) AS total_gasto
        FROM cliente c
        INNER JOIN compra co ON c.id_cliente = co.id_cliente
        INNER JOIN menu m ON co.id_menu = m.id_menu
        GROUP BY c.id_cliente, c.nome
        ORDER BY total_gasto DESC";
$resultado = mysqli_query($ligacao, $sql);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger House — 08. Total Gasto por Cliente</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <div class="topo">
        <a href="../index.php" class="logo-area">
            <span class="logo-simbolo">BH</span>
            <span>
                <span class="logo-titulo">BURGER HOUSE</span>
                <span class="logo-subtitulo">Gestão de Clientes, Cartões de Pontos, Menu e Compras</span>
            </span>
        </a>
        <a href="../index.php" class="botao botao-amarelo">Página Inicial</a>
    </div>
</header>

<nav>
    <div class="menu-navegacao">
        <div class="grupo-links">
            <span class="etiqueta-menu">Inserir:</span>
            <a href="../index.php" class="link-inicio">Início</a>
            <a href="../clientes/inserir_cliente.php">Inserir Cliente</a>
            <a href="../cartoes/inserir_cartao.php">Inserir Cartão</a>
            <a href="../menu/inserir_menu.php">Inserir Produto</a>
            <a href="../compras/inserir_compra.php">Inserir Compra</a>
        </div>
        <div class="grupo-links">
            <span class="etiqueta-menu">Consultas:</span>
            <a href="../consultas/01_clientes.php">01. Listar Clientes</a>
            <a href="../consultas/02_pesquisar_cliente.php">02. Pesquisar Cliente</a>
            <a href="../consultas/03_cartoes.php">03. Cartões</a>
            <a href="../consultas/04_pontos.php">04. Mais Pontos</a>
            <a href="../consultas/05_menu_categoria.php">05. Menu por Categoria</a>
            <a href="../consultas/06_compras_data.php">06. Compras por Data</a>
            <a href="../consultas/07_compras_cliente.php">07. Compras de Cliente</a>
            <a href="../consultas/08_total_cliente.php">08. Total por Cliente</a>
            <a href="../consultas/09_produtos_vendidos.php">09. Mais Vendidos</a>
            <a href="../consultas/10_clientes_sem_compras.php">10. Sem Compras</a>
        </div>
    </div>
</nav>

<main>
    <section class="conteudo">
        <div class="cabecalho-pagina">
            <h1>08. Total Gasto por Cliente</h1>
            <p>Total gasto por cada cliente, calculado com SUM() e agrupado com GROUP BY.</p>
        </div>

        <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>
            <div class="grelha-cartoes">
                <?php while ($linha = mysqli_fetch_assoc($resultado)): ?>
                    <article class="cartao">
                        <span class="etiqueta">Total: <?= number_format((float) $linha["total_gasto"], 2, ",", ".") ?> €</span>
                        <h2><?= htmlspecialchars($linha["nome"]) ?></h2>
                        <ul>
                            <li><strong>Cliente #:</strong> <?= (int) $linha["id_cliente"] ?></li>
                            <li><strong>Valor acumulado:</strong> <?= number_format((float) $linha["total_gasto"], 2, ",", ".") ?> €</li>
                        </ul>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="mensagem mensagem-aviso">Ainda não existem compras registadas.</div>
        <?php endif; ?>

        <div class="voltar-inicio">
            <a href="../index.php" class="botao botao-amarelo">Regressar à Página Inicial</a>
        </div>
    </section>
</main>

<footer>
    Burger House &copy; 2026 &mdash; Projeto Prático PHP e MySQL
</footer>

</body>
</html>
