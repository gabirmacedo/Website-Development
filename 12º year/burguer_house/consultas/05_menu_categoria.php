<?php
$pasta = "../";
include "../ligacao.php";
include "../header.php";

$categoria = "hamburguer";
if (isset($_POST["ver"])) {
    $categoria = $_POST["categoria"];
}

$sql = "SELECT nome, descricao, preco FROM menu WHERE categoria = '$categoria' ORDER BY nome ASC";
$resultado = mysqli_query($ligacao, $sql);
?>

<h2 class="titulo">05. Consultar Menu por Categoria</h2>

<form method="POST" action="">
    <label>Escolha a categoria:</label>
    <select name="categoria">
        <option value="hamburguer" <?php if ($categoria == "hamburguer") echo "selected"; ?>>Hamburguer</option>
        <option value="acompanhamento" <?php if ($categoria == "acompanhamento") echo "selected"; ?>>Acompanhamento</option>
        <option value="bebida" <?php if ($categoria == "bebida") echo "selected"; ?>>Bebida</option>
        <option value="sobremesa" <?php if ($categoria == "sobremesa") echo "selected"; ?>>Sobremesa</option>
    </select>
    <button type="submit" name="ver">Ver Produtos</button>
</form>

<div class="lista-cartoes">
    <?php
    if (mysqli_num_rows($resultado) > 0) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            echo "<div class='cartao'>";
            echo "<h4>" . $linha['nome'] . "</h4>";
            echo "<p>" . $linha['descricao'] . "</p>";
            echo "<p class='destaque'>" . $linha['preco'] . " EUR</p>";
            echo "</div>";
        }
    } else {
        echo "<div class='aviso'>Sem produtos nesta categoria.</div>";
    }
    ?>
</div>

<?php include "../footer.php"; ?>