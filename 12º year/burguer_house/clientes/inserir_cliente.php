<?php
require_once "../ligacao.php";
require_once "../cabecalho.php";

$mensagem = "";
$tipoMensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $morada = trim($_POST["morada"] ?? "");
    $contacto = trim($_POST["contacto"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nome === "" || $morada === "" || $contacto === "" || $email === "") {
        $mensagem = "Por favor, preencha todos os campos obrigatórios.";
        $tipoMensagem = "error";
    } else {
        $nomeEsc = mysqli_real_escape_string($ligacao, $nome);
        $moradaEsc = mysqli_real_escape_string($ligacao, $morada);
        $contactoEsc = mysqli_real_escape_string($ligacao, $contacto);
        $emailEsc = mysqli_real_escape_string($ligacao, $email);

        $sql = "INSERT INTO cliente (nome, morada, contacto, email)
                VALUES ('$nomeEsc', '$moradaEsc', '$contactoEsc', '$emailEsc')";

        if (mysqli_query($ligacao, $sql)) {
            $novoId = mysqli_insert_id($ligacao);
            $mensagem = "Cliente registado com sucesso! (ID #" . $novoId . ")";
            $tipoMensagem = "success";
        } else {
            $mensagem = "Erro ao registar cliente: " . mysqli_error($ligacao);
            $tipoMensagem = "error";
        }
    }
}
?>

<div class="page-header">
    <div>
        <h1>Inserir Cliente</h1>
        <p>Adicione um novo cliente à base de dados da Burger House.</p>
    </div>
</div>

<?php if ($mensagem !== "") : ?>
<div class="alert alert-<?= $tipoMensagem === "success" ? "success" : "error" ?>">
    <?= htmlspecialchars($mensagem) ?>
</div>
<?php endif; ?>

<form method="post" action="" class="form-box">
    <div class="form-group">
        <label for="nome">Nome completo <span class="req">*</span></label>
        <input type="text" id="nome" name="nome" class="form-control" required maxlength="100"
            value="<?= htmlspecialchars($_POST["nome"] ?? "") ?>">
    </div>

    <div class="form-group">
        <label for="morada">Morada <span class="req">*</span></label>
        <input type="text" id="morada" name="morada" class="form-control" required maxlength="200"
            value="<?= htmlspecialchars($_POST["morada"] ?? "") ?>">
    </div>

    <div class="form-group">
        <label for="contacto">Contacto telefónico <span class="req">*</span></label>
        <input type="text" id="contacto" name="contacto" class="form-control" required maxlength="20"
            value="<?= htmlspecialchars($_POST["contacto"] ?? "") ?>">
    </div>

    <div class="form-group">
        <label for="email">E-mail <span class="req">*</span></label>
        <input type="email" id="email" name="email" class="form-control" required maxlength="100"
            value="<?= htmlspecialchars($_POST["email"] ?? "") ?>">
    </div>

    <button type="submit" class="btn btn-primary">Guardar Cliente</button>
</form>

<div class="back-row">
    <a href="../index.php" class="btn btn-secondary">Voltar à Página Inicial</a>
    <a href="../consultas/01_clientes.php" class="btn btn-primary">Ver Clientes</a>
</div>

<?php
require_once "../rodape.php";
mysqli_close($ligacao);
?>