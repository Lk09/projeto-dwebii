<?php
session_start();
require "connect.php"; // Liga à base de dados

// Verifica se o utilizador tem a permissão de administrador
// Isto retorna TRUE ou FALSE e controla o que é mostrado na página
$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

// ---------------------------------------------------------
// 1. LÓGICA DE ADMINISTRAÇÃO (PREPARAÇÃO)
// ---------------------------------------------------------
// Se for admin, precisamos carregar as listas de Categorias e Tamanhos
// para preencher os <select> do formulário de "Adicionar Produto".
if ($isAdmin) {
    $cats = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
    $sizes = $pdo->query("SELECT * FROM sizes")->fetchAll(PDO::FETCH_ASSOC);
}

// ---------------------------------------------------------
// 2. CONSULTA PRINCIPAL (CARREGAR O MENU)
// ---------------------------------------------------------
// Esta Query usa JOINs para buscar dados espalhados por 4 tabelas.
// O objetivo é ter: Nome do Produto, Categoria, Tamanho e Preço na mesma linha.
$sql = "SELECT 
            p.name AS produto, 
            c.name AS categoria, 
            s.name AS tamanho, 
            v.price AS preco,
            v.id AS variant_id 
        FROM products p
        JOIN categories c ON p.category_id = c.id
        JOIN product_variants v ON p.id = v.product_id
        JOIN sizes s ON v.size_id = s.id
        ORDER BY c.id ASC, p.name ASC"; // Ordena por categoria e depois por nome

$stmt = $pdo->query($sql);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ---------------------------------------------------------
// 3. ORGANIZAÇÃO DE DADOS
// ---------------------------------------------------------
// O SQL devolve uma lista plana. Aqui transformamos num Array Agrupado.
// Estrutura final: $menu_organizado['Cervejas'] = [Lista de Cervejas...]
$menu_organizado = [];
foreach ($result as $item) {
    // Usa o nome da categoria como chave do array
    $menu_organizado[$item['categoria']][] = $item;
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Memórias no Mercado</title>
    <link rel="stylesheet" href="css/estilo.css"> <!-- Reutilizando o CSS principal -->
    <link rel="stylesheet" href="css/menu.css"> <!-- CSS específico para o menu -->
    <link rel="stylesheet" href="css/admin.css"> <!-- CSS específico para o admin -->
    <link rel="stylesheet" href="css/side_menu.css"> <!-- CSS do menu lateral -->
</head>

<body>
    <header>
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="user-bar">
                Logado como: <?= htmlspecialchars($_SESSION['name']) ?>
                <?php if ($isAdmin): ?> (ADMIN) <?php endif; ?>
                <a href="perfil.php">Meu Perfil</a>
                <a href="login/logout.php">Sair</a>
            </div>
        <?php endif; ?>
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
            <button id="mobile-menu-btn" class="menu-toggle" aria-label="Abrir menu">&#9776;</button>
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

    <main class="menu-container">
    <h1>O Nosso Menu</h1>

    <!-- 
        PAINEL DE ADMINISTRAÇÃO - só aparece para utilizadores com $isAdmin = true
    -->
    <?php if ($isAdmin): ?>
        <div class="admin-panel">
            <h3>Administração: Adicionar Produto</h3>
            
            <!-- Formulário simples mas funcional para adicionar variantes de produtos -->
            <form action="admin/admin_actions.php" method="POST">
                <!-- Escolha da categoria -->
                <select name="category_id" required>
                    <option value="">Selecione Categoria</option>
                    <?php foreach ($cats as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
                    <?php endforeach; ?>
                </select>

                <!-- Nome do produto (normalmente a marca/cerveja/prato/etc) -->
                <input type="text" name="name" placeholder="Nome do Produto (ex: Super Bock)" required>

                <!-- Tamanho / formato / dose (0,33L, 0,5L, Imperial, etc) -->
                <select name="size_id" required>
                    <option value="">Selecione Tamanho</option>
                    <?php foreach ($sizes as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
                    <?php endforeach; ?>
                </select>

                <input type="number" step="0.01" name="price" placeholder="Preço (ex: 2.50)" required>
                
                <button type="submit" name="add_product" class="btn-add">Adicionar ao Menu</button>
            </form>
        </div>
    <?php endif; ?>


    <!-- 
        Navegação rápida por categorias (anchors)
        Muito útil em menus longos
    -->
    <div class="categoria-botoes">
        <?php foreach ($menu_organizado as $categoria_nome => $produtos): ?>
            <?php 
                // Cria id amigável para URL/anchor (slug)
                $id_link = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $categoria_nome))); 
            ?>
            <a href="#<?= $id_link ?>" class="botao-categoria">
                <?= htmlspecialchars($categoria_nome) ?>
            </a>
        <?php endforeach; ?>
    </div>


    <!-- 
        Área principal com todos os itens do menu organizados por categoria
        Estrutura clássica de cardápio digital
    -->
    <div class="menu-grid">
        <?php foreach ($menu_organizado as $categoria_nome => $produtos): ?>
            <?php 
                $id_link = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $categoria_nome))); 
            ?>

            <div id="<?= $id_link ?>" class="menu-section">
                <h2 class="categoria-titulo"><?= htmlspecialchars($categoria_nome) ?></h2>
                
                <ul class="lista-produtos">
                    <?php foreach ($produtos as $item): ?>
                        <li class="produto-item">
                            <div class="produto-header">
                                <!-- Nome principal do produto -->
                                <span class="produto-nome"><?= htmlspecialchars($item['produto']) ?></span>
                                
                                <div class="produto-detalhe">
                                    <!-- Tamanho + preço numa linha -->
                                    <span class="tamanho"><?= htmlspecialchars($item['tamanho']) ?></span>
                                    <span><?= number_format($item['preco'], 2, ',', '.') ?> €</span>

                                    <!-- Apenas admins veem botão de eliminar -->
                                    <?php if ($isAdmin): ?>
                                        <a href="admin/admin_actions.php?delete_variant=<?= $item['variant_id'] ?>" 
                                           class="btn-del" 
                                           onclick="return confirm('Tem a certeza que quer apagar?');">
                                            X
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</main>

    <footer>
        <p>&copy; 2025 Memórias no Mercado. Todos os direitos reservados.</p>
    </footer>
    <script src="js/menu.js"></script>
</body>

</html>