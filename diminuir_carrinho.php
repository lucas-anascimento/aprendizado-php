<?php

session_start();
require "conexao.php";

if(!isset($_SESSION['id']))
{
    die("Usuário não logado");
}

$clienteId = $_SESSION['id'];
$produtoId = $_GET['produtoId'];

$sql = "
UPDATE carrinho
SET quantidade = quantidade - 1
WHERE clienteId = ? AND produtoId = ?
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$clienteId, $produtoId]);

header("Location: carrinho.php");
exit;