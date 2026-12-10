<?php
require_once "../ligacao.php";
require_once "../cabecalho.php";

$sql = "SELECT cp.id_cliente AS numero_cartao,
               c.nome AS nome_cliente,
               cp.pontos,
               cp.data_adesao,
               cp.estado
        FROM cartao_pontos cp
        INNER JOIN cliente c ON cp.id_cliente = c.id_cliente
        ORDER BY cp.pontos DESC, c.nome ASC";
$resultado = mysqli_query($ligacao, $sql);
?>

<div class="page-header">
    <div>
        <h1>03. Cartões de Pontos</h1>
        <p>Número do cartão, nome do cliente, pontos acumulados e data de adesão.</p>
    </div>
</div>

<?php if ($resultado && mysqli_num_rows($resultado) > 0) : ?>
<div class="cards-grid">
    <?php while ($linha = mysqli_fetch_assoc($resultado)) : ?>
    <article class="info-card">
        <span class="pill">Cartão Nº <?= (int) $linha["numero_cartao"] ?></span>
        <span class="pill pill-dark"><?= ((int) $linha["estado"] === 1) ? "Ativo" : "Inativo" ?></span>
        <h2><?= htmlspecialchars($linha["nome_cliente"]) ?></h2>
        <ul class="detail-list">
            <li><strong>Pontos acumulados:</strong> <?= (int) $linha["pontos"] ?> pts</li>
            <li><strong>Data de adesão:</strong> <?= htmlspecialchars($linha["data_adesao"]) ?></li>
        </ul>
    </article>
    <?php endwhile; ?>
</div>
<?php else : ?>
<div class="alert alert-info">Não existem cartões de pontos registados.</div>
<?php endif; ?>

<div class="back-row">
    <a href="../index.php" class="btn btn-secondary">Voltar à Página Inicial</a>
</div>

<?php
require_once "../rodape.php";
mysqli_close($ligacao);
?>