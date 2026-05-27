<?php
session_start();
require "conexao.php";

if ($_POST) {
    $nome = $_POST["nome"];
    $email = $_POST ["email"];
    $assunto = $_POST ["assunto"];
    $mensagem = $_POST ["mensagem"];
  

    //Inserindo no banco
    $sql = "INSERT INTO faleConosco (nome, email, assunto, mensagem) VALUES (?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome, $email, $assunto, $mensagem]);

    $_SESSION["msg"] = "Mensagem enviada com sucesso!";

   
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- CSS -->
    <link href="style.css" rel="stylesheet">
    
</head>
<body>
<!-- Header principal -->
<header class="bg-dark text-white">
  <div class="container d-flex align-items-center justify-content-between py-2">
    <!-- Logo -->
    <div class="d-flex align-items-center">
      <a href="index.php">
        <img src="img/Logo/LogoV2DouradaTransparente.png" alt="Logo" style="max-height:100px" class="me-3">
      </a>
    </div>

    <!-- Ações à direita -->
     
    <div class="d-flex align-items-center">
      




      <div class="d-flex ms-4">
        <?php if(isset($_SESSION["id"])): ?>
            <p>Bem-vindo(a), <?php echo $_SESSION["nome"]; ?></p>
        <?php endif; ?>
      </div>
        
    </div>
  </div>

    </div>
  </nav>
</header> <!-- FINAL DO HEADER -->

<div class="d-flex d-flex flex-column align-items-center justify-content-center min-vh-100">
  <div class="p-4 bg-white">
    <h2>Fale Conosco</h2><hr>
      <div class="col-md-12 mt-4 gap-3">
        <?php if(isset($_SESSION["msg"])): ?>
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $_SESSION["msg"]; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php unset($_SESSION["msg"]); endif; ?>

        <form method="post">
          <div class="col-md-12">
            <label for="nomeInput" class="form-label">Nome</label>
            <input type="text" class="form-control" id="nome" name="nome">
          </div>
          <div class="col-md-12">
            <label for="emailInput" class="form-label">Email</label>
            <input type="text" class="form-control" id="emailInput" name="email">
          </div>
          <div class="">
            <!-- Sobre o que você gostaria de falar? SELECT -->
            <label class="form-label mt-2">Qual o assunto relacinado ao seu contato?</label>
              <select id="assunto" class="form-select" name="assunto">
                <option>Dúvidas sobre produtos</option>
                <option>Acompanhamento de pedido</option>
                <option>Problemas com pagamento</option>
                <option>Alteração ou cancelamento de pedido</option>
                <option>Entrega e prazos</option>
                <option>Trocas e devoluções</option>
              </select>
              </div>
              <!-- caixa de texto -->
              <div class="col-md-12 mt-4 mb-3">
                <label for="mensagem" class="form-label">Mensagem:</label>
                <textarea class="form-control" id="mensagem" name="mensagem" rows="3"></textarea>
              </div>
              <div class="">
                <p>Retornaremos sua mensagem em até 24 horas úteis.</p>
              </div>
          </div>                 
          <div class="mt-4 col-md-12 d-flex align-items-center justify-content-center gap-3">
            <button class="btn btn-dark" type="submit">Enviar</button>
            <button class="btn btn-outline-dark" type="button">Home</button>
          </div>
        </form>
      </div>
</div>


<!-- Rodapé -->  
<footer class="container-fluid p-0">
    <div class="footer-img d-flex justify-content-center align-items-center"></div>
    <div class="bg-dark text-center py-2">
        <p class="mb-0">©2026 Todos os Direitos Reservados | Chocolates Nobre</p>
    </div>

</footer>

<!-- Bootstrap JS (inclui Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>