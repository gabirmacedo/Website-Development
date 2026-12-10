<?php
require_once "../ligacao.php";
require_once "../cabecalho.php";

$resClientes = mysqli_query($ligacao, "SELECT id_cliente, nome FROM cliente ORDER BY nome ASC");
$idCliente = isset($_GET["id_cliente"]) && $_GET["id_cliente"] !== "" ? (int) $_GET["id_cliente"] : 0;
$resultado = null;

if ($idCliente > 0) {
    $sql = "SELECT co.id_compra,
                   co.data_compra,
                   co.quantidade,
                   m.nome AS produto,
                   m.preco,
                   (co.quantidade * m.preco) AS valor_registo
            FROM compra co
            INNER JOIN menu m ON co.id_menu = m.id_menu
            WHERE co.id_cliente = $idCliente
            ORDER BY co.data_compra DESC, co.id_compra DESC";
    $resultado = mysqli_query($ligacao, $sql);
}
?>

<div class="page-header">
    <div>
        <h1>07. Compras de um Cliente</h1>
        <p>Selecione um cliente para visualizar o histórico de produtos, quantidades, datas e valores.</p>
    </div>
</div>

<form method="get" action="" class="form-box">
    <div class="form-group">
        <label for="id_cliente">Cliente</label>
        <select id="id_cliente" name="id_cliente" class="form-control">
            <option value="">-- Escolha um cliente --</option>
            <?php while ($cli = mysqli_fetch_assoc($resClientes)) : ?>
            <option value="<?= (int) $cli["id_cliente"] ?>"
                <?= ($idCliente === (int) $cli["id_cliente"]) ? "selected" : "" ?>>
                <?= htmlspecialchars($cli["nome"]) ?>
            </option>
            <?php endwhile; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Ver Histórico</button>
</form>

<?php if ($idCliente === 0) : ?>
<div class="alert alert-info">Selecione um cliente acima para ver o respetivo histórico de compras.</div>
<?php elseif ($resultado && mysqli_num_rows($resultado) > 0) : ?>
<div class="cards-grid">
    <?php while ($linha = mysqli_fetch_assoc($resultado)) : ?>
    <article class="info-card">
        <span class="pill"><?= number_format((float) $linha["valor_registo"], 2, ",", ".") ?> €</span>
        <h2><?= htmlspecialchars($linha["produto"]) ?></h2>
        <ul class="detail-list">
            <li><strong>Quantidade:</strong> <?= (int) $linha["quantidade"] ?></li>
            <li><strong>Data:</strong> <?= htmlspecialchars($linha["data_compra"]) ?></li>
            <li><strong>Preço unitário:</strong> <?= number_format((float) $linha["preco"], 2, ",", ".") ?> €</li>
        </ul>
    </article>
    <?php endwhile; ?>
</div>
<?php else : ?>
<div class="alert alert-info">Este cliente ainda não possui compras registadas.</div>
<?php endif; ?>

<div class="back-row">
    <a href="../index.php" class="btn btn-secondary">Voltar à Página Inicial</a>
</div>

<?php
require_once "../rodape.php";
mysqli_close($ligacao);
?>