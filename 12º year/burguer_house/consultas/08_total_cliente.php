<?php
require_once "../ligacao.php";
require_once "../cabecalho.php";

$sql = "SELECT c.id_cliente,
               c.nome,
               SUM(co.quantidade * m.preco) AS total_gasto
        FROM cliente c
        INNER JOIN compra co ON c.id_cliente = co.id_cliente
        INNER JOIN menu m ON co.id_menu = m.id_menu
        GROUP BY c.id_cliente, c.nome
        ORDER BY total_gasto DESC, c.nome ASC";
$resultado = mysqli_query($ligacao, $sql);
?>

<div class="page-header">
    <div>
        <h1>08. Total Gasto por Cliente</h1>
        <p>Valor acumulado por cada cliente através de SUM() e GROUP BY.</p>
    </div>
</div>

<?php if ($resultado && mysqli_num_rows($resultado) > 0) : ?>
<div class="cards-grid">
    <?php while ($linha = mysqli_fetch_assoc($resultado)) : ?>
    <article class="info-card">
        <span class="pill"><?= number_format((float) $linha["total_gasto"], 2, ",", ".") ?> €</span>
        <h2><?= htmlspecialchars($linha["nome"]) ?></h2>
        <ul class="detail-list">
            <li><strong>ID Cliente:</strong> #<?= (int) $linha["id_cliente"] ?></li>
            <li><strong>Total gasto:</strong> <?= number_format((float) $linha["total_gasto"], 2, ",", ".") ?> €</li>
        </ul>
    </article>
    <?php endwhile; ?>
</div>
<?php else : ?>
<div class="alert alert-info">Ainda não existem compras para calcular totais por cliente.</div>
<?php endif; ?>

<div class="back-row">
    <a href="../index.php" class="btn btn-secondary">Voltar à Página Inicial</a>
</div>

<?php
require_once "../rodape.php";
mysqli_close($ligacao);
?>