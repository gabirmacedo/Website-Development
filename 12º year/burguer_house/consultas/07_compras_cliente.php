<?php
require_once __DIR__ . "/../ligacao.php";

$resClientes = mysqli_query($ligacao, "SELECT id_cliente, nome FROM cliente ORDER BY nome ASC");
$idCliente = (int) ($_POST["id_cliente"] ?? 0);
$resultado = null;

if ($_SERVER["REQUEST_METHOD"] === "POST" && $idCliente > 0) {
    $sql = "SELECT co.id_compra,
                   co.data_compra,
                   co.quantidade,
                   m.nome AS produto,
                   (co.quantidade * m.preco) AS valor
            FROM compra co
            INNER JOIN menu m ON co.id_menu = m.id_menu
            WHERE co.id_cliente = $idCliente
            ORDER BY co.data_compra DESC";
    $resultado = mysqli_query($ligacao, $sql);
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger House — 07. Compras de um Cliente</title>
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
            <h1>07. Compras de um Cliente</h1>
            <p>Selecione um cliente para apresentar o produto, quantidade, data e valor de cada registo.</p>
        </div>

        <form method="post" action="" class="formulario">
            <div class="campo">
                <label for="id_cliente">Cliente</label>
                <select id="id_cliente" name="id_cliente" required>
                    <option value="">-- Selecione um cliente --</option>
                    <?php while ($cli = mysqli_fetch_assoc($resClientes)): ?>
                        <option value="<?= (int) $cli["id_cliente"] ?>" <?= ($idCliente === (int) $cli["id_cliente"]) ? "selected" : "" ?>>
                            <?= htmlspecialchars($cli["nome"]) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="botao">Ver Histórico</button>
        </form>

        <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
            <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>
                <div class="grelha-cartoes">
                    <?php while ($linha = mysqli_fetch_assoc($resultado)): ?>
                        <article class="cartao">
                            <span class="etiqueta">Valor: <?= number_format((float) $linha["valor"], 2, ",", ".") ?> €</span>
                            <h2><?= htmlspecialchars($linha["produto"]) ?></h2>
                            <ul>
                                <li><strong>Quantidade:</strong> <?= (int) $linha["quantidade"] ?></li>
                                <li><strong>Data:</strong> <?= htmlspecialchars($linha["data_compra"]) ?></li>
                            </ul>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="mensagem mensagem-aviso">Este cliente ainda não efetuou compras.</div>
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
