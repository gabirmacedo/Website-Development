<?php
require_once __DIR__ . "/../ligacao.php";

$mensagem = "";
$classeMensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $idCliente = (int) ($_POST["id_cliente"] ?? 0);
    $pontos = (int) ($_POST["pontos"] ?? 0);
    $dataAdesao = trim($_POST["data_adesao"] ?? "");
    $estado = (int) ($_POST["estado"] ?? 1);

    if ($idCliente <= 0 || $dataAdesao === "" || $pontos < 0) {
        $mensagem = "Erro: Selecione um cliente e preencha os pontos e a data de adesão.";
        $classeMensagem = "mensagem-erro";
    } else {
        $dataEsc = mysqli_real_escape_string($ligacao, $dataAdesao);
        $sql = "INSERT INTO cartao_pontos (id_cliente, estado, pontos, data_adesao)
                VALUES ($idCliente, $estado, $pontos, '$dataEsc')";

        if (mysqli_query($ligacao, $sql)) {
            $mensagem = "Sucesso: Cartão de pontos #" . $idCliente . " associado com sucesso.";
            $classeMensagem = "mensagem-sucesso";
        } else {
            $mensagem = "Erro ao inserir cartão (verifique se este cliente já tem cartão): " . mysqli_error($ligacao);
            $classeMensagem = "mensagem-erro";
        }
    }
}

$resClientes = mysqli_query($ligacao, "SELECT id_cliente, nome FROM cliente ORDER BY nome ASC");
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger House — Inserir Cartão de Pontos</title>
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
                <h1>Inserir Cartão de Pontos</h1>
                <p>Associe um cartão de pontos a um cliente.</p>
            </div>

            <?php if ($mensagem !== ""): ?>
            <div class="mensagem <?= $classeMensagem ?>">
                <?= htmlspecialchars($mensagem) ?>
            </div>
            <?php endif; ?>

            <form method="post" action="" class="formulario">
                <div class="campo">
                    <label for="id_cliente">Cliente / Número do Cartão <span class="obrigatorio">*</span></label>
                    <select id="id_cliente" name="id_cliente" required>
                        <option value="">-- Selecione o cliente --</option>
                        <?php while ($cli = mysqli_fetch_assoc($resClientes)): ?>
                        <option value="<?= (int) $cli["id_cliente"] ?>">
                            Cartão #<?= (int) $cli["id_cliente"] ?> - <?= htmlspecialchars($cli["nome"]) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="campo">
                    <label for="pontos">Pontos <span class="obrigatorio">*</span></label>
                    <input type="number" id="pontos" name="pontos" min="0" value="0" required>
                </div>

                <div class="campo">
                    <label for="data_adesao">Data de adesão <span class="obrigatorio">*</span></label>
                    <input type="date" id="data_adesao" name="data_adesao" value="<?= date("Y-m-d") ?>" required>
                </div>

                <div class="campo">
                    <label for="estado">Estado <span class="obrigatorio">*</span></label>
                    <select id="estado" name="estado" required>
                        <option value="1">Ativo</option>
                        <option value="0">Inativo</option>
                    </select>
                </div>

                <button type="submit" class="botao">Associar Cartão</button>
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