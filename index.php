<?php
require 'config.php';
require 'includes/header.php';

// pega o que foi digitado na busca (se nao digitou nada, fica vazio)
$busca = isset($_GET['busca']) ? $_GET['busca'] : '';
$categoria = isset($_GET['categoria']) ? $_GET['categoria'] : '';

// busca os produtos junto com o nome da categoria (JOIN)
$sql = "SELECT produtos.*, categorias.nome AS categoria
        FROM produtos
        JOIN categorias ON categorias.id = produtos.categoria_id
        WHERE produtos.estoque > 0
        AND produtos.nome LIKE ?";
$valores = ["%$busca%"];

// se escolheu uma categoria, filtra por ela tambem
if ($categoria != '') {
    $sql = $sql . " AND produtos.categoria_id = ?";
    $valores[] = $categoria;
}

$consulta = $pdo->prepare($sql);
$consulta->execute($valores);
$produtos = $consulta->fetchAll();

// lista de categorias para o filtro
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nome")->fetchAll();
?>

<h1>Nossos produtos</h1>

<form class="busca" method="get">
    <input type="text" name="busca" placeholder="Buscar produto..." value="<?php echo htmlspecialchars($busca); ?>">
    <select name="categoria">
        <option value="">Todas as categorias</option>
        <?php foreach ($categorias as $c) { ?>
            <option value="<?php echo $c['id']; ?>" <?php if ($categoria == $c['id']) echo 'selected'; ?>>
                <?php echo $c['nome']; ?>
            </option>
        <?php } ?>
    </select>
    <button class="btn">Buscar</button>
</form>

<?php if (count($produtos) == 0) { ?>
    <p>Nenhum produto encontrado.</p>
<?php } ?>

<div class="grade">
    <?php foreach ($produtos as $p) { ?>
        <div class="card">
            <?php if ($p['imagem'] != '') { ?>
                <img src="<?php echo $p['imagem']; ?>" alt="<?php echo htmlspecialchars($p['nome']); ?>">
            <?php } else { ?>
                <div class="sem-foto">📦</div>
            <?php } ?>

            <div class="card-corpo">
                <span class="categoria"><?php echo $p['categoria']; ?></span>
                <h3><?php echo htmlspecialchars($p['nome']); ?></h3>
                <p class="descricao"><?php echo htmlspecialchars($p['descricao']); ?></p>
                <span class="preco">R$ <?php echo number_format($p['preco'], 2, ',', '.'); ?></span>
                <a href="carrinho.php?adicionar=<?php echo $p['id']; ?>" class="btn btn-verde">Adicionar ao carrinho</a>
            </div>
        </div>
    <?php } ?>
</div>

<?php require 'includes/footer.php'; ?>
