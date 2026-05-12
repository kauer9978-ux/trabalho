<?php
include("classes.php");

$cliente = new Cliente(1, "Kauê", "kaue@email.com", "(41) 99999-9999");

$categoria = new Categoria(1, "Lubrificação");

$produto1 = new Produto(1, "Filtro de Óleo", "Filtro de óleo para caminhão diesel", 75.00, 10, $categoria);
$produto2 = new Produto(2, "Óleo Diesel 15W40", "Óleo lubrificante para motor diesel", 180.00, 8, $categoria);

$categoria->adicionarProduto($produto1);
$categoria->adicionarProduto($produto2);

$item1 = new ItemPedido(1, $produto1, 2);
$item2 = new ItemPedido(2, $produto2, 1);

$pedido = new Pedido(1, date("d/m/Y"), "Pendente", $cliente);
$pedido->adicionarItem($item1);
$pedido->adicionarItem($item2);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Teste POO</title>
</head>
<body>

<h1>Teste das Classes</h1>

<h2>Cliente</h2>
<p>Nome: <?php echo $cliente->getNome(); ?></p>
<p>Email: <?php echo $cliente->getEmail(); ?></p>

<h2>Categoria</h2>
<p>Categoria: <?php echo $categoria->getNome(); ?></p>

<h2>Produtos da Categoria</h2>
<?php foreach($categoria->listarProdutos() as $produto){ ?>
    <p><?php echo $produto->getNome(); ?> - R$ <?php echo number_format($produto->getPreco(), 2, ',', '.'); ?></p>
<?php } ?>

<h2>Pedido</h2>
<p>Status: <?php echo $pedido->getStatus(); ?></p>

<h3>Itens do Pedido</h3>
<?php foreach($pedido->getItens() as $item){ ?>
    <p>
        <?php echo $item->getProduto()->getNome(); ?> -
        Quantidade: <?php echo $item->getQuantidade(); ?> -
        Subtotal: R$ <?php echo number_format($item->getSubtotal(), 2, ',', '.'); ?>
    </p>
<?php } ?>

<h2>Total: R$ <?php echo number_format($pedido->getTotal(), 2, ',', '.'); ?></h2>

</body>
</html>