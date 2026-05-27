<?php
session_start ();
require "conexao.php";

if ($_POST) {
    $nome = $_POST["nome"];
    $cpf = $_POST ["cpf"];
    $email = $_POST["email"];
    $senha = $_POST ["senha"];
    /*Criptogrando a senha
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT); */

    //Inserindo no banco
    $sql = "INSERT INTO cliente (nome, cpf, email, senha) VALUES (?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome, $cpf, $email, $senha]);

    header("Location: index.php");
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastre-se</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="style.css" rel="stylesheet">
</head>

<body>
    <div class="container_login container-fluid">
        <div class="row vh-100">

            <!-- LADO ESQUERDO (LOGIN) -->
            <div class="col-md-6 d-flex flex-column justify-content-center align-items-center bg-light">
                
                <h1>Login</h1>

                <form method="POST" class="w-75">
                    <div class="mb-3">
                        <label class="form-label">Nome:</label>
                        <input type="text" name="nome" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">CPF:</label>
                        <input type="text" name="cpf" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">E-mail:</label>
                        <input type="text" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Senha:</label>
                        <input type="password" name="senha" class="form-control" required>
                    </div>

                    <button class="btn btn-entrar w-100" type="submit">Entrar</button>
                </form>

                <div class="mt-3 d-flex justify-content-between gap-4">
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
                <img src="img/62651 - Copia.jpg" class="img-fluid" alt="Viva a Doçura">
            </div>

        </div>
    </div>
</body>
</html>