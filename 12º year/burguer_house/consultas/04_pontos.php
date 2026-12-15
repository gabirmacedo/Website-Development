<?php
$pasta = "../";
include "../ligacao.php";
include "../header.php";

$minimo = 0;
if (isset($_POST["filtrar"])) {
    $minimo = $_POST["minimo"];
}

$sql = "SELECT cliente.nome, cartao_pontos.id_cliente, cartao_pontos.pontos, cartao_pontos.data_adesao
        FROM cartao_pontos
        INNER JOIN cliente ON cartao_pontos.id_cliente = cliente.id_cliente
        WHERE cartao_pontos.pontos >= $minimo
        ORDER BY cartao_pontos.pontos DESC";
$resultado = mysqli_query($ligacao, $sql);
?>

<h2 class="titulo">04. Clientes com Mais Pontos</h2>

<form method="POST" action="">
    <label>Numero minimo de pontos:</label>
    <input type="number" name="minimo" value="<?php echo $minimo; ?>" min="0" required>
    <button type="submit" name="filtrar">Filtrar</button>
</form>

<div class="lista-cartoes">
    <?php
    if (mysqli_num_rows($resultado) > 0) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            echo "<div class='cartao amarelo'>";
            echo "<h4>" . $linha['nome'] . "</h4>";
            echo "<p><strong>Cartao N.:</strong> " . $linha['id_cliente'] . "</p>";
            echo "<p><strong>Adesao:</strong> " . $linha['data_adesao'] . "</p>";
            echo "<p class='destaque'>" . $linha['pontos'] . " pontos</p>";
            echo "</div>";
        }
    } else {
        echo "<div class='aviso'>Nenhum cliente encontrado com essa pontuacao.</div>";
    }
    ?>
</div>

<?php include "../footer.php"; ?>