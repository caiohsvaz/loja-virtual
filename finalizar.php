<?php
require 'config.php';
require 'includes/funcoes.php';

// se a pessoa abriu essa pagina direto, sem passar pelo carrinho
if (!isset($_POST['email'])) {
    header('Location: carrinho.php');
    exit;
}

// pega os dados que vieram do formulario
$email = $_POST['email'];
$numero = $_POST['numero'];
$cep = str_replace('-', '', $_POST['cep']);
$logradouro = $_POST['logradouro'];
$bairro = $_POST['bairro'];
$cidade = $_POST['cidade'];
$uf = $_POST['uf'];

// pega os produtos do carrinho
$carrinho = itens_do_carrinho($pdo);

if (count($carrinho['itens']) == 0) {
    echo "Seu carrinho está vazio! <a href='index.php'>Voltar para a loja</a>";
    exit;
}

// procura o cliente pelo email
$sql = $pdo->prepare("SELECT * FROM clientes WHERE email = ?");
$sql->execute([$email]);
$cliente = $sql->fetch();

if (!$cliente) {
    echo "Esse e-mail não está cadastrado! <a href='cadastro_cliente.php'>Cadastre-se aqui</a> ou <a href='carrinho.php'>volte ao carrinho</a>.";
    exit;
}

// calcula o frete de novo aqui no PHP e o total
$frete = calcular_frete($uf, $carrinho['peso']);

if ($frete == null) {
    echo "Calcule o frete antes de finalizar! <a href='carrinho.php'>Voltar ao carrinho</a>";
    exit;
}

$total = $carrinho['subtotal'] + $frete['valor'];
$endereco = "$logradouro, $numero - $bairro, $cidade/$uf";

// salva a compra na tabela compras
$sql = $pdo->prepare("INSERT INTO compras (cliente_id, subtotal, frete, total, cep_entrega, endereco_entrega)
                      VALUES (?, ?, ?, ?, ?, ?)");
$sql->execute([$cliente['id'], $carrinho['subtotal'], $frete['valor'], $total, $cep, $endereco]);

// pega o numero (id) da compra que acabou de ser salva
$compra_id = $pdo->lastInsertId();

// salva cada produto na tabela itens_compra e diminui o estoque
foreach ($carrinho['itens'] as $item) {
    $sql = $pdo->prepare("INSERT INTO itens_compra (compra_id, produto_id, quantidade, preco_unitario)
                          VALUES (?, ?, ?, ?)");
    $sql->execute([$compra_id, $item['id'], $item['quantidade'], $item['preco']]);

    $sql = $pdo->prepare("UPDATE produtos SET estoque = estoque - ? WHERE id = ?");
    $sql->execute([$item['quantidade'], $item['id']]);
}

// esvazia o carrinho
$_SESSION['carrinho'] = [];

// manda para a pagina do comprovante
header("Location: pedido.php?id=$compra_id");
