<?php
require_once __DIR__ . "/../ligacao.php";

$mensagem = "";
$classeMensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $idCliente = (int) ($_POST["id_cliente"] ?? 0);
    $idMenu = (int) ($_POST["id_menu"] ?? 0);
    $quantidade = (int) ($_POST["quantidade"] ?? 0);
    $dataCompra = trim($_POST["data_compra"] ?? "");

    if ($idCliente <= 0 || $idMenu <= 0 || $quantidade <= 0 || $dataCompra === "") {
        $mensagem = "Erro: Selecione o cliente, o produto, a quantidade e a data/hora.";
        $classeMensagem = "mensagem-erro";
    } else {
        $dataSQL = str_replace("T", " ", $dataCompra);
        if (strlen($dataSQL) === 16) {
            $dataSQL .= ":00";
        }
        $dataEsc = mysqli_real_escape_string($ligacao, $dataSQL);

        $sql = "INSERT INTO compra (data_compra, quantidade, id_cliente, id_menu)
                VALUES ('$dataEsc', $quantidade, $idCliente, $idMenu)";

        if (mysqli_query($ligacao, $sql)) {
            $mensagem = "Sucesso: Compra registada com o ID #" . mysqli_insert_id($ligacao) . ".";
            $classeMensagem = "mensagem-sucesso";
        } else {
            $mensagem = "Erro ao registar compra: " . mysqli_error($ligacao);
            $classeMensagem = "mensagem-erro";
        }
    }
}

$resClientes = mysqli_query($ligacao, "SELECT id_cliente, nome FROM cliente ORDER BY nome ASC");
$resProdutos = mysqli_query($ligacao, "SELECT id_menu, nome, preco FROM menu ORDER BY nome ASC");
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger House — Inserir Compra</title>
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
                <span class="etiqueta-menu">Inserir:</span>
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
                <h1>Inserir Compra</h1>
                <p>Registe uma compra</p>
            </div>

            <?php if ($mensagem !== ""): ?>
            <div class="mensagem <?= $classeMensagem ?>">
                <?= htmlspecialchars($mensagem) ?>
            </div>
            <?php endif; ?>

            <form method="post" action="" class="formulario">
                <div class="campo">
                    <label for="id_cliente">Cliente <span class="obrigatorio">*</span></label>
                    <select id="id_cliente" name="id_cliente" required>
                        <option value="">-- Selecione o cliente --</option>
                        <?php while ($cli = mysqli_fetch_assoc($resClientes)): ?>
                        <option value="<?= (int) $cli["id_cliente"] ?>">
                            <?= htmlspecialchars($cli["nome"]) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="campo">
                    <label for="id_menu">Produto <span class="obrigatorio">*</span></label>
                    <select id="id_menu" name="id_menu" required>
                        <option value="">-- Selecione o produto --</option>
                        <?php while ($prod = mysqli_fetch_assoc($resProdutos)): ?>
                        <option value="<?= (int) $prod["id_menu"] ?>">
                            <?= htmlspecialchars($prod["nome"]) ?>
                            (<?= number_format((float) $prod["preco"], 2, ",", ".") ?> €)
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="campo">
                    <label for="quantidade">Quantidade <span class="obrigatorio">*</span></label>
                    <input type="number" id="quantidade" name="quantidade" min="1" value="1" required>
                </div>

                <div class="campo">
                    <label for="data_compra">Data e hora da compra <span class="obrigatorio">*</span></label>
                    <input type="datetime-local" id="data_compra" name="data_compra" value="<?= date("Y-m-d\TH:i") ?>"
                        required>
                </div>

                <button type="submit" class="botao">Registar Compra</button>
            </form>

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