<?php
$pasta = "../";
include "../ligacao.php";
include "../header.php";

$id_cliente = 1;
if (isset($_POST["consultar"])) {
    $id_cliente = $_POST["id_cliente"];
}

$res_clientes = mysqli_query($ligacao, "SELECT id_cliente, nome FROM cliente ORDER BY nome ASC");

$sql = "SELECT menu.nome AS produto, compra.quantidade, compra.data_compra, (compra.quantidade * menu.preco) AS valor
        FROM compra
        INNER JOIN menu ON compra.id_menu = menu.id_menu
        WHERE compra.id_cliente = $id_cliente
        ORDER BY compra.data_compra DESC";
$resultado = mysqli_query($ligacao, $sql);
?>

<h2 class="titulo">07. Compras de um Cliente</h2>

<form method="POST" action="">
    <label>Escolha o cliente:</label>
    <select name="id_cliente">
        <?php while ($c = mysqli_fetch_assoc($res_clientes)) { ?>
            <option value="<?php echo $c['id_cliente']; ?>" <?php if ($c['id_cliente'] == $id_cliente) echo "selected"; ?>>
                <?php echo $c['nome']; ?>
            </option>
        <?php } ?>
    </select>
    <button type="submit" name="consultar">Ver Compras</button>
</form>

<div class="lista-cartoes">
    <?php
    if (mysqli_num_rows($resultado) > 0) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            echo "<div class='cartao'>";
            echo "<h4>" . $linha['produto'] . "</h4>";
            echo "<p><strong>Quantidade:</strong> " . $linha['quantidade'] . "</p>";
            echo "<p><strong>Data:</strong> " . $linha['data_compra'] . "</p>";
            echo "<p class='destaque'>Valor: " . $linha['valor'] . " EUR</p>";
            echo "</div>";
        }
    } else {
        echo "<div class='aviso'>Este cliente ainda nao tem compras.</div>";
    }
    ?>
</div>

<?php include "../footer.php"; ?>