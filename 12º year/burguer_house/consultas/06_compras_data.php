<?php
$pasta = "../";
include "../ligacao.php";
include "../header.php";

$data = "2026-02-10";
if (isset($_POST["consultar"])) {
    $data = $_POST["data"];
}

$sql = "SELECT cliente.nome AS nome_cliente, menu.nome AS nome_produto, compra.quantidade, compra.data_compra
        FROM compra
        INNER JOIN cliente ON compra.id_cliente = cliente.id_cliente
        INNER JOIN menu ON compra.id_menu = menu.id_menu
        WHERE DATE(compra.data_compra) = '$data'
        ORDER BY compra.data_compra ASC";
$resultado = mysqli_query($ligacao, $sql);
?>

<h2 class="titulo">06. Compras por Data</h2>

<form method="POST" action="">
    <label>Selecione a data:</label>
    <input type="date" name="data" value="<?php echo $data; ?>" required>
    <button type="submit" name="consultar">Consultar</button>
</form>

<div class="lista-cartoes">
    <?php
    if (mysqli_num_rows($resultado) > 0) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            echo "<div class='cartao'>";
            echo "<h4>" . $linha['nome_produto'] . "</h4>";
            echo "<p><strong>Cliente:</strong> " . $linha['nome_cliente'] . "</p>";
            echo "<p><strong>Quantidade:</strong> " . $linha['quantidade'] . "</p>";
            echo "<p><strong>Data/Hora:</strong> " . $linha['data_compra'] . "</p>";
            echo "</div>";
        }
    } else {
        echo "<div class='aviso'>Nao houve compras nesta data.</div>";
    }
    ?>
</div>

<?php include "../footer.php"; ?>