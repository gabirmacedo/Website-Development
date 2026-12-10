<?php
require_once __DIR__ . "/../ligacao.php";

$dataEscolhida = trim($_POST["data_compra"] ?? "");
$resultado = null;

if ($_SERVER["REQUEST_METHOD"] === "POST" && $dataEscolhida !== "") {
    $dataEsc = mysqli_real_escape_string($ligacao, $dataEscolhida);
    $sql = "SELECT co.id_compra,
                   co.data_compra,
                   co.quantidade,
                   c.nome AS nome_cliente,
                   m.nome AS nome_produto
            FROM compra co
            INNER JOIN cliente c ON co.id_cliente = c.id_cliente
            INNER JOIN menu m ON co.id_menu = m.id_menu
            WHERE DATE(co.data_compra) = '$dataEsc'
            ORDER BY co.data_compra ASC";
    $resultado = mysqli_query($ligacao, $sql);
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger House — 06. Compras por Data</title>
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
            <h1>06. Compras por Data</h1>
            <p>Selecione uma data para apresentar os clientes, produtos, quantidades e datas das compras.</p>
        </div>

        <form method="post" action="" class="formulario">
            <div class="campo">
                <label for="data_compra">Data</label>
                <input type="date" id="data_compra" name="data_compra" value="<?= htmlspecialchars($dataEscolhida) ?>" required>
            </div>
            <button type="submit" class="botao">Consultar Compras</button>
        </form>

        <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
            <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>
                <div class="grelha-cartoes">
                    <?php while ($linha = mysqli_fetch_assoc($resultado)): ?>
                        <article class="cartao">
                            <span class="etiqueta">Compra #<?= (int) $linha["id_compra"] ?></span>
                            <h2><?= htmlspecialchars($linha["nome_produto"]) ?></h2>
                            <ul>
                                <li><strong>Cliente:</strong> <?= htmlspecialchars($linha["nome_cliente"]) ?></li>
                                <li><strong>Quantidade:</strong> <?= (int) $linha["quantidade"] ?></li>
                                <li><strong>Data:</strong> <?= htmlspecialchars($linha["data_compra"]) ?></li>
                            </ul>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="mensagem mensagem-erro">Não foram encontradas compras na data selecionada.</div>
            <?php endif; ?>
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
