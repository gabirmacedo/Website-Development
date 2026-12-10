<?php
require_once "../ligacao.php";
require_once "../cabecalho.php";

$sql = "SELECT m.id_menu,
               m.nome,
               m.categoria,
               SUM(co.quantidade) AS total_vendido
        FROM menu m
        INNER JOIN compra co ON m.id_menu = co.id_menu
        GROUP BY m.id_menu, m.nome, m.categoria
        ORDER BY total_vendido DESC, m.nome ASC";
$resultado = mysqli_query($ligacao, $sql);
?>

<div class="page-header">
    <div>
        <h1>09. Produtos Mais Vendidos</h1>
        <p>Quantidade total vendida de cada produto, do mais vendido para o menos vendido.</p>
    </div>
</div>

<?php if ($resultado && mysqli_num_rows($resultado) > 0) : ?>
<div class="cards-grid">
    <?php while ($linha = mysqli_fetch_assoc($resultado)) : ?>
    <article class="info-card">
        <span class="pill"><?= (int) $linha["total_vendido"] ?> Unidades</span>
        <h2><?= htmlspecialchars($linha["nome"]) ?></h2>
        <ul class="detail-list">
            <li><strong>Categoria:</strong> <?= ucfirst(htmlspecialchars($linha["categoria"])) ?></li>
            <li><strong>Total vendido:</strong> <?= (int) $linha["total_vendido"] ?></li>
        </ul>
    </article>
    <?php endwhile; ?>
</div>
<?php else : ?>
<div class="alert alert-info">Ainda não há vendas registadas.</div>
<?php endif; ?>

<div class="back-row">
    <a href="../index.php" class="btn btn-secondary">Voltar à Página Inicial</a>
</div>

<?php
require_once "../rodape.php";
mysqli_close($ligacao);
?>