<?php
session_start();

require "conexao.php";

//verifica sessão
if (!isset($_SESSION['id'])) {
    die("Usuário não logado");
}

$clienteId = $_SESSION['id'];

$sql = "SELECT p.nome, p.preco, p.imagem, c.quantidade, c.produtoId
        FROM carrinho c
        JOIN produto p ON c.produtoId = p.id
        WHERE c.clienteId = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$clienteId]);

$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
$totalItens = 0;

foreach ($produtos as $item) {
    $totalItens += $item['quantidade'];
    $total += $item['preco'] * $item['quantidade'];
}

$totalItensCarrinho = 0;

if (isset($_SESSION['id'])) {

    $clienteId = $_SESSION['id'];

    $sql = "SELECT SUM(quantidade) as total FROM carrinho WHERE clienteId = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$clienteId]);

    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($resultado['total'] != null) {
        $totalItensCarrinho = $resultado['total'];
    }
}

?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" 
    crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS -->
    <link href="style.css" rel="stylesheet">
    
</head>
<body>
<!-- Header principal -->
<header class="bg-chocolate text-white">
  <div class="container d-flex align-items-center justify-content-between py-2">
    <!-- Logo -->
    <div class="d-flex align-items-center">
      <a href="index.php">
        <img src="img/Logo/LogoV2BrancaTransparente.png" alt="Logo" style="max-height:100px" class="me-3">
      </a>
    </div>

    <!-- Barra de busca -->
    <form class="d-flex flex-grow-1 mx-3">
        <input class="form-control me-2" type="search" placeholder="Buscar Produto" aria-label="Buscar"> 
    </form>

    <!-- Ações à direita -->
     
    <div class="d-flex align-items-center">
      
    <!-- Entrar E Sair -->
     <div class="">
    <?php if(isset($_SESSION['id'])): ?>
        <a href="logout.php" class="btn btn-outline-light me-3">Sair</a>
    <?php else: ?>
        <a href="login.php" class="btn btn-outline-light me-3">Entrar</a>
    <?php endif; ?>


     </div>


      <a href="carrinho.php" class="position-relative btn btn-outline-light">
        <i class="bi bi-cart">Carrinho</i>
        <!-- Elemento que irá mostrar a quantidade de itens no carrinho -->
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
          <?php echo $totalItensCarrinho; ?>
        </span>
      </a>
      <div class="d-flex ms-4">
        <?php if(isset($_SESSION["id"])): ?>
            <p>Bem-vindo(a), <?php echo $_SESSION["nome"]; ?></p>
        <?php endif; ?>
      </div>
        
    </div>
  </div>

  <hr class="linha-divisoria">


  <!-- Menu de categorias -->
  <nav class="bg-chocolate">
    <div class="container d-flex justify-content-around py-2">
      <!--Categoria CHOCOLATE-->
        <div class="dropdown">
        <a class="btn_inferior dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Chocolate
        </a>
        
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Trufas</a></li>
            <li><a class="dropdown-item" href="#">Barras</a></li>
            <li><a class="dropdown-item" href="#">Caixas</a></li>
        </ul>
        </div> <!--Final CHOCOLATE -->

        <!--Categoria BISCOITO-->
        <div class="dropdown">
        <a class="btn_inferior dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Biscoito
        </a>
        
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Waffer</a></li>
            <li><a class="dropdown-item" href="#">Cookies</a></li>
            
        </ul>
        </div> <!--Final Biscoitos -->

        <!--Categoria PRESENTES-->
        <div class="dropdown">
        <a class="btn_inferior dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Presentes
        </a>
        
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Cestas e Presentes</a></li>
            <li><a class="dropdown-item" href="#">Caixas</a></li>
            
            
        </ul>
        </div> <!--Final Presentes -->

        <!--Categoria PÁSCOA-->
        <div class="dropdown">
        <a class="btn_inferior dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Páscoa
        </a>
        
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Ovo de Páscoa</a></li>
            <li><a class="dropdown-item" href="#">Ovo de Páscoa Infantil</a></li>
            <li><a class="dropdown-item" href="#">Bolo de Páscoa</a></li>
            
        </ul>
        </div> <!--Final Páscoa -->

        <!--Categoria Dia das Mães-->
        <div class="dropdown">
        <a class="btn_inferior dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dia das Mães
        </a>
        
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Presente 1</a></li>
            <li><a class="dropdown-item" href="#">Presente 2</a></li>
            <li><a class="dropdown-item" href="#">Presente 3</a></li>
            
        </ul>
        </div> <!--Final Dia das Mães -->

        
        

    </div>
  </nav>
</header> <!-- FINAL DO HEADER -->

</div>


<div class="col-md-12 container-fluid row justify-content-center gap-4 mt-4"> <!-- COMEÇO DO CONTAINER -->
<article class="p-4 bg-white col-md-6">
    <h5> Carrinho de Compra </h5>

    <?php if (count($produtos) > 0) { ?>

        <?php foreach ($produtos as $item) { ?>

            <div class="mb-3">
                <div class="d-flex align-items-center justify-content-between">

                    <!-- Nome + quantidade -->
                    <div>
                        <img src= "img/<?php echo $item['imagem']; ?>" width="15%">
                        <p class="mb-0 fw-bold">
                            <?php echo $item['nome']; ?>
                        </p>
                        <div class="border p-1 rounded shadow-sm" style="max-width: 80px;">
                            <a class="text-decoration-none" href="diminuir_carrinho.php?produtoId=<?php echo $item['produtoId']; ?>">-</a>
                            <small>Qtd: <?php echo $item['quantidade']; ?></small>
                            <a class="text-decoration-none" href="aumentar_carrinho.php?produtoId=<?php echo $item['produtoId']; ?>">+</a>
                        </div>
                    </div>

                    <!-- Preço -->
                    <div class="">
                    <div>
                        <p class="mb-0 text-success">
                            R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?>
                        </p>
                    </div>
                    <div class="">
                        <form method="POST" action="remover.php">
                            <input type="hidden" name="produto_id" value="<?php echo $item['produtoId']; ?>">
                            <button class="btn btn-sm btn-outline-danger">Remover</button>
                        </form>
                    </div>
                    </div>                 
                </div>

                <div class="badge rounded bg-success text-white mt-2">
                    Em carrinho
                </div>
            </div>

            <hr>

        <?php } ?>

        <a href="LimparCarrinho.php">
            <p class="text-danger">Esvaziar Carrinho</p>
        </a>

    <?php } else { ?>

        <p>Seu carrinho está vazio</p>

    <?php } ?>

</article>
    <div class="card col-md-4 p-4">
        <h3>Resumo do Pedido: </h3><hr>
        <p>PRODUTOS: </p>
        <p><?php echo $totalItens; ?></p> <hr>
        <h3 class="fw-bold">TOTAL A PAGAR: R$ <?php echo number_format($total, 2, ',', '.'); ?> </h3>
        <form action="finalizar_pedido.php" method="POST">
            <div class="row"><button class="btn btn-outline-success">FINALIZAR COMPRA</button></div>
            
        </form>
  

</div> <!-- FINAL DO CONTAINER -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>