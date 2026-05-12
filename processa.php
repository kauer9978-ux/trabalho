<?php
include("classes.php");

$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$produtoNome = $_POST['produto'];
$quantidade = $_POST['quantidade'];

$cliente = new Cliente(
    1,
    $nome,
    $email,
    $telefone
);

$categoria = new Categoria(
    1,
    "Peças para Caminhão"
);

if($produtoNome == "Filtro de Óleo"){

    $preco = 75;
    $descricao = "Filtro de óleo diesel";

}elseif($produtoNome == "Óleo Diesel 15W40"){

    $preco = 180;
    $descricao = "Óleo lubrificante";

}else{

    $preco = 190;
    $descricao = "Pastilha de freio";

}

$produto = new Produto(
    1,
    $produtoNome,
    $descricao,
    $preco,
    10,
    $categoria
);

$categoria->adicionarProduto($produto);

$item = new ItemPedido(
    1,
    $produto,
    $quantidade
);

$pedido = new Pedido(
    1,
    date("d/m/Y"),
    "Pendente",
    $cliente
);

$pedido->adicionarItem($item);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Pedido Gerado</title>

<style>

body{
    font-family: Arial;
    background:#0f172a;
    color:white;
    padding:40px;
}

.topo{
    background:#1e293b;
    padding:20px;
    border-radius:12px;
    text-align:center;
    margin-bottom:30px;
}

.topo h1{
    color:#f97316;
    margin:0;
    font-size:38px;
}

.topo p{
    color:white;
    margin-top:10px;
}

.box{
    background:#1e293b;
    padding:30px;
    border-radius:12px;
    max-width:700px;
    margin:auto;
}

h1{
    color:#f97316;
}

.item{
    background:#334155;
    padding:15px;
    border-radius:10px;
    margin-top:15px;
}

.total{
    font-size:24px;
    color:#22c55e;
    font-weight:bold;
}

a{
    display:inline-block;
    margin-top:20px;
    padding:12px 20px;
    background:#f97316;
    color:white;
    text-decoration:none;
    border-radius:8px;
}

</style>

</head>
<body>

<div class="topo">

<h1>
Sistema de Venda de Peças para Caminhão
</h1>

<p>
Projeto desenvolvido utilizando Programação Orientada a Objetos em PHP
</p>

</div>

<div class="box">

<h1>Pedido Gerado com Sucesso</h1>

<h2>Cliente</h2>

<p>
<strong>Nome:</strong>
<?php echo $pedido->getCliente()->getNome(); ?>
</p>

<p>
<strong>Email:</strong>
<?php echo $pedido->getCliente()->getEmail(); ?>
</p>

<p>
<strong>Telefone:</strong>
<?php echo $pedido->getCliente()->getTelefone(); ?>
</p>

<hr>

<h2>Itens do Pedido</h2>

<?php foreach($pedido->getItens() as $item){ ?>

<div class="item">

<p>
<strong>Produto:</strong>
<?php echo $item->getProduto()->getNome(); ?>
</p>

<p>
<strong>Categoria:</strong>
<?php echo $item->getProduto()->getCategoria()->getNome(); ?>
</p>

<p>
<strong>Quantidade:</strong>
<?php echo $item->getQuantidade(); ?>
</p>

<p>
<strong>Subtotal:</strong>
R$ <?php echo number_format($item->getSubtotal(),2,',','.'); ?>
</p>

</div>

<?php } ?>

<hr>

<p class="total">
Total do Pedido:
R$ <?php echo number_format($pedido->getTotal(),2,',','.'); ?>
</p>

<a href="formulario.php">
Voltar
</a>

</div>

</body>
</html>