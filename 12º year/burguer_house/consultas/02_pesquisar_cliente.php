<?php
$pasta = "../";
include "../ligacao.php";
include "../header.php";

$nome_pesquisa = "";
if (isset($_POST["pesquisar"])) {
    $nome_pesquisa = $_POST["nome"];
}

$sql = "SELECT nome, morada, contacto, email FROM cliente WHERE nome LIKE '%$nome_pesquisa%' ORDER BY nome ASC";
$resultado = mysqli_query($ligacao, $sql);
?>

<h2 class="titulo">02. Pesquisar Cliente</h2>

<form method="POST" action="">
    <label>Introduza o nome do cliente:</label>
    <input type="text" name="nome" value="<?php echo $nome_pesquisa; ?>">
    <button type="submit" name="pesquisar">Pesquisar</button>
</form>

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
        echo "<div class='aviso'>Nenhum cliente encontrado.</div>";
    }
    ?>
</div>

<?php include "../footer.php"; ?>