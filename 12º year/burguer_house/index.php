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

?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger House — Gestão de Hamburgueria</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="logo">
                <span class="logo-icon">🍔</span>
                <span class="logo-text">Burger House</span>
            </a>

            <nav class="main-nav" aria-label="Navegação Principal">
                <ul class="nav-list">
                    <a href="index.php" class="active">Início</a>
                    <a href="cliente.php">Clientes</a>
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
                <h1>Escolhe aqui na <span class="text-red">Burger House</span><br>com rapidez e sabor!</h1>
                <p>Navega facilmente entre os formulários de registo de clientes e produtos do menu para consultar
                    discontos e menu.</p>

                <div style="display: flex; flex-wrap: wrap; gap: 0.55rem; margin-top: 1.25rem;">
                    <a href="cliente.php" class="btn-pill btn-yellow">Se registre como Cliente</a>
                    <a href="menu.php" class="btn-pill btn-yellow">Veja os nossos Produtos</a>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-showcase-card">
                    <img src="imagens/hero_burger.png" alt="Hambúrguer artesanal Burger House"
                        onerror="this.style.display='none'">
                </div>
            </div>
        </div>
    </section>

    <main>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p><strong>Burger House</strong> — Enche sua barriga e os nosso bolsos</p>
            <a href="index.php" class="footer-home-link">Página Inicial ↑</a>
        </div>
    </footer>

</body>

</html>