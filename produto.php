<?php
session_start();
require "conexao.php";

<<<<<<< HEAD
//Caixa de Pesquisa
$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';

$sql = "SELECT * FROM produto 
        WHERE nome LIKE :busca 
        OR descricao LIKE :busca";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':busca', '%' . $busca . '%');
$stmt->execute();
=======
// buscar produtos
/*$sql = "SELECT * FROM produto";
$stmtProdutos = $pdo->query($sql);*/
>>>>>>> 52c90b37ad1ce3dd43cf92e5d5f332b2a1d0e1bb

// adicionar ao carrinho
if (isset($_POST['produto_id'])) {

    //garante que existe sessão
    if (!isset($_SESSION['id'])) {
        die("Usuário não logado");
    }

    $produtoId = $_POST['produto_id'];
    $clienteId = $_SESSION['id'];

    // verifica se já existe no carrinho
    $sql = "SELECT * FROM carrinho WHERE clienteId = ? AND produtoId = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$clienteId, $produtoId]);

    if ($stmt->rowCount() > 0) {

        // atualiza quantidade
        $sql = "UPDATE carrinho 
                SET quantidade = quantidade + 1 
                WHERE clienteId = ? AND produtoId = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$clienteId, $produtoId]);

    } else {

        // insere novo produto
        $sql = "INSERT INTO carrinho (clienteId, produtoId, quantidade, data_adicao)
                VALUES (?, ?, 1, CURDATE())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$clienteId, $produtoId]);
    }
}


$totalItensCarrinho = 0;


<<<<<<< HEAD
$produto = null;

if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    $sql = "SELECT * FROM produto WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    $produto = $stmt->fetch(PDO::FETCH_ASSOC);
}
=======
$id = intval($_GET['id']);

$sql = "SELECT * FROM produto WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$produto = $stmt->fetch(PDO::FETCH_ASSOC);
>>>>>>> 52c90b37ad1ce3dd43cf92e5d5f332b2a1d0e1bb

?>



<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produto</title>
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
        <img src="img/Logo/LogoV2BrancaTransparente.png" alt="Logo" style="max-height:100px" class="me-3">
      </a>
    </div>

    <!-- Barra de busca -->
<<<<<<< HEAD
    <!-- Barra de busca -->
    <form method="GET" action="resultadoBusca.php" class="d-flex flex-grow-1 mx-3">
      <input class="form-control me-2" type="search" name="busca" placeholder="Buscar Produto" aria-label="Buscar">

=======
    <form class="d-flex flex-grow-1 mx-3">
      <input class="form-control me-2" type="search" placeholder="Buscar Produto" aria-label="Buscar">
      <button class="btn btn-outline-light" type="submit">
        <i class="bi bi-search">Busca</i>
      </button>
>>>>>>> 52c90b37ad1ce3dd43cf92e5d5f332b2a1d0e1bb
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
<<<<<<< HEAD
            <li><a class="dropdown-item" href="produtosCategorias.php?categoria=3">Trufas</a></li>
            <li><a class="dropdown-item" href="produtosCategorias.php?categoria=1">Barras</a></li>
            <li><a class="dropdown-item" href="produtosCategorias.php?categoria=2">Caixas</a></li>
=======
            <li><a class="dropdown-item" href="#">Trufas</a></li>
            <li><a class="dropdown-item" href="#">Barras</a></li>
            <li><a class="dropdown-item" href="#">Caixas</a></li>
>>>>>>> 52c90b37ad1ce3dd43cf92e5d5f332b2a1d0e1bb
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
<<<<<<< HEAD
            <li><a class="dropdown-item" href="produtosCategorias.php?categoria=2">Caixas</a></li>
=======
            <li><a class="dropdown-item" href="#">Caixas</a></li>
>>>>>>> 52c90b37ad1ce3dd43cf92e5d5f332b2a1d0e1bb
            
            
        </ul>
        </div> <!--Final Presentes -->

        <!--Categoria PÁSCOA-->
        <div class="dropdown">
        <a class="btn_inferior dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Páscoa
        </a>
        
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Ovo de Páscoa</a></li>
<<<<<<< HEAD
            <li><a class="dropdown-item" href="produtosCategorias.php?categoria=4">Ovo de Páscoa Infantil</a></li>
=======
            <li><a class="dropdown-item" href="#">Ovo de Páscoa Infantil</a></li>
>>>>>>> 52c90b37ad1ce3dd43cf92e5d5f332b2a1d0e1bb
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

<div class="col-md-12 container-fluid row justify-content-center gap-4 mt-4"> <!-- COMEÇO DO CONTAINER -->
<article class="p-4 bg-white col-md-6">
    <div class="card mb-3 d-flex align-items-center">
        <!-- IMAGEM -->
        <img src= "img/<?php echo $produto['imagem']; ?>" width="50%">                    
    </div>
</article>
    <div class="card border-0 col-md-4 p-4">
        <h3 class="fw-bold"><?php echo $produto['nome']; ?></h3>
        <p><?php echo $produto['descricao']; ?></p>
        <h3>R$<?php echo $produto['preco']; ?></h3>       
        <button class="btn btn-success mt-4">Adicionar ao carrinho</button>
    </div>
</div> <!-- FINAL DO CONTAINER -->

<footer class="container-fluid p-0">

    <div class="footer-img d-flex justify-content-center align-items-center">
       <a href="faleConosco.php" class="btn btn-outline-chocolate">
            Fale Conosco
        </a>
    </div>

    <div class="bg-chocolate text-center py-2">
        <p class="mb-0">©2026 Todos os Direitos Reservados | Nobres Chocolate</p>
    </div>

</footer>


<!-- Bootstrap JS (inclui Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>