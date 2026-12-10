<?php
require_once "../ligacao.php";
require_once "../cabecalho.php";

$sql = "SELECT c.id_cliente,
               c.nome,
               c.morada,
               c.contacto,
               c.email
        FROM cliente c
        LEFT JOIN compra co ON c.id_cliente = co.id_cliente
        WHERE co.id_compra IS NULL
        ORDER BY c.nome ASC";
$resultado = mysqli_query($ligacao, $sql);
?>

<div class="page-header">
    <div>
        <h1>10. Clientes Sem Compras</h1>
        <p>Clientes registados que ainda não efetuaram qualquer compra (LEFT JOIN + IS NULL).</p>
    </div>
</div>

<?php if ($resultado && mysqli_num_rows($resultado) > 0) : ?>
<div class="cards-grid">
    <?php while ($linha = mysqli_fetch_assoc($resultado)) : ?>
    <article class="info-card">
        <span class="pill pill-dark">Sem Compras</span>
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
<div class="alert alert-info">Todos os clientes registados já efetuaram pelo menos uma compra.</div>
<?php endif; ?>

<div class="back-row">
    <a href="../index.php" class="btn btn-secondary">Voltar à Página Inicial</a>
</div>

<?php
require_once "../rodape.php";
mysqli_close($ligacao);
?>