<?php
$pasta = "../";
include "../ligacao.php";
include "../header.php";

$sql = "SELECT cartao_pontos.id_cliente, cliente.nome, cartao_pontos.pontos, cartao_pontos.data_adesao, cartao_pontos.estado
        FROM cartao_pontos
        INNER JOIN cliente ON cartao_pontos.id_cliente = cliente.id_cliente
        ORDER BY cartao_pontos.id_cliente ASC";
$resultado = mysqli_query($ligacao, $sql);
?>

<h2 class="titulo">03. Cartoes de Pontos</h2>

<div class="lista-cartoes">
    <?php
    if (mysqli_num_rows($resultado) > 0) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            if ($linha['estado'] == 1) {
                $estado_texto = "Activo";
            } else {
                $estado_texto = "Inactivo";
            }
            echo "<div class='cartao amarelo'>";
            echo "<h4>Cartao N. " . $linha['id_cliente'] . "</h4>";
            echo "<p><strong>Cliente:</strong> " . $linha['nome'] . "</p>";
            echo "<p><strong>Estado:</strong> " . $estado_texto . "</p>";
            echo "<p><strong>Data de Adesao:</strong> " . $linha['data_adesao'] . "</p>";
            echo "<p class='destaque'>" . $linha['pontos'] . " pontos</p>";
            echo "</div>";
        }
    } else {
        echo "<div class='aviso'>Nao existem cartoes registados.</div>";
    }
    ?>
</div>

<?php include "../footer.php"; ?>