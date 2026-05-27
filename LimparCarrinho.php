<?php
session_start();
require "conexao.php";

// 🔒 verifica se está logado
if (!isset($_SESSION['id'])) {
    die("Usuário não logado");
}

$clienteId = $_SESSION['id'];

// 🧹 deleta tudo do carrinho desse usuário
$sql = "DELETE FROM carrinho WHERE clienteId = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$clienteId]);

// 🔁 volta para o carrinho
header("Location: carrinho.php");
exit;
?>