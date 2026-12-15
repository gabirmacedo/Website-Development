<?php
$pasta = "../";
include "../ligacao.php";
include "../header.php";

$mensagem = "";

if (isset($_POST["guardar"])) {
    $id_cliente = $_POST["id_cliente"];
    $id_menu = $_POST["id_menu"];
    $quantidade = $_POST["quantidade"];
    $data_compra = $_POST["data_compra"];

    if ($id_cliente != "" && $id_menu != "" && $quantidade > 0 && $data_compra != "") {
        $sql = "INSERT INTO compra (data_compra, quantidade, id_cliente, id_menu) 
                VALUES ('$data_compra', '$quantidade', '$id_cliente', '$id_menu')";
        if (mysqli_query($ligacao, $sql)) {
            $mensagem = "<div class='sucesso'>Compra registada com sucesso!</div>";
        } else {
            $mensagem = "<div class='erro'>Erro ao registar compra: " . mysqli_error($ligacao) . "</div>";
        }
    } else {
        $mensagem = "<div class='erro'>Preencha todos os campos obrigatorios!</div>";
    }
}

$res_clientes = mysqli_query($ligacao, "SELECT id_cliente, nome FROM cliente ORDER BY nome ASC");
$res_menu = mysqli_query($ligacao, "SELECT id_menu, nome, preco FROM menu ORDER BY nome ASC");
?>

<h2 class="titulo">Registar Compra</h2>
<?php echo $mensagem; ?>

<form method="POST" action="">
    <label>Cliente: *</label>
    <select name="id_cliente" required>
        <option value="">-- Escolha o cliente --</option>
        <?php while ($c = mysqli_fetch_assoc($res_clientes)) { ?>
            <option value="<?php echo $c['id_cliente']; ?>"><?php echo $c['nome']; ?></option>
        <?php } ?>
    </select>

    <label>Produto: *</label>
    <select name="id_menu" required>
        <option value="">-- Escolha o produto --</option>
        <?php while ($m = mysqli_fetch_assoc($res_menu)) { ?>
            <option value="<?php echo $m['id_menu']; ?>">
                <?php echo $m['nome']; ?> (<?php echo $m['preco']; ?> EUR)
            </option>
        <?php } ?>
    </select>

    <label>Quantidade: *</label>
    <input type="number" name="quantidade" min="1" value="1" required>

    <label>Data e Hora: *</label>
    <input type="datetime-local" name="data_compra" required>

    <button type="submit" name="guardar">Registar Compra</button>
</form>

<?php include "../footer.php"; ?>