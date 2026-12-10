<?php
require_once __DIR__ . "/../ligacao.php";

$nomePesquisa = trim($_POST["nome"] ?? "");
$resultado = null;

if ($_SERVER["REQUEST_METHOD"] === "POST" && $nomePesquisa !== "") {
    $nomeEsc = mysqli_real_escape_string($ligacao, $nomePesquisa);
    $sql = "SELECT id_cliente, nome, morada, contacto, email
            FROM cliente
            WHERE nome LIKE '%$nomeEsc%'
            ORDER BY nome ASC";
    $resultado = mysqli_query($ligacao, $sql);
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger House — Pesquisar Cliente</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <header>
        <div class="topo">
            <a href="../index.php" class="logo-area">
                <span class="logo-simbolo"><img src="../imagens/IMG_5310-scaled.jpg" height="100"
                        alt="Burger House"></span>
                <span class="logo-titulo">BURGER HOUSE</span>
            </a>
            <a href="../index.php" class="botao botao-amarelo">Página Inicial</a>
        </div>
    </header>

    <nav>
        <div class="menu-navegacao">
            <div class="grupo-links">
                <a href="../index.php" class="link-inicio">Início</a>
                <a href="../clientes/inserir_cliente.php">Cliente</a>
                <a href="../cartoes/inserir_cartao.php">Cartão</a>
                <a href="../menu/inserir_menu.php">Produto</a>
                <a href="../compras/inserir_compra.php">Compra</a>
            </div>
            <div class="grupo-links">
                <span class="etiqueta-menu">Consultas:</span>
                <a href="../consultas/01_clientes.php">Listar Clientes</a>
                <a href="../consultas/02_pesquisar_cliente.php">Pesquisar Cliente</a>
                <a href="../consultas/03_cartoes.php">Cartões</a>
                <a href="../consultas/04_pontos.php">Mais Pontos</a>
                <a href="../consultas/05_menu_categoria.php">Menu por Categoria</a>
                <a href="../consultas/06_compras_data.php">Compras por Data</a>
                <a href="../consultas/07_compras_cliente.php">Compras de Cliente</a>
                <a href="../consultas/08_total_cliente.php">Total por Cliente</a>
                <a href="../consultas/09_produtos_vendidos.php">Mais Vendidos</a>
                <a href="../consultas/10_clientes_sem_compras.php">Sem Compras</a>
            </div>
        </div>
    </nav>

    <main>
        <section class="conteudo">
            <div class="cabecalho-pagina">
                <h1>Pesquisar Cliente</h1>
                <p>Introduza um nome para pesquisar os clientes correspondentes.</p>
            </div>

            <form method="post" action="" class="formulario">
                <div class="campo">
                    <label for="nome">Nome do cliente</label>
                    <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($nomePesquisa) ?>" required>
                </div>
                <button type="submit" class="botao">Pesquisar</button>
            </form>

            <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
            <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>
            <div class="grelha-cartoes">
                <?php while ($linha = mysqli_fetch_assoc($resultado)): ?>
                <article class="cartao">
                    <span class="etiqueta">Cliente #<?= (int) $linha["id_cliente"] ?></span>
                    <h2><?= htmlspecialchars($linha["nome"]) ?></h2>
                    <ul>
                        <li><strong>Morada:</strong> <?= htmlspecialchars($linha["morada"]) ?></li>
                        <li><strong>Contacto:</strong> <?= htmlspecialchars($linha["contacto"]) ?></li>
                        <li><strong>Email:</strong> <?= htmlspecialchars($linha["email"]) ?></li>
                    </ul>
                </article>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="mensagem mensagem-erro">Nenhum cliente encontrado com esse nome.</div>
            <?php endif; ?>
            <?php endif; ?>

            <div class="voltar-inicio">
                <a href="../index.php" class="botao botao-amarelo">Regressar à Página Inicial</a>
            </div>
        </section>
    </main>

    <footer>
        Burger House &copy; 2026 &mdash; Projeto da Gabi
    </footer>


</body>

</html>