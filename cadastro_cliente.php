<?php
require 'config.php';

$mensagem = '';
$tipo = '';

// se o formulario foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $cpf = str_replace(['.', '-'], '', $_POST['cpf']);   // tira pontos e traco
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $cep = str_replace('-', '', $_POST['cep']);
    $logradouro = $_POST['logradouro'];
    $numero = $_POST['numero'];
    $bairro = $_POST['bairro'];
    $cidade = $_POST['cidade'];
    $uf = $_POST['uf'];

    // verifica se ja existe cliente com esse cpf ou email
    $sql = $pdo->prepare("SELECT * FROM clientes WHERE cpf = ? OR email = ?");
    $sql->execute([$cpf, $email]);
    $existe = $sql->fetch();

    if (strlen($cpf) != 11) {
        $mensagem = 'O CPF precisa ter 11 números.';
        $tipo = 'erro';
    } elseif (strlen($cep) != 8) {
        $mensagem = 'O CEP precisa ter 8 números.';
        $tipo = 'erro';
    } elseif ($existe) {
        $mensagem = 'Já existe um cliente com esse CPF ou e-mail.';
        $tipo = 'erro';
    } else {
        // salva o cliente no banco
        $sql = $pdo->prepare("INSERT INTO clientes (nome, cpf, email, telefone, cep, logradouro, numero, bairro, cidade, uf)
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $sql->execute([$nome, $cpf, $email, $telefone, $cep, $logradouro, $numero, $bairro, $cidade, $uf]);

        $mensagem = "Cliente $nome cadastrado com sucesso!";
        $tipo = 'sucesso';
    }
}

// lista todos os clientes e quantas compras cada um fez (LEFT JOIN)
$clientes = $pdo->query("SELECT clientes.*, COUNT(compras.id) AS total_compras
                         FROM clientes
                         LEFT JOIN compras ON compras.cliente_id = clientes.id
                         GROUP BY clientes.id
                         ORDER BY clientes.nome")->fetchAll();

require 'includes/header.php';
?>

<h1>Cadastro de clientes</h1>

<?php if ($mensagem != '') { ?>
    <div class="alerta alerta-<?php echo $tipo; ?>"><?php echo htmlspecialchars($mensagem); ?></div>
<?php } ?>

<form method="post" class="caixa">
    <div class="form-grade">
        <div class="campo-inteiro">
            <label>Nome completo *</label>
            <input type="text" name="nome" required>
        </div>
        <div>
            <label>CPF * (só números)</label>
            <input type="text" name="cpf" maxlength="14" required>
        </div>
        <div>
            <label>E-mail *</label>
            <input type="email" name="email" required>
        </div>
        <div>
            <label>Telefone</label>
            <input type="text" name="telefone" maxlength="15">
        </div>
        <div>
            <label>CEP * (só números)</label>
            <input type="text" name="cep" id="cep" maxlength="9" onblur="buscarEndereco()" required>
        </div>
        <div class="campo-inteiro">
            <label>Rua</label>
            <input type="text" name="logradouro" id="logradouro">
        </div>
        <div>
            <label>Número</label>
            <input type="text" name="numero" id="numero">
        </div>
        <div>
            <label>Bairro</label>
            <input type="text" name="bairro" id="bairro">
        </div>
        <div>
            <label>Cidade</label>
            <input type="text" name="cidade" id="cidade">
        </div>
        <div>
            <label>UF</label>
            <input type="text" name="uf" id="uf" maxlength="2">
        </div>
    </div>
    <br>
    <button class="btn">Cadastrar cliente</button>
</form>

<h2>Clientes cadastrados</h2>
<table>
    <tr>
        <th>Nome</th>
        <th>E-mail</th>
        <th>Cidade/UF</th>
        <th>Compras</th>
    </tr>
    <?php foreach ($clientes as $c) { ?>
        <tr>
            <td><?php echo htmlspecialchars($c['nome']); ?></td>
            <td><?php echo htmlspecialchars($c['email']); ?></td>
            <td><?php echo htmlspecialchars($c['cidade']) . '/' . htmlspecialchars($c['uf']); ?></td>
            <td><?php echo $c['total_compras']; ?></td>
        </tr>
    <?php } ?>
    <?php if (count($clientes) == 0) { ?>
        <tr><td colspan="4">Nenhum cliente cadastrado ainda.</td></tr>
    <?php } ?>
</table>

<?php require 'includes/footer.php'; ?>
