<?php
$pasta = "../";
include "../ligacao.php";
include "../header.php";

$mensagem = "";

if (isset($_POST["guardar"])) {
    $id_cliente = $_POST["id_cliente"];
    $pontos = $_POST["pontos"];
    $data_adesao = $_POST["data_adesao"];
    $estado = $_POST["estado"];

    if ($id_cliente != "" && $pontos != "" && $data_adesao != "") {
        $sql = "INSERT INTO cartao_pontos (id_cliente, estado, pontos, data_adesao) 
                VALUES ('$id_cliente', '$estado', '$pontos', '$data_adesao')";
        if (mysqli_query($ligacao, $sql)) {
            $mensagem = "<div class='sucesso'>Cartao de pontos criado com sucesso!</div>";
        } else {
            $mensagem = "<div class='erro'>Erro ao criar cartao: " . mysqli_error($ligacao) . "</div>";
        }
    } else {
        $mensagem = "<div class='erro'>Preencha todos os campos obrigatorios!</div>";
    }
}

$sql_clientes = "SELECT c.id_cliente, c.nome 
                 FROM cliente c 
                 LEFT JOIN cartao_pontos cp ON c.id_cliente = cp.id_cliente 
                 WHERE cp.id_cliente IS NULL 
                 ORDER BY c.nome ASC";
$res_clientes = mysqli_query($ligacao, $sql_clientes);
?>

<h2 class="titulo">Inserir Cartao de Pontos</h2>
<?php echo $mensagem; ?>

<form method="POST" action="">
    <label>Cliente (Numero do Cartao): *</label>
    <select name="id_cliente" required>
        <option value="">-- Escolha um cliente --</option>
        <?php while ($linha = mysqli_fetch_assoc($res_clientes)) { ?>
            <option value="<?php echo $linha['id_cliente']; ?>">
                Cartao N. <?php echo $linha['id_cliente']; ?> - <?php echo $linha['nome']; ?>
            </option>
        <?php } ?>
    </select>

    <label>Pontos: *</label>
    <input type="number" name="pontos" min="0" value="0" required>

    <label>Data de Adesao: *</label>
    <input type="date" name="data_adesao" required>

    <label>Estado: *</label>
    <select name="estado">
        <option value="1">Activo</option>
        <option value="0">Inactivo</option>
    </select>

    <button type="submit" name="guardar">Criar Cartao</button>
</form>

<?php include "../footer.php"; ?>