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

$id_cliente  = "";
$id_menu     = "";
$quantidade  = "1";
$data_compra = date("Y-m-d\TH:i");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_cliente  = trim($_POST["id_cliente"] ?? "");
    $id_menu     = trim($_POST["id_menu"] ?? "");
    $quantidade  = trim($_POST["quantidade"] ?? "");
    $data_raw    = trim($_POST["data_compra"] ?? "");

    if ($id_cliente === "" || $id_menu === "" || $quantidade === "" || $data_raw === "") {
        $mensagem = "Preenche todos os campos obrigatórios.";
        $tipo_alerta = "alert-error";
    } elseif (!ctype_digit($id_cliente) || !ctype_digit($id_menu)) {
        $mensagem = "Seleciona um cliente e um produto válidos.";
        $tipo_alerta = "alert-error";
    } elseif (!ctype_digit($quantidade) || (int) $quantidade <= 0) {
        $mensagem = "A quantidade deve ser um número inteiro maior que zero.";
        $tipo_alerta = "alert-error";
    } else {
        $cli_int  = (int) $id_cliente;
        $menu_int = (int) $id_menu;
        $qtd_int  = (int) $quantidade;
        $data_mysql = str_replace("T", " ", $data_raw) . (strlen($data_raw) === 16 ? ":00" : "");

        $stmt = mysqli_prepare($conn, "INSERT INTO compra (data_compra, quantidade, id_cliente, id_menu) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "siii", $data_mysql, $qtd_int, $cli_int, $menu_int);

        if (mysqli_stmt_execute($stmt)) {
            $mensagem = "Compra registada com sucesso na base de dados!";
            $tipo_alerta = "alert-success";
            $id_cliente  = "";
            $id_menu     = "";
            $quantidade  = "1";
            $data_compra = date("Y-m-d\TH:i");
        } else {
            $mensagem = "Erro ao registar a compra: " . mysqli_error($conn);
            $tipo_alerta = "alert-error";
            $data_compra = $data_raw;
        }

        mysqli_stmt_close($stmt);
    }
}

$res_clientes = mysqli_query($conn, "SELECT id_cliente, nome FROM cliente ORDER BY nome ASC");

$res_produtos_select = mysqli_query($conn, "SELECT id_menu, nome, categoria, descricao, preco FROM menu ORDER BY categoria ASC, nome ASC");
$res_produtos_cards  = mysqli_query($conn, "SELECT id_menu, nome, categoria, descricao, preco FROM menu ORDER BY categoria ASC, nome ASC");
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprar — Burger House</title>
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
                    <a href="clientes/inserir_cliente.php">Clientes</a>
                    <a href="menu/inserir_menu.php">Menu</a>
                    <a href="inserir_compra.php" class="active">Comprar</a>
                </ul>
            </nav>
        </div>
    </header>

    <section class="hero-section">
        <div class="hero-wave-bg" aria-hidden="true"></div>
        <div class="container hero-inner">
            <div class="hero-content">
                <h1>Faz a Tua <span class="text-red">Compra</span><br>na Burger House!</h1>
                <p>Vê os produtos disponíveis no menu com todas as informações e regista o pedido diretamente na base de
                    dados.</p>

                <div style="display: flex; flex-wrap: wrap; gap: 0.55rem; margin-top: 1.25rem;">
                    <a href="index.php" class="btn-pill btn-yellow">Voltar ao Início</a>
                    <a href="cliente.php" class="btn-pill btn-yellow">Se registre como Cliente</a>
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
                <h2 style="margin-bottom: 1rem;">Formulário de Compra</h2>

                <?php if ($mensagem !== ""): ?>
                <div class="alert <?php echo $tipo_alerta; ?>">
                    <?php echo htmlspecialchars($mensagem); ?>
                </div>
                <?php endif; ?>

                <form action="inserir_compra.php" method="POST">
                    <div class="form-group">
                        <label for="id_cliente">Cliente <span class="required-mark">*</span></label>
                        <select id="id_cliente" name="id_cliente" required>
                            <option value="">— Seleciona um cliente —</option>
                            <?php if ($res_clientes): ?>
                            <?php while ($cli = mysqli_fetch_assoc($res_clientes)): ?>
                            <option value="<?php echo (int) $cli['id_cliente']; ?>"
                                <?php echo ((string) $cli['id_cliente'] === (string) $id_cliente) ? "selected" : ""; ?>>
                                <?php echo htmlspecialchars($cli['nome']); ?>
                            </option>
                            <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="id_menu">Produto Disponível <span class="required-mark">*</span></label>
                        <select id="id_menu" name="id_menu" required>
                            <option value="">— Seleciona um produto —</option>
                            <?php if ($res_produtos_select): ?>
                            <?php while ($prod = mysqli_fetch_assoc($res_produtos_select)): ?>
                            <option value="<?php echo (int) $prod['id_menu']; ?>"
                                <?php echo ((string) $prod['id_menu'] === (string) $id_menu) ? "selected" : ""; ?>>
                                <?php echo htmlspecialchars($prod['nome']) . " — " . htmlspecialchars(ucfirst($prod['categoria'])) . " (" . number_format((float) $prod['preco'], 2, ',', '.') . " €)"; ?>
                            </option>
                            <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="quantidade">Quantidade <span class="required-mark">*</span></label>
                        <input type="number" id="quantidade" name="quantidade" min="1" max="100"
                            value="<?php echo htmlspecialchars($quantidade); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="data_compra">Data e Hora da Compra <span class="required-mark">*</span></label>
                        <input type="datetime-local" id="data_compra" name="data_compra"
                            value="<?php echo htmlspecialchars($data_compra); ?>" required>
                    </div>

                    <button type="submit" class="btn-pill btn-red">Confirmar Compra</button>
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