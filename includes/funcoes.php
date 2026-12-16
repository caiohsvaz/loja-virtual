<?php
// pega os produtos do carrinho no banco e calcula o subtotal e o peso total
function itens_do_carrinho($pdo) {
    $itens = [];
    $subtotal = 0;
    $peso = 0;

    // o carrinho guarda: id do produto => quantidade
    foreach ($_SESSION['carrinho'] as $id => $quantidade) {
        $sql = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
        $sql->execute([$id]);
        $produto = $sql->fetch();

        if ($produto) {
            // nao deixa comprar mais do que tem no estoque
            if ($quantidade > $produto['estoque']) {
                $quantidade = $produto['estoque'];
            }

            $produto['quantidade'] = $quantidade;
            $produto['total'] = $produto['preco'] * $quantidade;

            $subtotal = $subtotal + $produto['total'];
            $peso = $peso + ($produto['peso_kg'] * $quantidade);

            $itens[] = $produto;
        }
    }

    return [
        'itens' => $itens,
        'subtotal' => $subtotal,
        'peso' => $peso
    ];
}

// calcula o frete de acordo com o estado (a loja fica em Belem - PA)
function calcular_frete($uf, $peso) {
    $norte = ['AC', 'AP', 'AM', 'PA', 'RO', 'RR', 'TO'];
    $nordeste = ['AL', 'BA', 'CE', 'MA', 'PB', 'PE', 'PI', 'RN', 'SE'];
    $centro_oeste = ['DF', 'GO', 'MT', 'MS'];
    $sudeste = ['ES', 'MG', 'RJ', 'SP'];
    $sul = ['PR', 'RS', 'SC'];

    if ($uf == 'PA') {
        $regiao = 'Pará';
        $valor = 10;
        $prazo = 2;
    } elseif (in_array($uf, $norte)) {
        $regiao = 'Norte';
        $valor = 15;
        $prazo = 4;
    } elseif (in_array($uf, $nordeste)) {
        $regiao = 'Nordeste';
        $valor = 22;
        $prazo = 6;
    } elseif (in_array($uf, $centro_oeste)) {
        $regiao = 'Centro-Oeste';
        $valor = 28;
        $prazo = 7;
    } elseif (in_array($uf, $sudeste)) {
        $regiao = 'Sudeste';
        $valor = 32;
        $prazo = 8;
    } elseif (in_array($uf, $sul)) {
        $regiao = 'Sul';
        $valor = 38;
        $prazo = 10;
    } else {
        return null; // estado invalido
    }

    // a partir do 2o kg, soma 5 reais por kg
    if ($peso > 1) {
        $valor = $valor + (ceil($peso) - 1) * 5;
    }

    return [
        'regiao' => $regiao,
        'valor' => $valor,
        'prazo' => $prazo
    ];
}
