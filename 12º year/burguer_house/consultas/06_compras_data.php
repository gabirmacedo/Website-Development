<?php
require_once "../ligacao.php";
require_once "../cabecalho.php";

$dataSelecionada = trim($_GET["data"] ?? "");
$resultado = null;

if ($dataSelecionada !== "") {
    $dataEsc = mysqli_real_escape_string($ligacao, $dataSelecionada);
    $sql = "SELECT co.id_compra,
                   co.data_compra,
                   co.quantidade,
                   c.nome AS nome_cliente,
                   m.nome AS nome_produto,
                   m.preco
            FROM compra co
            INNER JOIN cliente c ON co.id_cliente = c.id_cliente
            INNER JOIN menu m ON co.id_menu = m.id_menu
            WHERE DATE(co.data_compra) = '$dataEsc'
            ORDER BY co.data_compra ASC, co.id_compra ASC";
    $resultado = mysqli_query($ligacao, $sql);
}
?>

<div class="page-header">
    <div>
        <h1>06. Compras por Data</h1>
        <p>Selecione uma data para consultar os clientes, produtos, quantidades e datas/horas.</p>
    </div>
</div>

<form method="get" action="" class="form-box">
    <div class="form-group">
        <label for="data">Data da compra</label>
        <input type="date" id="data" name="data" class="form-control" value="<?= htmlspecialchars($dataSelecionada) ?>">
    </div>
    <button type="submit" class="btn btn-primary">Consultar Data</button>
</form>

<?php if ($dataSelecionada === "") : ?>
<div class="alert alert-info">Escolha uma data no formulário para ver as compras desse dia.</div>
<?php elseif ($resultado && mysqli_num_rows($resultado) > 0) : ?>
<div class="cards-grid">
    <?php while ($linha = mysqli_fetch_assoc($resultado)) : ?>
    <?php $subtotal = (int) $linha["quantidade"] * (float) $linha["preco"]; ?>
    <article class="info-card">
        <span class="pill">Compra #<?= (int) $linha["id_compra"] ?></span>
        <h2><?= htmlspecialchars($linha["nome_produto"]) ?></h2>
        <ul class="detail-list">
            <li><strong>Cliente:</strong> <?= htmlspecialchars($linha["nome_cliente"]) ?></li>
            <li><strong>Quantidade:</strong> <?= (int) $linha["quantidade"] ?></li>
            <li><strong>Data/Hora:</strong> <?= htmlspecialchars($linha["data_compra"]) ?></li>
            <li><strong>Valor do registo:</strong> <?= number_format($subtotal, 2, ",", ".") ?> €</li>
        </ul>
    </article>
    <?php endwhile; ?>
</div>
<?php else : ?>
<div class="alert alert-error">Não foram registadas compras no dia <?= htmlspecialchars($dataSelecionada) ?>.</div>
<?php endif; ?>

<div class="back-row">
    <a href="../index.php" class="btn btn-secondary">Voltar à Página Inicial</a>
</div>

<?php
require_once "../rodape.php";
mysqli_close($ligacao);
?>