<?php
$pasta = "../";
include "../ligacao.php";
include "../header.php";

$sql = "SELECT menu.nome, menu.categoria, SUM(compra.quantidade) AS total_vendido
        FROM menu
        INNER JOIN compra ON menu.id_menu = compra.id_menu
        GROUP BY menu.id_menu, menu.nome, menu.categoria
        ORDER BY total_vendido DESC";
$resultado = mysqli_query($ligacao, $sql);
?>

<h2 class="titulo">09. Produtos Mais Vendidos</h2>

<div class="lista-cartoes">
    <?php
    if (mysqli_num_rows($resultado) > 0) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            echo "<div class='cartao'>";
            echo "<h4>" . $linha['nome'] . "</h4>";
            echo "<p><strong>Categoria:</strong> " . $linha['categoria'] . "</p>";
            echo "<p class='destaque'>Vendidos: " . $linha['total_vendido'] . " unidades</p>";
            echo "</div>";
        }
    } else {
        echo "<div class='aviso'>Ainda nao ha vendas registadas.</div>";
    }
    ?>
</div>

<?php include "../footer.php"; ?>