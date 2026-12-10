<?php
require_once "../ligacao.php";
require_once "../cabecalho.php";

$mensagem = "";
$tipoMensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $idCliente = (int) ($_POST["id_cliente"] ?? 0);
    $idMenu = (int) ($_POST["id_menu"] ?? 0);
    $quantidade = (int) ($_POST["quantidade"] ?? 0);
    $dataCompraInput = trim($_POST["data_compra"] ?? "");

    if ($idCliente <= 0 || $idMenu <= 0 || $quantidade <= 0 || $dataCompraInput === "") {
        $mensagem = "Selecione o cliente, o produto, uma quantidade válida (mínimo 1) e a data/hora.";
        $tipoMensagem = "error";
    } else {
        $dataFormatada = str_replace("T", " ", $dataCompraInput);
        if (strlen($dataFormatada) === 16) {
            $dataFormatada .= ":00";
        }
        $dataEsc = mysqli_real_escape_string($ligacao, $dataFormatada);

        $sql = "INSERT INTO compra (data_compra, quantidade, id_cliente, id_menu)
                VALUES ('$dataEsc', $quantidade, $idCliente, $idMenu)";

        if (mysqli_query($ligacao, $sql)) {
            $mensagem = "Compra registada com sucesso! (ID #" . mysqli_insert_id($ligacao) . ")";
            $tipoMensagem = "success";
        } else {
            $mensagem = "Erro ao registar compra: " . mysqli_error($ligacao);
            $tipoMensagem = "error";
        }
    }
}

$resClientes = mysqli_query($ligacao, "SELECT id_cliente, nome FROM cliente ORDER BY nome ASC");
$resMenu = mysqli_query($ligacao, "SELECT id_menu, nome, preco FROM menu ORDER BY categoria ASC, nome ASC");
$dataHoraPadrao = date("Y-m-d\TH:i");
?>

<div class="page-header">
    <div>
        <h1>Inserir Compra</h1>
        <p>Registe um produto adquirido por um cliente numa determinada data e hora.</p>
    </div>
</div>

<?php if ($mensagem !== "") : ?>
<div class="alert alert-<?= $tipoMensagem === "success" ? "success" : "error" ?>">
    <?= htmlspecialchars($mensagem) ?>
</div>
<?php endif; ?>

<form method="post" action="" class="form-box">
    <div class="form-group">
        <label for="id_cliente">Cliente <span class="req">*</span></label>
        <select id="id_cliente" name="id_cliente" class="form-control" required>
            <option value="">-- Selecione o cliente --</option>
            <?php while ($c = mysqli_fetch_assoc($resClientes)) : ?>
            <option value="<?= (int) $c["id_cliente"] ?>"
                <?= ((int) ($_POST["id_cliente"] ?? 0) === (int) $c["id_cliente"]) ? "selected" : "" ?>>
                <?= htmlspecialchars($c["nome"]) ?> (#<?= (int) $c["id_cliente"] ?>)
            </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="id_menu">Produto <span class="req">*</span></label>
        <select id="id_menu" name="id_menu" class="form-control" required>
            <option value="">-- Selecione o produto --</option>
            <?php while ($m = mysqli_fetch_assoc($resMenu)) : ?>
            <option value="<?= (int) $m["id_menu"] ?>"
                <?= ((int) ($_POST["id_menu"] ?? 0) === (int) $m["id_menu"]) ? "selected" : "" ?>>
                <?= htmlspecialchars($m["nome"]) ?> (<?= number_format((float) $m["preco"], 2, ",", ".") ?> €)
            </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="quantidade">Quantidade <span class="req">*</span></label>
        <input type="number" id="quantidade" name="quantidade" class="form-control" min="1" required
            value="<?= htmlspecialchars($_POST["quantidade"] ?? "1") ?>">
    </div>

    <div class="form-group">
        <label for="data_compra">Data e hora da compra <span class="req">*</span></label>
        <input type="datetime-local" id="data_compra" name="data_compra" class="form-control" required
            value="<?= htmlspecialchars($_POST["data_compra"] ?? $dataHoraPadrao) ?>">
    </div>

    <button type="submit" class="btn btn-primary">Registar Compra</button>
</form>

<div class="back-row">
    <a href="../index.php" class="btn btn-secondary">Voltar à Página Inicial</a>
    <a href="../consultas/07_compras_cliente.php" class="btn btn-primary">Ver Compras por Cliente</a>
</div>

<?php
require_once "../rodape.php";
mysqli_close($ligacao);
?>