<?php
session_start();
require "conexao.php";

// =====================
// CAPTURA CATEGORIA
// =====================
$categoriaId = isset($_GET['categoria']) ? (int) $_GET['categoria'] : 0;

if ($categoriaId == 0) {
    header("Location: index.php");
    exit;
}

// =====================
// BUSCA NOME DA CATEGORIA
// =====================
$sql = "SELECT nome FROM categoria WHERE id = :id";
$stmtCat = $pdo->prepare($sql);
$stmtCat->bindValue(':id', $categoriaId, PDO::PARAM_INT);
$stmtCat->execute();
$categoria = $stmtCat->fetch(PDO::FETCH_ASSOC);

// =====================
// BUSCA PRODUTOS
// =====================
$sql = "SELECT * FROM produto 
        WHERE categoriaId = :categoria
        ORDER BY nome ASC";

$stmtProdutos = $pdo->prepare($sql);
$stmtProdutos->bindValue(':categoria', $categoriaId, PDO::PARAM_INT);
$stmtProdutos->execute();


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


// =====================
// TOTAL CARRINHO
// =====================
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
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos por Categoria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>

<body>

<!-- HEADER -->
<header class="bg-chocolate text-white">
  <div class="container d-flex align-items-center justify-content-between py-2">

    <!-- Logo -->
    <div class="d-flex align-items-center">
      <a href="index.php">
        <img src="img/Logo/LogoV2BrancaTransparente.png" alt="Logo" style="max-height:100px" class="me-3">
      </a>
    </div>

    <!-- BUSCA -->
    <form method="GET" action="resultadoBusca.php" class="d-flex mx-3 flex-grow-1">
        <input class="form-control me-2" type="search" name="busca" placeholder="Buscar Produto">
        <button class="btn btn-outline-light">Buscar</button>
    </form>

    <!-- AÇÕES -->
    <div class="d-flex align-items-center">

        <?php if(isset($_SESSION['id'])): ?>
            <a href="logout.php" class="btn btn-outline-light me-3">Sair</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-outline-light me-3">Entrar</a>
        <?php endif; ?>

        <a href="carrinho.php" class="position-relative btn btn-outline-light">
            Carrinho
            <span class="position-absolute top-0 start-100 translate-middle badge bg-danger">
                <?php echo $totalItensCarrinho; ?>
            </span>
        </a>

    </div>
  </div>
</header>

<!-- CONTEÚDO -->
<section class="container mt-4">

    <!-- TÍTULO -->
    <h4 class="fw-bold mb-4">
        Categoria: <?php echo $categoria['nome'] ?? 'Não encontrada'; ?>
    </h4>

    <div class="row gap-4 justify-content-center">

        <!-- SE NÃO TIVER PRODUTOS -->
        <?php if ($stmtProdutos->rowCount() == 0) { ?>
            <p>Nenhum produto encontrado nesta categoria.</p>
        <?php } ?>

        <!-- CARDS -->
        <?php while($produto = $stmtProdutos->fetch(PDO::FETCH_ASSOC)) { ?>

            <div class="card col-md-2 mb-4 gap-4 d-flex flex-column">

                <div class="p-2 text-center flex-grow-1">

                    <img src="img/<?php echo $produto['imagem']; ?>" width="50%">

                    <p class="mt-2"><?php echo $produto['nome']; ?></p>

                    <p class="fs-4 fw-bold">
                        R$<?php echo number_format($produto['preco'], 2, ',', '.'); ?>
                    </p>

                    <a href="produto.php?id=<?php echo $produto['id']; ?>">
                        Ver Detalhes
                    </a>

                </div>

                <div class="p-2 mt-auto">
                    <form method="POST">
                        <input type="hidden" name="produto_id" value="<?php echo $produto['id']; ?>">
                        <button class="btn btn-success w-100">Comprar</button>
                    </form>
                </div>

            </div>

        <?php } ?>

    </div>
</section>

<!-- FOOTER -->
<footer class="text-center mt-4">
    <p>©2026 Todos os direitos reservados</p>
</footer>

</body>
</html>