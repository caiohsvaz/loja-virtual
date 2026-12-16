<?php
require 'config.php';
require 'includes/funcoes.php';

// adicionar produto ao carrinho
if (isset($_GET['adicionar'])) {
    $id = $_GET['adicionar'];
    if (isset($_SESSION['carrinho'][$id])) {
        $_SESSION['carrinho'][$id] = $_SESSION['carrinho'][$id] + 1;
    } else {
        $_SESSION['carrinho'][$id] = 1;
    }
    header('Location: carrinho.php');
    exit;
}

// aumentar a quantidade (+)
if (isset($_GET['mais'])) {
    $id = $_GET['mais'];
    $_SESSION['carrinho'][$id] = $_SESSION['carrinho'][$id] + 1;
    header('Location: carrinho.php');
    exit;
}

// diminuir a quantidade (-). se chegar a 0, tira do carrinho
if (isset($_GET['menos'])) {
    $id = $_GET['menos'];
    $_SESSION['carrinho'][$id] = $_SESSION['carrinho'][$id] - 1;
    if ($_SESSION['carrinho'][$id] <= 0) {
        unset($_SESSION['carrinho'][$id]);
    }
    header('Location: carrinho.php');
    exit;
}

// remover produto do carrinho
if (isset($_GET['remover'])) {
    unset($_SESSION['carrinho'][$_GET['remover']]);
    header('Location: carrinho.php');
    exit;
}

// esvaziar o carrinho
if (isset($_GET['esvaziar'])) {
    $_SESSION['carrinho'] = [];
    header('Location: carrinho.php');
    exit;
}

$carrinho = itens_do_carrinho($pdo);

require 'includes/header.php';
?>

<h1>🛒 Meu carrinho</h1>

<?php if (count($carrinho['itens']) == 0) { ?>

    <div class="caixa">
        <p>Seu carrinho está vazio.</p>
        <br>
        <a href="index.php" class="btn">Ver produtos</a>
    </div>

<?php } else { ?>

    <table>
        <tr>
            <th>Produto</th>
            <th>Preço</th>
            <th>Quantidade</th>
            <th>Total</th>
            <th></th>
        </tr>
        <?php foreach ($carrinho['itens'] as $item) { ?>
            <tr>
                <td><?php echo htmlspecialchars($item['nome']); ?></td>
                <td>R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></td>
                <td>
                    <a href="carrinho.php?menos=<?php echo $item['id']; ?>" class="btn btn-pequeno">−</a>
                    <strong style="margin: 0 10px;"><?php echo $item['quantidade']; ?></strong>
                    <?php if ($item['quantidade'] < $item['estoque']) { ?>
                        <a href="carrinho.php?mais=<?php echo $item['id']; ?>" class="btn btn-pequeno">+</a>
                    <?php } ?>
                </td>
                <td>R$ <?php echo number_format($item['total'], 2, ',', '.'); ?></td>
                <td>
                    <a href="carrinho.php?remover=<?php echo $item['id']; ?>" class="btn btn-vermelho btn-pequeno">Remover</a>
                </td>
            </tr>
        <?php } ?>
        <tr>
            <th colspan="3">Subtotal</th>
            <th colspan="2">R$ <?php echo number_format($carrinho['subtotal'], 2, ',', '.'); ?></th>
        </tr>
    </table>

    <br>
    <a href="index.php" class="btn">Continuar comprando</a>
    <a href="carrinho.php?esvaziar=1" class="btn btn-vermelho">Esvaziar carrinho</a>

    <!-- calculo do frete pelo CEP -->
    <div class="caixa" style="margin-top: 25px;">
        <h2 style="margin-top: 0;">Entrega</h2>
        <label>CEP de entrega (só números)</label>
        <div style="display: flex; gap: 10px; max-width: 420px;">
            <input type="text" id="cep-entrega" maxlength="9" placeholder="00000000">
            <button type="button" class="btn" style="white-space: nowrap;" onclick="calcularFrete()">Calcular frete</button>
        </div>
        <div id="resultado-frete" style="margin-top: 15px; line-height: 1.8;"></div>
    </div>

    <!-- formulario para finalizar (so aparece depois de calcular o frete) -->
    <form action="finalizar.php" method="post" id="form-finalizar" class="caixa" style="display: none;">
        <h2 style="margin-top: 0;">Finalizar compra</h2>

        <!-- campos escondidos: o JavaScript preenche com o endereco da ViaCEP -->
        <input type="hidden" name="cep" id="f-cep">
        <input type="hidden" name="logradouro" id="f-logradouro">
        <input type="hidden" name="bairro" id="f-bairro">
        <input type="hidden" name="cidade" id="f-cidade">
        <input type="hidden" name="uf" id="f-uf">

        <div class="form-grade">
            <div>
                <label>E-mail cadastrado *</label>
                <input type="email" name="email" required>
            </div>
            <div>
                <label>Número da casa *</label>
                <input type="text" name="numero" required>
            </div>
        </div>
        <br>
        <button class="btn btn-verde">Finalizar compra</button>
    </form>

<?php } ?>

<?php require 'includes/footer.php'; ?>
