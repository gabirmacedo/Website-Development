<?php
require_once __DIR__ . "/../ligacao.php";

$categoriaSelecionada = trim($_POST["categoria"] ?? "");
$resultado = null;

if ($_SERVER["REQUEST_METHOD"] === "POST" && $categoriaSelecionada !== "") {
    $catEsc = mysqli_real_escape_string($ligacao, $categoriaSelecionada);
    $sql = "SELECT id_menu, nome, categoria, descricao, preco
            FROM menu
            WHERE categoria = '$catEsc'
            ORDER BY nome ASC";
    $resultado = mysqli_query($ligacao, $sql);
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger House — Menu por Categoria</title>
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
                <h1>Consultar Menu por Categoria</h1>
                <p>Escolha uma categoria para visualizar o nome, a descrição e o preço dos produtos.</p>
            </div>

            <form method="post" action="" class="formulario">
                <div class="campo">
                    <label for="categoria">Categoria</label>
                    <select id="categoria" name="categoria" required>
                        <option value="">-- Selecione uma categoria --</option>
                        <option value="hambúrguer" <?= $categoriaSelecionada === "hambúrguer" ? "selected" : "" ?>>
                            Hambúrguer</option>
                        <option value="acompanhamento"
                            <?= $categoriaSelecionada === "acompanhamento" ? "selected" : "" ?>>Acompanhamento</option>
                        <option value="bebida" <?= $categoriaSelecionada === "bebida" ? "selected" : "" ?>>Bebida
                        </option>
                        <option value="sobremesa" <?= $categoriaSelecionada === "sobremesa" ? "selected" : "" ?>>
                            Sobremesa</option>
                    </select>
                </div>
                <button type="submit" class="botao">Mostrar Produtos</button>
            </form>

            <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
            <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>
            <div class="grelha-cartoes">
                <?php while ($linha = mysqli_fetch_assoc($resultado)): ?>
                <article class="cartao">
                    <span class="etiqueta"><?= ucfirst(htmlspecialchars($linha["categoria"])) ?></span>
                    <h2><?= htmlspecialchars($linha["nome"]) ?></h2>
                    <ul>
                        <li><strong>Descrição:</strong> <?= htmlspecialchars($linha["descricao"]) ?></li>
                        <li><strong>Preço:</strong> <?= number_format((float) $linha["preco"], 2, ",", ".") ?> €</li>
                    </ul>
                </article>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="mensagem mensagem-aviso">Não existem produtos nessa categoria.</div>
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