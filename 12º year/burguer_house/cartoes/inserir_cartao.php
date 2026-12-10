<?php
require_once "../ligacao.php";
require_once "../cabecalho.php";

$mensagem = "";
$tipoMensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $idCliente = (int) ($_POST["id_cliente"] ?? 0);
    $pontos = (int) ($_POST["pontos"] ?? 0);
    $dataAdesao = trim($_POST["data_adesao"] ?? "");
    $estado = isset($_POST["estado"]) ? (int) $_POST["estado"] : 1;

    if ($idCliente <= 0 || $dataAdesao === "" || $pontos < 0) {
        $mensagem = "Preencha corretamente o cliente, a data de adesão e os pontos (não negativos).";
        $tipoMensagem = "error";
    } else {
        $dataEsc = mysqli_real_escape_string($ligacao, $dataAdesao);
        $sql = "INSERT INTO cartao_pontos (id_cliente, estado, pontos, data_adesao)
                VALUES ($idCliente, $estado, $pontos, '$dataEsc')";

        if (mysqli_query($ligacao, $sql)) {
            $mensagem = "Cartão de pontos associado com sucesso ao cliente #" . $idCliente . ".";
            $tipoMensagem = "success";
        } else {
            $mensagem = "Não foi possível inserir o cartão (verifique se o cliente já possui cartão): " . mysqli_error($ligacao);
            $tipoMensagem = "error";
        }
    }
}

$resClientes = mysqli_query($ligacao, "SELECT id_cliente, nome FROM cliente ORDER BY nome ASC");
?>

<div class="page-header">
    <div>
        <h1>Inserir Cartão de Pontos</h1>
        <p>Associe um cartão de pontos a um cliente registado.</p>
    </div>
</div>

<?php if ($mensagem !== "") : ?>
<div class="alert alert-<?= $tipoMensagem === "success" ? "success" : "error" ?>">
    <?= htmlspecialchars($mensagem) ?>
</div>
<?php endif; ?>

<form method="post" action="" class="form-box">
    <div class="form-group">
        <label for="id_cliente">Cliente / Número do Cartão <span class="req">*</span></label>
        <select id="id_cliente" name="id_cliente" class="form-control" required>
            <option value="">-- Selecione um cliente --</option>
            <?php while ($cli = mysqli_fetch_assoc($resClientes)) : ?>
            <option value="<?= (int) $cli["id_cliente"] ?>"
                <?= ((int) ($_POST["id_cliente"] ?? 0) === (int) $cli["id_cliente"]) ? "selected" : "" ?>>
                Cartão #<?= (int) $cli["id_cliente"] ?> — <?= htmlspecialchars($cli["nome"]) ?>
            </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="pontos">Pontos acumulados <span class="req">*</span></label>
        <input type="number" id="pontos" name="pontos" class="form-control" min="0" required
            value="<?= htmlspecialchars($_POST["pontos"] ?? "0") ?>">
    </div>

    <div class="form-group">
        <label for="data_adesao">Data de adesão <span class="req">*</span></label>
        <input type="date" id="data_adesao" name="data_adesao" class="form-control" required
            value="<?= htmlspecialchars($_POST["data_adesao"] ?? date("Y-m-d")) ?>">
    </div>

    <div class="form-group">
        <label for="estado">Estado do cartão <span class="req">*</span></label>
        <select id="estado" name="estado" class="form-control">
            <option value="1" <?= (($_POST["estado"] ?? "1") === "1") ? "selected" : "" ?>>Ativo</option>
            <option value="0" <?= (($_POST["estado"] ?? "1") === "0") ? "selected" : "" ?>>Inativo</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Guardar Cartão</button>
</form>

<div class="back-row">
    <a href="../index.php" class="btn btn-secondary">Voltar à Página Inicial</a>
    <a href="../consultas/03_cartoes.php" class="btn btn-primary">Ver Cartões</a>
</div>

<?php
require_once "../rodape.php";
mysqli_close($ligacao);
?>