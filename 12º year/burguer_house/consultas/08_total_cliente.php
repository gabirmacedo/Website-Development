<?php
$pasta = "../";
include "../ligacao.php";
include "../header.php";

$sql = "SELECT cliente.nome, SUM(compra.quantidade * menu.preco) AS total_gasto
        FROM cliente
        INNER JOIN compra ON cliente.id_cliente = compra.id_cliente
        INNER JOIN menu ON compra.id_menu = menu.id_menu
        GROUP BY cliente.id_cliente, cliente.nome
        ORDER BY total_gasto DESC";
$resultado = mysqli_query($ligacao, $sql);
?>

<h2 class="titulo">08. Total Gasto por Cliente</h2>

<div class="lista-cartoes">
    <?php
    if (mysqli_num_rows($resultado) > 0) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            echo "<div class='cartao amarelo'>";
            echo "<h4>" . $linha['nome'] . "</h4>";
            echo "<p class='destaque'>Total gasto: " . $linha['total_gasto'] . " EUR</p>";
            echo "</div>";
        }
    } else {
        echo "<div class='aviso'>Nao existem compras registadas.</div>";
    }
    ?>
</div>

<?php include "../footer.php"; ?>