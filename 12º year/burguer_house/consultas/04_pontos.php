<?php
require_once __DIR__ . "/../ligacao.php";

$pontosMinimos = isset($_POST["pontos"]) ? (int) $_POST["pontos"] : 100;
$resultado = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sql = "SELECT cp.id_cliente AS numero_cartao,
                   c.nome,
                   cp.pontos,
                   cp.data_adesao
            FROM cartao_pontos cp
            INNER JOIN cliente c ON cp.id_cliente = c.id_cliente
            WHERE cp.pontos >= $pontosMinimos
            ORDER BY cp.pontos DESC, c.nome ASC";
    $resultado = mysqli_query($ligacao, $sql);
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger House — 04. Clientes com Mais Pontos</title>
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
            <h1>04. Clientes com Mais Pontos</h1>
            <p>Indique o número mínimo de pontos para apresentar os clientes com pontuação igual ou superior.</p>
        </div>

        <form method="post" action="" class="formulario">
            <div class="campo">
                <label for="pontos">Número mínimo de pontos</label>
                <input type="number" id="pontos" name="pontos" min="0" value="<?= (int) $pontosMinimos ?>" required>
            </div>
            <button type="submit" class="botao">Consultar Pontos</button>
        </form>

        <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
            <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>
                <div class="grelha-cartoes">
                    <?php while ($linha = mysqli_fetch_assoc($resultado)): ?>
                        <article class="cartao">
                            <span class="etiqueta"><?= (int) $linha["pontos"] ?> pontos</span>
                            <h2><?= htmlspecialchars($linha["nome"]) ?></h2>
                            <ul>
                                <li><strong>Cartão Nº:</strong> <?= (int) $linha["numero_cartao"] ?></li>
                                <li><strong>Data de adesão:</strong> <?= htmlspecialchars($linha["data_adesao"]) ?></li>
                            </ul>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="mensagem mensagem-erro">Nenhum cliente possui <?= (int) $pontosMinimos ?> ou mais pontos.</div>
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
