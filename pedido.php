<?php
require 'config.php';

$id = $_GET['id'];

// pega a compra junto com o nome do cliente (JOIN compras + clientes)
$sql = $pdo->prepare("SELECT compras.*, clientes.nome, clientes.email
                      FROM compras
                      JOIN clientes ON clientes.id = compras.cliente_id
                      WHERE compras.id = ?");
$sql->execute([$id]);
$compra = $sql->fetch();

// pega os produtos dessa compra (JOIN itens_compra + produtos)
$sql = $pdo->prepare("SELECT itens_compra.*, produtos.nome
                      FROM itens_compra
                      JOIN produtos ON produtos.id = itens_compra.produto_id
                      WHERE itens_compra.compra_id = ?");
$sql->execute([$id]);
$itens = $sql->fetchAll();

require 'includes/header.php';
?>

<?php if (!$compra) { ?>

    <p>Compra não encontrada.</p>

<?php } else { ?>

    <div class="alerta alerta-sucesso">✅ Compra realizada! Obrigado, <?php echo htmlspecialchars($compra['nome']); ?>.</div>

    <h1>Pedido nº <?php echo $compra['id']; ?></h1>

    <div class="caixa" style="line-height: 1.9;">
        <p><strong>Cliente:</strong> <?php echo htmlspecialchars($compra['nome']); ?> (<?php echo htmlspecialchars($compra['email']); ?>)</p>
        <p><strong>Data:</strong> <?php echo date('d/m/Y H:i', strtotime($compra['data_compra'])); ?></p>
        <p><strong>Entrega:</strong> <?php echo htmlspecialchars($compra['endereco_entrega']); ?> — CEP <?php echo $compra['cep_entrega']; ?></p>
        <p><strong>Status:</strong> <?php echo $compra['status']; ?></p>
    </div>

    <table>
        <tr>
            <th>Produto</th>
            <th>Qtd</th>
            <th>Preço unit.</th>
            <th>Total</th>
        </tr>
        <?php foreach ($itens as $i) { ?>
            <tr>
                <td><?php echo htmlspecialchars($i['nome']); ?></td>
                <td><?php echo $i['quantidade']; ?></td>
                <td>R$ <?php echo number_format($i['preco_unitario'], 2, ',', '.'); ?></td>
                <td>R$ <?php echo number_format($i['quantidade'] * $i['preco_unitario'], 2, ',', '.'); ?></td>
            </tr>
        <?php } ?>
        <tr>
            <td colspan="3">Subtotal</td>
            <td>R$ <?php echo number_format($compra['subtotal'], 2, ',', '.'); ?></td>
        </tr>
        <tr>
            <td colspan="3">Frete</td>
            <td>R$ <?php echo number_format($compra['frete'], 2, ',', '.'); ?></td>
        </tr>
        <tr>
            <th colspan="3">Total</th>
            <th>R$ <?php echo number_format($compra['total'], 2, ',', '.'); ?></th>
        </tr>
    </table>

    <br>
    <a href="index.php" class="btn">Voltar para a loja</a>

<?php } ?>

<?php require 'includes/footer.php'; ?>
