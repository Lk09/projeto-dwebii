<?php
// Inicia a sessão para aceder às variáveis guardadas no login (ID, Nome)
session_start();

// Importa a conexão à base de dados
require "connect.php";

// SEGURANÇA: Verifica se o utilizador está realmente logado.
// Se a variável 'user_id' não existir na sessão, bloqueia o acesso e redireciona.
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Recupera o ID do utilizador da sessão atual
$user_id = $_SESSION['user_id'];

// Prepara e executa a busca de cupões apenas para este utilizador específico
$stmt = $pdo->prepare("SELECT * FROM user_coupons WHERE user_id = ?");
$stmt->execute([$user_id]);
// Guarda todos os resultados encontrados na variável $coupons
$coupons = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Conta</title>
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="stylesheet" href="css/mercado.css">
    <link rel="stylesheet" href="css/perfil.css">
    <link rel="stylesheet" href="css/side_menu.css"> <!-- CSS do menu lateral -->
   
</head>

<body>
    <header>
        <nav class="navbar">
            <div class="nav">
                <img src="images/MemoriasNoMercado1.jpg" alt="Logo Memórias no Mercado" class="logo-mercado">
            </div>
            <div class="nav-right">
                <a href="index.html">Início</a>
                <a href="menumercado.php">Menu</a>
                <a href="galeria.html">Galeria</a>
                <a href="sobre.html">Sobre Nós</a>
                <a href="login/login.php">Login</a>
            </div>
            <!-- Botão de menu para smartphones -->
            <button id="mobile-menu-btn" aria-label="Abrir menu">&#9776;</button>
        </nav>
    </header>
    <!-- Menu lateral -->
    <aside class="side-menu">
        <button class="close-menu" aria-label="Fechar menu">&times;</button>
        <ul>
            <li><a href="index.html">Início</a></li>
            <li><a href="menumercado.php">Menu</a></li>
            <li><a href="galeria.html">Galeria</a></li>
            <li><a href="sobre.html">Sobre Nós</a></li>
            <li><a href="login/login.php">Login</a></li>
        </ul>
    </aside>
    

   <main>
        <section class="sobre-box">
            <h1>Olá, <?= htmlspecialchars($_SESSION['name']) ?>!</h1>
            <h2>Os teus Cupões</h2>
            
            <div class="coupons-grid">
                <?php if (count($coupons) > 0): ?>
                    <?php foreach ($coupons as $c): ?>
                        <div class="coupon-card">
                            <p><?= htmlspecialchars($c['description']) ?></p>
                            
                            <div class="coupon-code">
                                <?= htmlspecialchars($c['code']) ?>
                            </div>
                            
                            <small style="<?= $c['is_used'] ? 'background:#ccc; color:#555;' : 'background:#d4edda; color:#155724;' ?>">
                                <?= $c['is_used'] ? "JÁ UTILIZADO" : "VÁLIDO" ?>
                            </small>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="grid-column: 1/-1;">Ainda não tens cupões disponíveis.</p>
                <?php endif; ?>
            </div>
            <div class="profile-actions">
                <a href="menumercado.php" class="btn-cta">Ver Menu</a>
                <a href="login/logout.php" class="logout-btn">Sair</a>
            </div>
        </section>
    </main>
     <footer>
        <p>&copy; 2025 Memórias no Mercado. Todos os direitos reservados.</p>
    </footer>
    <script src="js/menu.js"></script>
</body>

</html>