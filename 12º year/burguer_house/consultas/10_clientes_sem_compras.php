<?php
$pasta = "../";
include "../ligacao.php";
include "../header.php";

$sql = "SELECT cliente.nome, cliente.morada, cliente.contacto, cliente.email
        FROM cliente
        LEFT JOIN compra ON cliente.id_cliente = compra.id_cliente
        WHERE compra.id_compra IS NULL
        ORDER BY cliente.nome ASC";
$resultado = mysqli_query($ligacao, $sql);
?>

<h2 class="titulo">10. Clientes Sem Compras</h2>

<div class="lista-cartoes">
    <?php
    if (mysqli_num_rows($resultado) > 0) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            echo "<div class='cartao'>";
            echo "<h4>" . $linha['nome'] . "</h4>";
            echo "<p><strong>Morada:</strong> " . $linha['morada'] . "</p>";
            echo "<p><strong>Contacto:</strong> " . $linha['contacto'] . "</p>";
            echo "<p><strong>Email:</strong> " . $linha['email'] . "</p>";
            echo "</div>";
        }
    } else {
        echo "<div class='sucesso'>Todos os clientes ja fizeram compras!</div>";
    }
    ?>
</div>

<?php include "../footer.php"; ?>