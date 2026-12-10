<?php
require_once __DIR__ . "/../ligacao.php";

$mensagem = "";
$classeMensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $categoria = trim($_POST["categoria"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");
    $preco = (float) ($_POST["preco"] ?? 0);

    if ($nome === "" || $categoria === "" || $descricao === "" || $preco <= 0) {
        $mensagem = "Erro: Preencha todos os campos e indique um preço válido.";
        $classeMensagem = "mensagem-erro";
    } else {
        $nomeEsc = mysqli_real_escape_string($ligacao, $nome);
        $catEsc = mysqli_real_escape_string($ligacao, $categoria);
        $descEsc = mysqli_real_escape_string($ligacao, $descricao);

        $sql = "INSERT INTO menu (nome, categoria, descricao, preco)
                VALUES ('$nomeEsc', '$catEsc', '$descEsc', $preco)";

        if (mysqli_query($ligacao, $sql)) {
            $mensagem = "Sucesso: Produto inserido no menu com o ID #" . mysqli_insert_id($ligacao) . ".";
            $classeMensagem = "mensagem-sucesso";
        } else {
            $mensagem = "Erro ao inserir produto: " . mysqli_error($ligacao);
            $classeMensagem = "mensagem-erro";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger House — Inserir Produto</title>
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
                <h1>Inserir Produto no Menu</h1>
                <p>Adicione um novo produto ao menu da hamburgueria.</p>
            </div>

            <?php if ($mensagem !== ""): ?>
            <div class="mensagem <?= $classeMensagem ?>">
                <?= htmlspecialchars($mensagem) ?>
            </div>
            <?php endif; ?>

            <form method="post" action="" class="formulario">
                <div class="campo">
                    <label for="nome">Nome do produto <span class="obrigatorio">*</span></label>
                    <input type="text" id="nome" name="nome" required maxlength="100">
                </div>

                <div class="campo">
                    <label for="categoria">Categoria <span class="obrigatorio">*</span></label>
                    <select id="categoria" name="categoria" required>
                        <option value="">-- Selecione a categoria --</option>
                        <option value="hambúrguer">Hambúrguer</option>
                        <option value="acompanhamento">Acompanhamento</option>
                        <option value="bebida">Bebida</option>
                        <option value="sobremesa">Sobremesa</option>
                    </select>
                </div>

                <div class="campo">
                    <label for="descricao">Descrição <span class="obrigatorio">*</span></label>
                    <input type="text" id="descricao" name="descricao" required maxlength="200">
                </div>

                <div class="campo">
                    <label for="preco">Preço (€) <span class="obrigatorio">*</span></label>
                    <input type="number" id="preco" name="preco" step="0.01" min="0.01" required>
                </div>

                <button type="submit" class="botao">Guardar Produto</button>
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