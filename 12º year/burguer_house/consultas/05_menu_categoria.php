<?php
require_once "../ligacao.php";
require_once "../cabecalho.php";

$categoria = trim($_GET["categoria"] ?? "hambúrguer");
$catEsc = mysqli_real_escape_string($ligacao, $categoria);

$sql = "SELECT id_menu, nome, categoria, descricao, preco
        FROM menu
        WHERE categoria = '$catEsc'
        ORDER BY nome ASC";
$resultado = mysqli_query($ligacao, $sql);
?>

<div class="page-header">
    <div>
        <h1>05. Menu por Categoria</h1>
        <p>Escolha uma categoria para ver o nome, descrição e preço dos produtos.</p>
    </div>
</div>

<form method="get" action="" class="form-box">
    <div class="form-group">
        <label for="categoria">Categoria do menu</label>
        <select id="categoria" name="categoria" class="form-control">
            <option value="hambúrguer" <?= $categoria === "hambúrguer" ? "selected" : "" ?>>Hambúrguer</option>
            <option value="acompanhamento" <?= $categoria === "acompanhamento" ? "selected" : "" ?>>Acompanhamento
            </option>
            <option value="bebida" <?= $categoria === "bebida" ? "selected" : "" ?>>Bebida</option>
            <option value="sobremesa" <?= $categoria === "sobremesa" ? "selected" : "" ?>>Sobremesa</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Ver Produtos</button>
</form>

<?php if ($resultado && mysqli_num_rows($resultado) > 0) : ?>
<div class="cards-grid">
    <?php while ($linha = mysqli_fetch_assoc($resultado)) : ?>
    <article class="info-card">
        <span class="pill"><?= ucfirst(htmlspecialchars($linha["categoria"])) ?></span>
        <h2><?= htmlspecialchars($linha["nome"]) ?></h2>
        <ul class="detail-list">
            <li><?= htmlspecialchars($linha["descricao"]) ?></li>
            <li><strong>Preço:</strong> <?= number_format((float) $linha["preco"], 2, ",", ".") ?> €</li>
        </ul>
    </article>
    <?php endwhile; ?>
</div>
<?php else : ?>
<div class="alert alert-info">Não existem produtos na categoria "<?= htmlspecialchars($categoria) ?>".</div>
<?php endif; ?>

<div class="back-row">
    <a href="../index.php" class="btn btn-secondary">Voltar à Página Inicial</a>
</div>

<?php
require_once "../rodape.php";
mysqli_close($ligacao);
?>