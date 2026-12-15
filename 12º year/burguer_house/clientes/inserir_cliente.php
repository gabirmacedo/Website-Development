<?php
$pasta = "../";
include "../ligacao.php";
include "../header.php";

$mensagem = "";

if (isset($_POST["guardar"])) {
    $nome = $_POST["nome"];
    $morada = $_POST["morada"];
    $contacto = $_POST["contacto"];
    $email = $_POST["email"];

    if ($nome != "" && $morada != "" && $contacto != "" && $email != "") {
        $sql = "INSERT INTO cliente (nome, morada, contacto, email) VALUES ('$nome', '$morada', '$contacto', '$email')";
        if (mysqli_query($ligacao, $sql)) {
            $mensagem = "<div class='sucesso'>Cliente registado com sucesso!</div>";
        } else {
            $mensagem = "<div class='erro'>Erro ao registar cliente: " . mysqli_error($ligacao) . "</div>";
        }
    } else {
        $mensagem = "<div class='erro'>Preencha todos os campos obrigatorios!</div>";
    }
}
?>

<h2 class="titulo">Inserir Cliente</h2>
<?php echo $mensagem; ?>

<form method="POST" action="">
    <label>Nome Completo: *</label>
    <input type="text" name="nome" required>

    <label>Morada: *</label>
    <input type="text" name="morada" required>

    <label>Contacto: *</label>
    <input type="text" name="contacto" required>

    <label>Email: *</label>
    <input type="email" name="email" required>

    <button type="submit" name="guardar">Guardar Cliente</button>
</form>

<?php include "../footer.php"; ?>