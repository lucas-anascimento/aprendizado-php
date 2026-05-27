<?php

session_start();

require_once("conexao.php");

$clienteId = $_SESSION["id"];

$sql = "
    SELECT
        pedido.id,
        pedido.numero_pedido,
        pedido.valor_total,
        cliente.nome AS cliente,
        status.status_do_pedido AS status

    FROM pedido

    INNER JOIN cliente
    ON pedido.clienteId = cliente.id

    INNER JOIN status
    ON pedido.statusId = status.id

    WHERE pedido.clienteId = :clienteId

    ORDER BY pedido.id DESC
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":clienteId" => $clienteId
]);

$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);



//Itens no carrinho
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

//Consulta dos dados do pedido para exibir na tabela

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
                    <?php if (isset($_SESSION['id'])): ?>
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
                    <?php if (isset($_SESSION["id"])): ?>
                        <p>Bem-vindo(a), <?php echo $_SESSION["nome"]; ?></p>
                        <p>|</p>
                        <a class="text-white text-decoration-none" href="ver_pedidos.php">
                            <p>Ver Pedidos</p>
                        </a>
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

    <div class="container-fluid"> <!-- Inicio do Container-fluid -->
        <div class="row">
            <aside class="col-lg-2 bg-white min-vh-100">
                <!-- Inicio da barra lateral |aqui será definido a largura para desktop ou mobile e cor -->
                <nav class="nav flex-column gap-1" aria-label="Menu principal"> <!-- Aqui é o inicio do menu -->
                    <img src="img/avatar.png" alt="Avatar" class="d-block mt-4 mx-auto" style="width:50%">
   
                    <a class="nav-link px-0" href="editar_dados.php">Dados Pessoais</a>
                    <a class="nav-link px-0" href="ver_pedidos.php">Meus Pedidos</a>
                    <a class="nav-link px-0" href="faleConosco.php">Fale Conosco</a>
                    <a class="nav-link px-0" href="logout.php">Sair</a>
                    <hr class="my-3">

                </nav> <!-- Aqui é o final do menu -->
            </aside> <!-- Final da Barra lateral -->
            <div class="col-lg-10 py-3"> <!-- Inicio do Conteúdo Principal Status da Entrega -->


                <div class="p-4 mt-3 border rounded-3 shadow-sm bg-white">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Pedido</th>
                                <th>Cliente</th>
                                <th>Valor</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>

                        <tbody>


                            <?php foreach ($pedidos as $pedido): ?>

                                <tr>

                                    <td>
                                        #<?php echo $pedido["numero_pedido"]; ?>
                                    </td>

                                    <td>
                                        <?php echo $pedido["cliente"]; ?>
                                    </td>

                                    <td>
                                        R$ <?php echo number_format($pedido["valor_total"], 2, ",", "."); ?>
                                    </td>

                                    <td>

                                        <?php
                                        $status = $pedido["status"];

                                        $classeBadge = "bg-secondary";

                                        if ($status == "Pendente") {
                                            $classeBadge = "bg-warning text-dark";
                                        } else if ($status == "Pago") {
                                            $classeBadge = "bg-success";
                                        } else if ($status == "Cancelado") {
                                            $classeBadge = "bg-danger";
                                        }
                                        ?>

                                        <span class="badge <?php echo $classeBadge; ?>">
                                            <?php echo $status; ?>
                                        </span>

                                    </td>

                                    <td>
                                       <button class="btn btn-sm btn-outline-chocolate">Detalhar</button>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>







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