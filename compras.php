<?php
require 'config.php';

$status_possiveis = ['Pendente', 'Pago', 'Enviado', 'Entregue'];

// mudar o status de uma compra
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $status = $_POST['status'];

    if (in_array($status, $status_possiveis)) {
        $sql = $pdo->prepare("UPDATE compras SET status = ? WHERE id = ?");
        $sql->execute([$status, $id]);
    }
}

// lista as compras com o nome do cliente (JOIN)
$compras = $pdo->query("SELECT compras.*, clientes.nome AS cliente
                        FROM compras
                        JOIN clientes ON clientes.id = compras.cliente_id
                        ORDER BY compras.id DESC")->fetchAll();

// soma o total vendido
$total_vendido = 0;
foreach ($compras as $c) {
    $total_vendido = $total_vendido + $c['total'];
}

require 'includes/header.php';
?>

<h1>Compras realizadas</h1>

<div class="caixa">
    <strong><?php echo count($compras); ?></strong> compra(s) —
    total vendido: <strong>R$ <?php echo number_format($total_vendido, 2, ',', '.'); ?></strong>
</div>

<table>
    <tr>
        <th>Nº</th>
        <th>Data</th>
        <th>Cliente</th>
        <th>Total</th>
        <th>Status</th>
        <th></th>
    </tr>
    <?php foreach ($compras as $c) { ?>
        <tr>
            <td><?php echo $c['id']; ?></td>
            <td><?php echo date('d/m/Y H:i', strtotime($c['data_compra'])); ?></td>
            <td><?php echo htmlspecialchars($c['cliente']); ?></td>
            <td>R$ <?php echo number_format($c['total'], 2, ',', '.'); ?></td>
            <td>
                <form method="post" style="display: flex; gap: 6px;">
                    <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                    <select name="status">
                        <?php foreach ($status_possiveis as $s) { ?>
                            <option <?php if ($s == $c['status']) echo 'selected'; ?>><?php echo $s; ?></option>
                        <?php } ?>
                    </select>
                    <button class="btn btn-pequeno">Salvar</button>
                </form>
            </td>
            <td><a href="pedido.php?id=<?php echo $c['id']; ?>" class="btn btn-pequeno">Ver</a></td>
        </tr>
    <?php } ?>
    <?php if (count($compras) == 0) { ?>
        <tr><td colspan="6">Nenhuma compra ainda.</td></tr>
    <?php } ?>
</table>

<?php require 'includes/footer.php'; ?>
