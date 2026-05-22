<?php
session_start();
require "conexao.php";

if (!isset($_SESSION['id'])) {
    die("Usuário não logado");
}

$clienteId = $_SESSION['id'];
$produtoId = $_POST['produto_id'];

$sql = "DELETE FROM carrinho WHERE clienteId = ? AND produtoId = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$clienteId, $produtoId]);

header("Location: carrinho.php");
exit;
?>