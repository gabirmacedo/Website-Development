<?php
require_once "../ligacao.php";
require_once "../cabecalho.php";

$minPontos = isset($_GET["min_pontos"]) && $_GET["min_pontos"] !== "" ? (int) $_GET["min_pontos"] : null;
$resultado = null;

if ($minPontos !== null) {
    if ($minPontos < 0) {
        $minPontos = 0;
    }
    $sql = "SELECT cp.id_cliente AS numero_cartao,
                   c.nome,
                   c.email,
                   cp.pontos,
                   cp.data_adesao
            FROM cartao_pontos cp
            INNER JOIN cliente c ON cp.id_cliente = c.id_cliente
            WHERE cp.pontos >= $minPontos
            ORDER BY cp.pontos DESC, c.nome ASC";
    $resultado = mysqli_query($ligacao, $sql);
}
?>

<div class="page-header">
    <div>
        <h1>04. Clientes com Mais Pontos</h1>
        <p>Indique um número mínimo de pontos para listar clientes com pontuação igual ou superior.</p>
    </div>
</div>

<form method="get" action="" class="form-box">
    <div class="form-group">
        <label for="min_pontos">Pontuação mínima</label>
        <input type="number" id="min_pontos" name="min_pontos" class="form-control" min="0"
            value="<?= $minPontos !== null ? (int) $minPontos : "100" ?>">
    </div>
    <button type="submit" class="btn btn-primary">Filtrar Clientes</button>
</form>

<?php if ($minPontos === null) : ?>
<div class="alert alert-info">Indique uma pontuação mínima e clique em "Filtrar Clientes".</div>
<?php elseif ($resultado && mysqli_num_rows($resultado) > 0) : ?>
<div class="cards-grid">
    <?php while ($linha = mysqli_fetch_assoc($resultado)) : ?>
    <article class="info-card">
        <span class="pill"><?= (int) $linha["pontos"] ?> Pontos</span>
        <h2><?= htmlspecialchars($linha["nome"]) ?></h2>
        <ul class="detail-list">
            <li><strong>Cartão Nº:</strong> <?= (int) $linha["numero_cartao"] ?></li>
            <li><strong>Adesão:</strong> <?= htmlspecialchars($linha["data_adesao"]) ?></li>
            <li><strong>E-mail:</strong> <?= htmlspecialchars($linha["email"]) ?></li>
        </ul>
    </article>
    <?php endwhile; ?>
</div>
<?php else : ?>
<div class="alert alert-error">Nenhum cliente tem pelo menos <?= (int) $minPontos ?> pontos.</div>
<?php endif; ?>

<div class="back-row">
    <a href="../index.php" class="btn btn-secondary">Voltar à Página Inicial</a>
</div>

<?php
require_once "../rodape.php";
mysqli_close($ligacao);
?>