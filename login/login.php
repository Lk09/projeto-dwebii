<?php
// Inicia a sessão para poder guardar variáveis (como o ID do utilizador) que persistem entre páginas
session_start();

// Importa o ficheiro de ligação à base de dados que está na pasta anterior (Raiz)
require "../connect.php";

$msg = "";

// ---------------------------------------------------------
// LÓGICA DE REGISTO (CRIAR CONTA)
// ---------------------------------------------------------
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $role = 'user'; // Por defeito, todos são utilizadores normais

    // Backdoor de configuração: Define admin automaticamente se for este email específico
    if($email == 'admin@mercado.com') $role = 'admin';

    // Segurança: Encripta a palavra-passe antes de guardar (nunca guardar em texto limpo!)
    $hash = password_hash($pass, PASSWORD_DEFAULT);

    try {
        // 1. Inserir o utilizador na tabela 'users'
        $sql = "INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $email, $hash, $role]);
        
        // 2. Funcionalidade Extra: Criar cupão de boas-vindas automático
        // Recupera o ID do utilizador que acabou de ser criado
        $user_id = $pdo->lastInsertId();
        // Insere o cupão na tabela 'user_coupons'
        $pdo->query("INSERT INTO user_coupons (user_id, code, description) VALUES ($user_id, 'BEMVINDO10', '10% de desconto na primeira bebida')");
        
        $msg = "Registo efetuado com sucesso! Faça login.";
    } catch (PDOException $e) {
        // Captura erros, como tentar registar um email que já existe
        $msg = "Erro: Email já registado.";
    }
}

// ---------------------------------------------------------
// LÓGICA DE LOGIN (AUTENTICAÇÃO)
// ---------------------------------------------------------
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Procura o utilizador na base de dados pelo email
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifica se o utilizador existe E se a palavra-passe corresponde ao hash guardado
    if ($user && password_verify($pass, $user['password_hash'])) {
        // Sucesso: Guarda os dados na sessão
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role']; // Importante para definir permissões noutras páginas
        
        // Redirecionamento inteligente baseado no tipo de utilizador
        if($user['role'] == 'admin') {
            header("Location: ../menumercado.php"); // Admin vai para o menu (onde pode editar)
        } else {
            header("Location: ../perfil.php"); // Cliente normal vai para o seu perfil
        }
        exit; // Pára a execução do script após o redirecionamento
    } else {
        $msg = "Email ou senha incorretos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memórias no Mercado</title>
    <link rel="stylesheet" href="../css/estilo.css"> <!-- Reutilizando o CSS principal -->
    <link rel="stylesheet" href="../css/mercado.css">
    <link rel="stylesheet" href="../css/login.css">
    <link rel="stylesheet" href="../css/side_menu.css"> <!-- CSS do menu lateral -->
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav">
                <img src="../images/MemoriasNoMercado1.jpg" alt="Logo Memórias no Mercado" class="logo-mercado">
            </div>
            <div class="nav-right">
                <a href="../index.html">Início</a>
                <a href="../menumercado.php">Menu</a>
                <a href="../galeria.html">Galeria</a>
                <a href="sobre.html">Sobre Nós</a>
                <a href="login.php">Login</a>
            </div>
            <!-- Botão de menu para smartphones -->
            <button id="mobile-menu-btn" aria-label="Abrir menu">&#9776;</button>
        </nav>
    </header>
    <aside class="side-menu">
        <ul>
            <li><a href="../index.html">Início</a></li>
            <li><a href="../menumercado.php">Menu</a></li>
            <li><a href="../galeria.html">Galeria</a></li>
            <li><a href="sobre.html">Sobre Nós</a></li>
            <li><a href="login.php">Login</a></li>
        </ul>
        <button class="close-menu" aria-label="Fechar menu">&times;</button>
    </aside>
    <?php if($msg): ?><div class="msg"><?= $msg ?></div><?php endif; ?>
        
        <div class="auth-container">
            <div class="auth-box">
                <h2>Entrar</h2>
                <form method="POST">
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Senha" required>
                    <button type="submit" name="login">Entrar</button>
                </form>
            </div>
            
            <div class="auth-box">
                <h2>Registar</h2>
                <form method="POST">
                <input type="text" name="name" placeholder="Nome" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Senha" required>
                <button type="submit" name="register">Criar Conta</button>
            </form>
        </div>
    </div>

    <!-- Menu lateral -->
    

    

    <footer>
        <p>&copy; 2025 Memórias no Mercado. Todos os direitos reservados.</p>
    </footer>
    <script src="../js/menu.js"></script>
</body>
</html>