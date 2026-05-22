<?php

session_start ();
require "conexao.php";

if ($_SERVER ["REQUEST_METHOD"] === "POST"){



$usuario = $_POST ["usuario"];
$senha = $_POST ["senha"];

//BUSCA PELO USUÁRIO
$sql = "SELECT *FROM cliente WHERE nome = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$usuario]);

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



<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="style.css" rel="stylesheet">

</head>
<body>
    <div class="container_login container-fluid">
        <div class="row vh-100">

            <!-- LADO ESQUERDO (LOGIN) -->
            <div class="col-md-6 d-flex flex-column justify-content-center align-items-center bg-light">
                
                <h1>Login</h1>

                <form action="login.php" method="POST" class="w-75">
                    <div class="mb-3">
                        <label class="form-label">Usuário:</label>
                        <input type="text" name="usuario" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Senha:</label>
                        <input type="password" name="senha" class="form-control" required>
                    </div>

                    <button class="btn btn-entrar w-100" type="submit">Entrar</button>
                </form>

                <div class="mt-3 d-flex justify-content-between gap-4">
                    <a href="cadastro.php">Cadastre-se</a><br>
                    <a href="index.php">Voltar para Home</a>
                </div>

                <?php
                if (isset($_SESSION["erro"])) {
                    echo "<p class='text-danger mt-2'>" . $_SESSION["erro"] . "</p>";
                    unset($_SESSION["erro"]);
                }
                ?>

            </div>

            <!--IMAGEM-->
            <div class="col-md-6 d-none d-md-flex col-img">
                <img src="img/62651.jpg" class="img-fluid" alt="Viva a Doçura">
            </div>

        </div>
    </div>
</body>
</html>