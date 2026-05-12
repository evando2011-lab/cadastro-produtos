<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}

include("conexao.php");

if(isset($_POST['salvar'])){

    $produto = $_POST['produto'];
    $marca = $_POST['marca'];
    $tipo = $_POST['tipo'];
    $unidade = $_POST['unidade'];
    $preco = $_POST['preco'];

    $sql = "INSERT INTO produtos
    (produto, marca, tipo, unidade, preco)

    VALUES

    ('$produto','$marca','$tipo','$unidade','$preco')";

    if($conexao->query($sql)){

        echo "<script>
                alert('Produto cadastrado com sucesso!');
              </script>";

    }else{

        echo "Erro: " . $conexao->error;

    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro de Produtos</title>

<style>
.topo{
    display:flex;
    justify-content:space-between;
    margin-bottom:20px;
}

.btn{
    background:#007bff;
    color:white;
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
}

.sair{
    background:#dc3545;
}
.topo{
    display:flex;
    justify-content:space-between;
    margin-bottom:20px;
}

.btn-consulta{
    background:#007bff;
    color:white;
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
}

.btn-sair{
    background:#dc3545;
    color:white;
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
}

.btn-consulta:hover{
    background:#0056b3;
}

.btn-sair:hover{
    background:#c82333;
}
body{
    font-family:Arial;
    background:#f4f4f4;
}

.container{
    width:500px;
    background:white;
    margin:40px auto;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h1{
    text-align:center;
}

label{
    display:block;
    margin-top:15px;
    font-weight:bold;
}

input, select{
    width:100%;
    padding:10px;
    margin-top:5px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    width:100%;
    background:#28a745;
    color:white;
    border:none;
    padding:12px;
    margin-top:20px;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#218838;
}

.voltar{
    display:block;
    text-align:center;
    margin-top:15px;
}

</style>

</head>
<body>

<div class="container">

<h1>Cadastro de Produtos</h1>
<div class="topo">

    <a href="consulta.php" class="btn">
        Consultar Produtos
    </a>

    <a href="logout.php" class="btn sair">
        Sair do Sistema
    </a>

</div><form method="POST">

<label>Produto</label>
<input type="text" name="produto" required value="">

<label>Marca</label>
<input type="text" name="marca" required value="">

<label>Tipo</label>
	<select name="tipo" required>

	    <option value="">Selecione</option>

	    <option value="Refrigerantes">Refrigerantes</option>

	    <option value="Bebidas">Bebidas</option>

	    <option value="Sucos">Sucos</option>

	    <option value="Água">Água</option>

	    <option value="Salgados">Salgados</option>

	    <option value="Porções">Porções</option>

	    <option value="Doces">Doces</option>

	    <option value="Cervejas">Cervejas</option>

	    <option value="Destilados">Destilados</option>

	    <option value="Energéticos">Energéticos</option>

	    <option value="Lanches">Lanches</option>

	    <option value="Outros">Outros</option>

</select>
</select>

<label>Unidade</label>
<input type="text" name="unidade" placeholder="Ex: UN, CX, LT" required value="">

<label>Preço</label>
<input type="number" step="0.01" name="preco" required value="">

<button type="submit" name="salvar">
    Salvar Produto
</button>

</form>

<a href="consulta.php" class="voltar">Voltar</a>

</div>

</a>

</body>
</html>