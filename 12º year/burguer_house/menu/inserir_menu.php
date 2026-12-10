<?php
require_once "../ligacao.php";
require_once "../cabecalho.php";

$mensagem = "";
$tipoMensagem = "";
$categoriasValidas = ["hambúrguer", "acompanhamento", "bebida", "sobremesa"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $categoria = trim($_POST["categoria"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");
    $preco = (float) ($_POST["preco"] ?? 0);

    if ($nome === "" || !in_array($categoria, $categoriasValidas, true) || $descricao === "" || $preco <= 0) {
        $mensagem = "Preencha nome, categoria válida, descrição e um preço superior a 0,00 €.";
        $tipoMensagem = "error";
    } else {
        $nomeEsc = mysqli_real_escape_string($ligacao, $nome);
        $catEsc = mysqli_real_escape_string($ligacao, $categoria);
        $descEsc = mysqli_real_escape_string($ligacao, $descricao);

        $sql = "INSERT INTO menu (nome, categoria, descricao, preco)
                VALUES ('$nomeEsc', '$catEsc', '$descEsc', $preco)";

        if (mysqli_query($ligacao, $sql)) {
            $mensagem = "Produto inserido no menu com sucesso!";
            $tipoMensagem = "success";
        } else {
            $mensagem = "Erro ao inserir produto: " . mysqli_error($ligacao);
            $tipoMensagem = "error";
        }
    }
}
?>

<div class="page-header">
    <div>
        <h1>Inserir Produto do Menu</h1>
        <p>Adicione um novo item ao catálogo da Burger House.</p>
    </div>
</div>

<?php if ($mensagem !== "") : ?>
<div class="alert alert-<?= $tipoMensagem === "success" ? "success" : "error" ?>">
    <?= htmlspecialchars($mensagem) ?>
</div>
<?php endif; ?>

<form method="post" action="" class="form-box">
    <div class="form-group">
        <label for="nome">Nome do produto <span class="req">*</span></label>
        <input type="text" id="nome" name="nome" class="form-control" required maxlength="100"
            value="<?= htmlspecialchars($_POST["nome"] ?? "") ?>">
    </div>

    <div class="form-group">
        <label for="categoria">Categoria <span class="req">*</span></label>
        <select id="categoria" name="categoria" class="form-control" required>
            <option value="">-- Selecione uma categoria --</option>
            <?php foreach ($categoriasValidas as $cat) : ?>
            <option value="<?= htmlspecialchars($cat) ?>"
                <?= (($_POST["categoria"] ?? "") === $cat) ? "selected" : "" ?>>
                <?= ucfirst(htmlspecialchars($cat)) ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="descricao">Descrição <span class="req">*</span></label>
        <input type="text" id="descricao" name="descricao" class="form-control" required maxlength="200"
            value="<?= htmlspecialchars($_POST["descricao"] ?? "") ?>">
    </div>

    <div class="form-group">
        <label for="preco">Preço (€) <span class="req">*</span></label>
        <input type="number" id="preco" name="preco" class="form-control" step="0.01" min="0.01" required
            value="<?= htmlspecialchars($_POST["preco"] ?? "") ?>">
    </div>

    <button type="submit" class="btn btn-primary">Guardar Produto</button>
</form>

<div class="back-row">
    <a href="../index.php" class="btn btn-secondary">Voltar à Página Inicial</a>
    <a href="../consultas/05_menu_categoria.php" class="btn btn-primary">Consultar Menu</a>
</div>

<?php
require_once "../rodape.php";
mysqli_close($ligacao);
?>