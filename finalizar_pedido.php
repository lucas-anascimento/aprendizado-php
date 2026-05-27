<?php

session_start();

require_once("conexao.php");

if (!isset($_SESSION["id"]))
{
    die("Usuário não está logado.");
}

$clienteId = $_SESSION["id"];

$statusId = 2;

$numeroPedido = rand(1000, 99999);

try
{
    $pdo->beginTransaction();

    $sqlCarrinho = "
        SELECT
            carrinho.produtoId,
            carrinho.quantidade,
            produto.preco

        FROM carrinho

        INNER JOIN produto
        ON carrinho.produtoId = produto.id

        WHERE carrinho.clienteId = :clienteId
    ";

    $stmtCarrinho = $pdo->prepare($sqlCarrinho);

    $stmtCarrinho->execute([
        ":clienteId" => $clienteId
    ]);

    $itensCarrinho = $stmtCarrinho->fetchAll(PDO::FETCH_ASSOC);

    if(count($itensCarrinho) <= 0)
    {
        die("Carrinho vazio.");
    }

    $total = 0;

    foreach($itensCarrinho as $item)
    {
        $total += $item["preco"] * $item["quantidade"];
    }

    $sqlPedido = "
        INSERT INTO pedido
        (
            numero_pedido,
            data_compra,
            clienteId,
            statusId,
            valor_total
        )

        VALUES
        (
            :numeroPedido,
            NOW(),
            :clienteId,
            :statusId,
            :valorTotal
        )
    ";

    $stmtPedido = $pdo->prepare($sqlPedido);

    $stmtPedido->execute([
        ":numeroPedido" => $numeroPedido,
        ":clienteId" => $clienteId,
        ":statusId" => $statusId,
        ":valorTotal" => $total
    ]);

    $pedidoId = $pdo->lastInsertId();

    foreach($itensCarrinho as $item)
    {
        $sqlItensPedido = "
            INSERT INTO itens_pedido
            (
                pedidoId,
                produtoId,
                quantidade,
                preco_unitario
            )

            VALUES
            (
                :pedidoId,
                :produtoId,
                :quantidade,
                :preco
            )
        ";

        $stmtItensPedido = $pdo->prepare($sqlItensPedido);

        $stmtItensPedido->execute([
            ":pedidoId" => $pedidoId,
            ":produtoId" => $item["produtoId"],
            ":quantidade" => $item["quantidade"],
            ":preco" => $item["preco"]
        ]);
    }

    $sqlLimparCarrinho = "
        DELETE FROM carrinho
        WHERE clienteId = :clienteId
    ";

    $stmtLimpar = $pdo->prepare($sqlLimparCarrinho);

    $stmtLimpar->execute([
        ":clienteId" => $clienteId
    ]);

    $pdo->commit();

    header("Location: pedidoSucesso.php?pedido=$numeroPedido");
    exit();
}
catch(Exception $e)
{
    $pdo->rollBack();

    echo "Erro ao finalizar pedido: " . $e->getMessage();
}

?>