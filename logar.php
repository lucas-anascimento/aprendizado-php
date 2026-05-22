<?php

session_start ();
require "conexao.php";

if ($_SERVER ["REQUEST_METHOD"] === "POST"){



$usuario = $_POST ["usuario"];
$senha = $_POST ["senha"];

//BUSCA PELO USUÁRIO
$sql = "SELECT *FROM cliente WHERE email = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$email]);

$usuario = $stmt->fetch();

if ($usuario) {
    if($senha ===$usuario["senha"]) {
        $_SESSION["id"] = $usuario ["id"];
        $_SESSION ["nome"] = $usuario ["nome"];

        header ("Location: index.php");
        exit;
    } else {
        $msg = "Senha Incorreta";
    }
} else {
    $msg = "Usuário não encontrado";
}


}
?>