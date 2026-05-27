<?php
$host = "localhost";
$banco = "chocolates_nobre";
$usuario = "root";
$senha = "";



try {
    $pdo = new PDO ("mysql:host=$host;dbname=$banco;charset=utf8",$usuario, $senha);
} catch (PDOException $e){
    echo "Erro na conexão " .$e->getMessage();
}


?>