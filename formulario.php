<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Formulário de Pedido</title>

<style>

body{
    font-family:Arial;
    background:#0f172a;
    color:white;
    padding:40px;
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

input,
select{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    margin-top:5px;
    margin-bottom:20px;
}

button{
    background:#f97316;
    color:white;
    border:none;
    padding:14px 20px;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#ea580c;
}

.topo{
    background:#1e293b;
    padding:20px;
    border-radius:12px;
    text-align:center;
    margin-bottom:30px;
}

.topo h1{
    margin:0;
    font-size:38px;
}

.topo p{
    color:white;
    margin-top:10px;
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

<h2>Formulário de Pedido</h2>

<form method="POST" action="processa.php">

<label>Nome do cliente:</label>
<input type="text" name="nome" required>

<label>Email:</label>
<input type="email" name="email" required>

<label>Telefone:</label>
<input type="text" name="telefone" required>

<label>Produto:</label>

<select name="produto">

<option value="Filtro de Óleo">
Filtro de Óleo
</option>

<option value="Óleo Diesel 15W40">
Óleo Diesel 15W40
</option>

<option value="Pastilha de Freio">
Pastilha de Freio
</option>

</select>

<label>Quantidade:</label>

<input type="number" name="quantidade" required>

<button type="submit">
Gerar Pedido
</button>

</form>

</div>

</body>
</html>