<?php
session_start();
// Importa a conexão. Usa "../" porque este ficheiro está dentro da pasta 'admin'
require "../connect.php";

// ---------------------------------------------------------
// 1. SEGURANÇA (FIREWALL DE LÓGICA)
// ---------------------------------------------------------
// Verifica se o utilizador tem a permissão 'admin'. 
// Se não tiver, "mata" o script imediatamente para proteger a base de dados.
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Acesso negado.");
}

// ---------------------------------------------------------
// 2. REMOVER PRODUTO
// ---------------------------------------------------------
// Executado quando se clica no ícone de "Lixo" no menu.
if (isset($_GET['delete_variant'])) {
    $id = $_GET['delete_variant'];
    
    // Apaga apenas a variante específica (ex: apaga o preço do copo pequeno, mas mantém o médio)
    $pdo->prepare("DELETE FROM product_variants WHERE id = ?")->execute([$id]);
    
    // Redireciona de volta para a lista
    header("Location: ../menumercado.php");
    exit;
}

// ---------------------------------------------------------
// 3. ADICIONAR PRODUTO
// ---------------------------------------------------------
// Executado quando o administrador preenche o formulário de "Novo Produto".
if (isset($_POST['add_product'])) {
    // Recolha de dados do formulário HTML
    $cat_id = $_POST['category_id']; // ID da categoria (ex: Cervejas, Vinhos)
    $name = $_POST['name'];          // Nome (ex: Super Bock)
    $size_id = $_POST['size_id'];    // ID do tamanho (ex: Caneca, Garrafa)
    $price = $_POST['price'];        // Preço

    try {
        // Passo A: Verificar duplicados na tabela 'products' (Produto Pai)
        // Procura se já existe um produto com este Nome nesta Categoria.
        $stmt = $pdo->prepare("SELECT id FROM products WHERE name = ? AND category_id = ?");
        $stmt->execute([$name, $cat_id]);
        $prod = $stmt->fetch();

        if ($prod) {
            // Se já existe (ex: já temos Super Bock, só vamos adicionar um novo tamanho), usamos o ID existente.
            $product_id = $prod['id'];
        } else {
            // Se não existe, cria-se o novo produto base na tabela 'products'.
            $stmt = $pdo->prepare("INSERT INTO products (category_id, name) VALUES (?, ?)");
            $stmt->execute([$cat_id, $name]);
            // Recupera o ID que acabou de ser gerado
            $product_id = $pdo->lastInsertId();
        }

        // Passo B: Inserir a Variante (Tabela Filha)
        // Associa o Preço e o Tamanho ao ID do produto base.
        $stmt = $pdo->prepare("INSERT INTO product_variants (product_id, size_id, price) VALUES (?, ?, ?)");
        $stmt->execute([$product_id, $size_id, $price]);

        // Retorna ao menu com uma flag de sucesso para mostrar um alerta visual
        header("Location: ../menumercado.php?success=1");
        
    } catch (Exception $e) {
        // Se houver erro no SQL, mostra a mensagem (útil para debug)
        die("Erro ao adicionar: " . $e->getMessage());
    }
}
?>