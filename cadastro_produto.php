<?php
require 'config.php';

$mensagem = '';
$tipo = '';

// excluir produto (quando clica no botao Excluir)
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];

    // verifica se o produto ja foi comprado alguma vez
    $sql = $pdo->prepare("SELECT COUNT(*) FROM itens_compra WHERE produto_id = ?");
    $sql->execute([$id]);
    $vezes_comprado = $sql->fetchColumn();

    if ($vezes_comprado > 0) {
        $mensagem = 'Esse produto já foi comprado, então não pode ser excluído. Coloque o estoque como 0 para tirar da loja.';
        $tipo = 'erro';
    } else {
        $sql = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
        $sql->execute([$id]);
        $mensagem = 'Produto excluído.';
        $tipo = 'sucesso';
    }
}

// cadastrar produto (quando o formulario e enviado)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $categoria_id = $_POST['categoria_id'];
    $descricao = $_POST['descricao'];
    $preco = str_replace(',', '.', $_POST['preco']);   // troca virgula por ponto
    $estoque = $_POST['estoque'];
    $peso = str_replace(',', '.', $_POST['peso']);

    // upload da foto (se escolheu alguma)
    $imagem = '';
    if ($_FILES['imagem']['name'] != '') {
        $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($extensao, $permitidas)) {
            // cria um nome unico para a foto e salva na pasta uploads
            $imagem = 'uploads/' . time() . '.' . $extensao;
            move_uploaded_file($_FILES['imagem']['tmp_name'], $imagem);
        }
    }

    if (!is_numeric($preco) || $preco <= 0) {
        $mensagem = 'Digite um preço válido.';
        $tipo = 'erro';
    } else {
        $sql = $pdo->prepare("INSERT INTO produtos (categoria_id, nome, descricao, preco, estoque, peso_kg, imagem)
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        $sql->execute([$categoria_id, $nome, $descricao, $preco, $estoque, $peso, $imagem]);

        $mensagem = "Produto $nome cadastrado com sucesso!";
        $tipo = 'sucesso';
    }
}

$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nome")->fetchAll();

// lista os produtos com o nome da categoria (JOIN)
$produtos = $pdo->query("SELECT produtos.*, categorias.nome AS categoria
                         FROM produtos
                         JOIN categorias ON categorias.id = produtos.categoria_id
                         ORDER BY produtos.id DESC")->fetchAll();

require 'includes/header.php';
?>

<h1>Cadastro de produtos</h1>

<?php if ($mensagem != '') { ?>
    <div class="alerta alerta-<?php echo $tipo; ?>"><?php echo htmlspecialchars($mensagem); ?></div>
<?php } ?>

<!-- o enctype e necessario para enviar arquivo (a foto) -->
<form method="post" enctype="multipart/form-data" class="caixa">
    <div class="form-grade">
        <div class="campo-inteiro">
            <label>Nome do produto *</label>
            <input type="text" name="nome" required>
        </div>
        <div>
            <label>Categoria *</label>
            <select name="categoria_id" required>
                <option value="">Selecione...</option>
                <?php foreach ($categorias as $c) { ?>
                    <option value="<?php echo $c['id']; ?>"><?php echo $c['nome']; ?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label>Preço (R$) *</label>
            <input type="text" name="preco" placeholder="99,90" required>
        </div>
        <div>
            <label>Estoque</label>
            <input type="number" name="estoque" min="0" value="10">
        </div>
        <div>
            <label>Peso (kg) — usado no frete</label>
            <input type="text" name="peso" value="0,5">
        </div>
        <div class="campo-inteiro">
            <label>Descrição</label>
            <textarea name="descricao" rows="3"></textarea>
        </div>
        <div class="campo-inteiro">
            <label>Foto (jpg, png ou webp)</label>
            <input type="file" name="imagem">
        </div>
    </div>
    <br>
    <button class="btn">Cadastrar produto</button>
</form>

<h2>Produtos cadastrados</h2>
<table>
    <tr>
        <th>Produto</th>
        <th>Categoria</th>
        <th>Preço</th>
        <th>Estoque</th>
        <th></th>
    </tr>
    <?php foreach ($produtos as $p) { ?>
        <tr>
            <td><?php echo htmlspecialchars($p['nome']); ?></td>
            <td><?php echo $p['categoria']; ?></td>
            <td>R$ <?php echo number_format($p['preco'], 2, ',', '.'); ?></td>
            <td><?php echo $p['estoque']; ?></td>
            <td>
                <a href="cadastro_produto.php?excluir=<?php echo $p['id']; ?>" class="btn btn-vermelho btn-pequeno"
                   onclick="return confirm('Tem certeza que quer excluir?')">Excluir</a>
            </td>
        </tr>
    <?php } ?>
</table>

<?php require 'includes/footer.php'; ?>
