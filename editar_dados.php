<?php

session_start();

require_once("conexao.php");

if(!isset($_SESSION["id"]))
{
    header("Location: login.php");
    exit();
}

$clienteId = $_SESSION["id"];

$sql = "SELECT  nome, cpf, email FROM cliente WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":id" => $clienteId
]);

$cliente = $stmt->fetch(PDO::FETCH_ASSOC);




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
                
                <h1>Atualizar Dados</h1>

                <form action="salvar_senha_editada.php" method="POST" class="w-75">
                    <div class="mb-3">
                        <label class="form-label">Nome:</label>
                        <input type="text" class="form-control" value="<?php echo $cliente["nome"]; ?>"
            disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">CPF:</label>
                        <input type="text" class="form-control" value="<?php echo $cliente["cpf"]; ?>"
            disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">E-mail Atual:</label>
                        <input type="text" class="form-control" value="<?php echo $cliente["email"]; ?>" disabled>
                    </div>


                    <div class="mb-3">
                        <label class="form-label">Novo E-mail:</label>
                        <input type="text" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nova senha:</label>
                        <input type="password" name="senha" class="form-control" required>
                    </div>

                    <button class="btn btn-entrar w-100" type="submit">Atualizar</button>
                </form>

                <div class="mt-2 d-flex justify-content-between gap-4">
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