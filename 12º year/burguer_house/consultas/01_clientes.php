<?php
$pasta = "../";
include "../ligacao.php";
include "../header.php";

$sql = "SELECT nome, morada, contacto, email FROM cliente ORDER BY nome ASC";
$resultado = mysqli_query($ligacao, $sql);
?>

<h2 class="titulo">01. Listar Clientes</h2>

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
        echo "<div class='aviso'>Nao existem clientes registados.</div>";
    }
    ?>
</div>

<?php include "../footer.php"; ?>