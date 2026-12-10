<?php
require_once __DIR__ . "/../ligacao.php";

$sql = "SELECT c.id_cliente,
               c.nome,
               c.morada,
               c.contacto,
               c.email
        FROM cliente c
        LEFT JOIN compra co ON c.id_cliente = co.id_cliente
        WHERE co.id_compra IS NULL
        ORDER BY c.nome ASC";
$resultado = mysqli_query($ligacao, $sql);
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger House — Clientes Sem Compras</title>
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
                <h1>Clientes Sem Compras</h1>
                <p>Clientes registados que ainda não efetuaram compras</p>
            </div>

            <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>
            <div class="grelha-cartoes">
                <?php while ($linha = mysqli_fetch_assoc($resultado)): ?>
                <article class="cartao">
                    <span class="etiqueta etiqueta-escura">Sem Compras</span>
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
            <div class="mensagem mensagem-aviso">Todos os clientes já efetuaram pelo menos uma compra.</div>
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