<?php
session_start();
require "conexao.php";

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
        <img src="img/Logo/LogoV2BrancaTransparente.png" alt="Logo" style="max-height:100px" class="me-3">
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
<<<<<<< HEAD
            <li><a class="dropdown-item" href="produtosCategorias.php?categoria=2">Cookies</a></li>
=======
            <li><a class="dropdown-item" href="#">Cookies</a></li>
>>>>>>> 52c90b37ad1ce3dd43cf92e5d5f332b2a1d0e1bb
            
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

<!--CARROSEL -->
<div class="d-flex justify-content-center">

    <div id="carouselExampleIndicators" class="carousel slide w-100" data-bs-ride="carousel">
    <!-- Indicadores -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
    </div>

    <!-- Slides -->
    <div class="carousel-inner">
        <div class="carousel-item active">
        <img src="img/Placeholder_1.png" class="d-block mx-auto w-100">
        
        </div>
        <div class="carousel-item">
        <img src="img/Placeholder_2.png" class="d-block mx-auto w-100">
        
        </div>
        <div class="carousel-item">
            <a class="dropdown-item" href="produtosCategorias.php?categoria=1"><img src="img/Placeholder_3.png" class="d-block mx-auto w-100" ></a>
        </div>
    </div>

    <!-- Controles -->
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
    </div>
</div>


<!-- Produtos -->
<!-- Section principal -->
 <section class="container"> 
    <div class="col-md-12 mt-4 mb-2 d-flex justify-content-between">
        <h2 class="fw-bold">Especial Dia das Mães</h2>
        <a href="resultadoBusca.php" class="">Ver mais</a>
    </div>

    <div class="row g-3">
    <!-- Começo do Card -->
        <?php while($produto = $stmtProdutos->fetch(PDO::FETCH_ASSOC))  { ?> 
        
        <div class="col-12 col-md-2"> <!-- Classe do Card | Colunas -->
            <div class="card h-100 d-flex flex-column"> <!-- Classe do Card | Define a altura -->
                <div class="p-2 text-center"> <!-- Centraliza os textos do card -->
                        <img src= "img/<?php echo $produto['imagem']; ?>" width="50%">
                        <div class="px-2"> <!-- Titulo do produto -->
                            <p class="mb-0"><?php echo $produto ['nome']; ?></p>
                        </div>
                </div>
                        <div class="mt-auto text-center p-2">
                            <p class="fs-4 fw-bold mb-1">R$<?php echo number_format($produto['preco'], 2, ',', '.'); ?></p> <!-- Preço do produto -->
                            <a href="produto.php?id=<?php echo $produto['id']; ?>" class="d-block mb-2">Ver Detalhes</a> <!-- Ver Detalhes -->
                            <form method="POST" action="">
                                <input type="hidden" name="produto_id" value="<?php echo $produto['id']; ?>">
                                <button type="submit" class="btn btn-success w-100">Comprar</button>
                            </form>  
                        </div>
                
            </div>
        </div>  <!-- Final da Classe Card -->
             
        <?php } ?>
    </div>
 </section> <!-- FINAL Section -->

<!-- Banners -->
<section class="container mt-4">
    <div class="row g-3">
        <!-- Banner 1 -->
            <div class="col-12 col-md-4 d-none d-md-flex col-img">
                <img src="img/DiaDasMaes.png" class="img-fluid" alt="">
            </div>
        <!-- Banner 2 -->
             <div class="col-12 col-md-4 d-none d-md-flex col-img">
                <img src="img/Namorados.png" class="img-fluid" alt="">
            </div>
        <!-- Banner 3 -->
             <div class="col-12 col-md-4 d-none d-md-flex col-img">
                <img src="img/OvosPascoa.png" class="img-fluid" alt="">
            </div>
    </div>
</section>

<!-- Produtos 2 -->
<!-- Section principal -->
 <section class="container"> 
    <div class="col-md-12 mt-4 mb-2 d-flex justify-content-between">
        <h2 class="fw-bold">Barras</h2>
        <a href="resultadoBusca.php" class="">Ver mais</a>
    </div>

    <div class="row g-3">
    <!-- Começo do Card -->
        <?php while($produto2 = $stmtVitrine2->fetch(PDO::FETCH_ASSOC))  { ?> 
        
        <div class="col-12 col-md-2"> <!-- Classe do Card | Colunas -->
            <div class="card h-100 d-flex flex-column"> <!-- Classe do Card | Define a altura -->
                <div class="p-2 text-center"> <!-- Centraliza os textos do card -->
                        <img src= "img/<?php echo $produto2['imagem']; ?>" width="50%">
                        <div class="px-2"> <!-- Titulo do produto -->
                            <p class="mb-0"><?php echo $produto2 ['nome']; ?></p>
                        </div>
                </div>
                        <div class="mt-auto text-center p-2">
                            <p class="fs-4 fw-bold mb-1">R$<?php echo number_format($produto2['preco'], 2, ',', '.'); ?></p> <!-- Preço do produto -->
                            <a href="produto.php?id=<?php echo $produto2['id']; ?>" class="d-block mb-2">Ver Detalhes</a> <!-- Ver Detalhes -->
                            <form method="POST" action="">
                                <input type="hidden" name="produto_id" value="<?php echo $produto2['id']; ?>">
                                <button type="submit" class="btn btn-success w-100">Comprar</button>
                            </form>  
                        </div>
                
            </div>
        </div>  <!-- Final da Classe Card -->
             
        <?php } ?>
    </div>
 </section> <!-- FINAL Section -->
    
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