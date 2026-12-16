<?php
// dados para conectar no banco (padrao do XAMPP)
$host = 'localhost';
$banco = 'loja_db';
$usuario = 'root';
$senha = '';

// faz a conexao com o MySQL usando PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8mb4", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $erro) {
    die('Erro ao conectar no banco: ' . $erro->getMessage());
}

// inicia a sessao (usada para guardar o carrinho)
session_start();

// se o carrinho ainda nao existe, cria ele vazio
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}
