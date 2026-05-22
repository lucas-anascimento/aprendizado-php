<?php

session_start();

require_once("conexao.php");

if(!isset($_SESSION["id"]))
{
    header("Location: login.php");
    exit();
}

$clienteId = $_SESSION["id"];

$email = $_POST ["email"];
$senha = $_POST["senha"];

$sql = "
    UPDATE cliente
    SET email = :email, senha = :senha
    WHERE id = :id
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":email" => $email,
    ":senha" => $senha,
    ":id" => $clienteId
]);

header("Location: editar_dados.php");
exit();

?>

