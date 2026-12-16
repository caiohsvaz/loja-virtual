<?php
// essa pagina nao mostra HTML: ela devolve o frete em JSON para o JavaScript
require 'config.php';
require 'includes/funcoes.php';

header('Content-Type: application/json');

$uf = $_GET['uf'];
$carrinho = itens_do_carrinho($pdo);
$frete = calcular_frete($uf, $carrinho['peso']);

if ($frete == null) {
    echo json_encode(['erro' => 'Estado inválido']);
    exit;
}

$frete['total'] = $carrinho['subtotal'] + $frete['valor'];

echo json_encode($frete);
