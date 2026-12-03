<?php
$host = "localhost";
$user = "root";
$pass = "root";
$db   = "burger_house";
$porta = 8889;

$conn = mysqli_connect($host, $user, $pass, $db, $porta);
if (!$conn) {
    die("Falha na conexão: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

$mensagem = "";
$tipo_alerta = "";

$nome = "";
$morada = "";
$contacto = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome     = trim($_POST["nome"] ?? "");
    $morada   = trim($_POST["morada"] ?? "");
    $contacto = trim($_POST["contacto"] ?? "");
    $email    = trim($_POST["email"] ?? "");

    if ($nome === "" || $morada === "" || $contacto === "" || $email === "") {
        $mensagem = "Preenche todos os campos obrigatórios.";
        $tipo_alerta = "alert-error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = "Introduz um e-mail válido.";
        $tipo_alerta = "alert-error";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO cliente (nome, morada, contacto, email) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $nome, $morada, $contacto, $email);

        if (mysqli_stmt_execute($stmt)) {
            $mensagem = "Cliente adicionado à base de dados com sucesso!";
            $tipo_alerta = "alert-success";
            $nome = $morada = $contacto = $email = "";
        } else {
            $mensagem = "Erro ao adicionar cliente: " . mysqli_error($conn);
            $tipo_alerta = "alert-error";
        }

        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes — Burger House</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <header class="site-header">
        <div class="container header-inner">
            <a href="../index.php" class="logo">
                <span class="logo-icon">🍔</span>
                <span class="logo-text">Burger House</span>
            </a>

            <nav class="main-nav" aria-label="Navegação Principal">
                <ul class="nav-list">
                    <a href="index.php">Início</a>
                    <a href="cliente.php" class="active">Clientes</a>
                    <a href="menu.php">Menu</a>
                    <a href="compra.php">Comprar</a>
                </ul>
            </nav>
        </div>
    </header>

    <section class="hero-section">
        <div class="hero-wave-bg" aria-hidden="true"></div>
        <div class="container hero-inner">
            <div class="hero-content">
                <h1>Registo de <span class="text-red">Clientes</span><br>na Burger House!</h1>
                <p>Preenche os teus dados no formulário abaixo para te registares e aproveitares o menu e vantagens.</p>

                <div style="display: flex; flex-wrap: wrap; gap: 0.55rem; margin-top: 1.25rem;">
                    <a href="index.php" class="btn-pill btn-yellow">Voltar ao Início</a>
                    <a href="menu.php" class="btn-pill btn-yellow">Veja os nossos Produtos</a>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-showcase-card">
                    <img src="../imagens/hero_burger.png" alt="Hambúrguer artesanal Burger House"
                        onerror="this.style.display='none'">
                </div>
            </div>
        </div>
    </section>

    <main class="inner-page">
        <div class="container">
            <div class="form-box">
                <h2 style="margin-bottom: 1rem;">Formulário de Cliente</h2>

                <?php if ($mensagem !== ""): ?>
                <div class="alert <?php echo $tipo_alerta; ?>">
                    <?php echo htmlspecialchars($mensagem); ?>
                </div>
                <?php endif; ?>

                <form action="inserir_cliente.php" method="POST">
                    <div class="form-group">
                        <label for="nome">Nome <span class="required-mark">*</span></label>
                        <input type="text" id="nome" name="nome" maxlength="100"
                            value="<?php echo htmlspecialchars($nome); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="morada">Morada <span class="required-mark">*</span></label>
                        <input type="text" id="morada" name="morada" maxlength="200"
                            value="<?php echo htmlspecialchars($morada); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="contacto">Contacto <span class="required-mark">*</span></label>
                        <input type="text" id="contacto" name="contacto" maxlength="20"
                            value="<?php echo htmlspecialchars($contacto); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail <span class="required-mark">*</span></label>
                        <input type="email" id="email" name="email" maxlength="100"
                            value="<?php echo htmlspecialchars($email); ?>" required>
                    </div>

                    <button type="submit" class="btn-pill btn-red">Guardar Cliente</button>
                </form>
            </div>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p><strong>Burger House</strong> — Enche sua barriga e os nosso bolsos</p>
            <a href="index.php" class="footer-home-link">Página Inicial ↑</a>
        </div>
    </footer>

</body>

</html>
<?php
mysqli_close($conn);
?>