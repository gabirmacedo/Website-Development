<?php
require_once __DIR__ . "/../ligacao.php";

$mensagem = "";
$classeMensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $morada = trim($_POST["morada"] ?? "");
    $contacto = trim($_POST["contacto"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nome === "" || $morada === "" || $contacto === "" || $email === "") {
        $mensagem = "Erro: Todos os campos obrigatórios devem ser preenchidos.";
        $classeMensagem = "mensagem-erro";
    } else {
        $nomeEsc = mysqli_real_escape_string($ligacao, $nome);
        $moradaEsc = mysqli_real_escape_string($ligacao, $morada);
        $contactoEsc = mysqli_real_escape_string($ligacao, $contacto);
        $emailEsc = mysqli_real_escape_string($ligacao, $email);

        $sql = "INSERT INTO cliente (nome, morada, contacto, email)
                VALUES ('$nomeEsc', '$moradaEsc', '$contactoEsc', '$emailEsc')";

        if (mysqli_query($ligacao, $sql)) {
            $mensagem = "Sucesso: Cliente registado com o ID #" . mysqli_insert_id($ligacao) . ".";
            $classeMensagem = "mensagem-sucesso";
        } else {
            $mensagem = "Erro ao inserir cliente: " . mysqli_error($ligacao);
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
    <title>Burger House — Inserir Cliente</title>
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
            <h1>Inserir Cliente</h1>
            <p>Preencha os dados do cliente. Os campos com * são obrigatórios.</p>
        </div>

        <?php if ($mensagem !== ""): ?>
            <div class="mensagem <?= $classeMensagem ?>">
                <?= htmlspecialchars($mensagem) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="" class="formulario">
            <div class="campo">
                <label for="nome">Nome <span class="obrigatorio">*</span></label>
                <input type="text" id="nome" name="nome" required maxlength="100">
            </div>

            <div class="campo">
                <label for="morada">Morada <span class="obrigatorio">*</span></label>
                <input type="text" id="morada" name="morada" required maxlength="200">
            </div>

            <div class="campo">
                <label for="contacto">Contacto <span class="obrigatorio">*</span></label>
                <input type="text" id="contacto" name="contacto" required maxlength="20">
            </div>

            <div class="campo">
                <label for="email">Email <span class="obrigatorio">*</span></label>
                <input type="email" id="email" name="email" required maxlength="100">
            </div>

            <button type="submit" class="botao">Registar Cliente</button>
        </form>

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
