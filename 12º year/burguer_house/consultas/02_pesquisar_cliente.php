<?php
require_once "../ligacao.php";
require_once "../cabecalho.php";

$termo = trim($_GET["nome"] ?? "");
$resultado = null;

if ($termo !== "") {
    $termoEsc = mysqli_real_escape_string($ligacao, $termo);
    $sql = "SELECT id_cliente, nome, morada, contacto, email
            FROM cliente
            WHERE nome LIKE '%$termoEsc%'
            ORDER BY nome ASC";
    $resultado = mysqli_query($ligacao, $sql);
}
?>

<div class="page-header">
    <div>
        <h1>02. Pesquisar Cliente</h1>
        <p>Introduza parte ou a totalidade do nome do cliente.</p>
    </div>
</div>

<form method="get" action="" class="form-box">
    <div class="form-group">
        <label for="nome">Nome do cliente</label>
        <input type="text" id="nome" name="nome" class="form-control" placeholder="Ex.: Ana, Costa..."
            value="<?= htmlspecialchars($termo) ?>">
    </div>
    <button type="submit" class="btn btn-primary">Pesquisar</button>
</form>

<?php if ($termo === "") : ?>
<div class="alert alert-info">Escreva um nome no campo acima para pesquisar clientes.</div>
<?php elseif ($resultado && mysqli_num_rows($resultado) > 0) : ?>
<div class="cards-grid">
    <?php while ($linha = mysqli_fetch_assoc($resultado)) : ?>
    <article class="info-card">
        <span class="pill">Cliente #<?= (int) $linha["id_cliente"] ?></span>
        <h2><?= htmlspecialchars($linha["nome"]) ?></h2>
        <ul class="detail-list">
            <li><strong>Morada:</strong> <?= htmlspecialchars($linha["morada"]) ?></li>
            <li><strong>Contacto:</strong> <?= htmlspecialchars($linha["contacto"]) ?></li>
            <li><strong>E-mail:</strong> <?= htmlspecialchars($linha["email"]) ?></li>
        </ul>
    </article>
    <?php endwhile; ?>
</div>
<?php else : ?>
<div class="alert alert-error">Nenhum cliente encontrado com o nome "<?= htmlspecialchars($termo) ?>".</div>
<?php endif; ?>

<div class="back-row">
    <a href="../index.php" class="btn btn-secondary">Voltar à Página Inicial</a>
</div>

<?php
require_once "../rodape.php";
mysqli_close($ligacao);
?>