<?php
// conta quantos produtos tem no carrinho para mostrar no menu
$qtd_carrinho = 0;
foreach ($_SESSION['carrinho'] as $quantidade) {
    $qtd_carrinho = $qtd_carrinho + $quantidade;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topo">
    <div class="container topo-conteudo">
        <a href="index.php" class="logo">⚡ TechStore</a>
        <nav>
            <a href="index.php">Loja</a>
            <a href="cadastro_cliente.php">Cadastrar cliente</a>
            <a href="cadastro_produto.php">Cadastrar produto</a>
            <a href="compras.php">Compras</a>
            <a href="carrinho.php" class="btn-carrinho">🛒 Carrinho (<?php echo $qtd_carrinho; ?>)</a>
        </nav>
    </div>
</header>
<main class="container">
