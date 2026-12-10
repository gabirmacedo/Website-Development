<?php
require_once "../ligacao.php";
require_once "../cabecalho.php";

$sql = "SELECT id_cliente, nome, morada, contacto, email
        FROM cliente
        ORDER BY nome ASC";
$resultado = mysqli_query($ligacao, $sql);
?>

<div class="page-header">
    <div>
        <h1>01. Listar Clientes</h1>
        <p>Todos os clientes registados, ordenados alfabeticamente pelo nome.</p>
    </div>
</div>

<?php if ($resultado && mysqli_num_rows($resultado) > 0) : ?>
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
<div class="alert alert-info">Não existem clientes registados.</div>
<?php endif; ?>

<div class="back-row">
    <a href="../index.php" class="btn btn-secondary">Voltar à Página Inicial</a>
</div>

<?php
require_once "../rodape.php";
mysqli_close($ligacao);
?>