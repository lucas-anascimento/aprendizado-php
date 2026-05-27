<?php

session_start();

require_once("conexao.php");

//Caixa de Pesquisa
$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';

$sql = "SELECT * FROM produto 
        WHERE nome LIKE :busca 
        OR descricao LIKE :busca";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':busca', '%' . $busca . '%');
$stmt->execute();


// buscar produtos para vitrine 1
$sql = "SELECT * FROM produto WHERE categoriaId = 2 LIMIT 6";
$stmtProdutos = $pdo->query($sql);

// buscar produtos para vitrine 2
$sql = "SELECT * FROM produto WHERE categoriaId = 1 LIMIT 6";
$stmtVitrine2 = $pdo->query($sql);

// adicionar ao carrinho
if (isset($_POST['produto_id'])) {

    //garante que existe sessão
    if (!isset($_SESSION['id'])) {
        die("Usuário não logado");
    }

    $produtoId = $_POST['produto_id'];
    $clienteId = $_SESSION['id'];
}


$numeroPedido = $_GET["pedido"];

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
<header class="bg-chocolate text-white">
  <div class="container d-flex align-items-center justify-content-between py-2">
    <!-- Logo -->
    <div class="d-flex align-items-center">
      <a href="index.php">
        <img src="img/Logo/LogoV2 Branca.png" alt="Logo" style="max-height:100px" class="me-3">
      </a>
    </div>

    <!-- Barra de busca -->
    <form method="GET" action="resultadoBusca.php" class="d-flex flex-grow-1 mx-3">
      <input class="form-control me-2" type="search" name="busca" placeholder="Buscar Produto" aria-label="Buscar">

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
      <div class="d-flex ms-4 gap-2">
        <?php if(isset($_SESSION["id"])): ?>
            <p>Bem-vindo(a), <?php echo $_SESSION["nome"]; ?></p>
            <p>|</p>
            <a class="text-white text-decoration-none" href="ver_pedidos.php"><p>Ver Pedidos</p></a>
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
            <li><a class="dropdown-item" href="produtosCategorias.php?categoria=3">Trufas</a></li>
            <li><a class="dropdown-item" href="produtosCategorias.php?categoria=1">Barras</a></li>
            <li><a class="dropdown-item" href="produtosCategorias.php?categoria=2">Caixas</a></li>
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
            <li><a class="dropdown-item" href="produtosCategorias.php?categoria=4">Ovo de Páscoa Infantil</a></li>
            <li><a class="dropdown-item" href="#">Bolo de Páscoa</a></li>
            
        </ul>
        </div> <!--Final Páscoa -->

        <!--Categoria Datas Especiais -->
        <div class="dropdown">
        <a class="btn_inferior dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Datas Especiais
        </a>
        
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Páscoa</a></li>
            <li><a class="dropdown-item" href="#">Dia das Mães</a></li>
            <li><a class="dropdown-item" href="#">Dia dos Namorados</a></li>
            
        </ul>
        </div> <!--Final Dia das Mães -->
        

    </div>
  </nav>
</header> <!-- FINAL DO HEADER -->

<div class="mt-4 d-flex justify-content-center">
    <img src="img/Logo/sucesso.png" style="max-height:100px"  class="me-3">  
</div>

<div class="mt-4 d-flex flex-column align-items-center justify-content-center">

          
    <h1>Compra realizada com sucesso!</h1>
    <p>
        Número do pedido:
        <strong>
            <?php echo $numeroPedido; ?>
        </strong>
    </p>



</div>

