<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}

include("conexao.php");

$codigo = $_GET['codigo'];

$sql = "SELECT * FROM produtos WHERE codigo = '$codigo'";

$resultado = $conexao->query($sql);

$dados = $resultado->fetch_assoc();

if(isset($_POST['alterar'])){

    $produto = $_POST['produto'];
    $marca = $_POST['marca'];
    $tipo = $_POST['tipo'];
    $unidade = $_POST['unidade'];
    $preco = $_POST['preco'];

    $update = "UPDATE produtos SET

        produto = '$produto',
        marca = '$marca',
        tipo = '$tipo',
        unidade = '$unidade',
        preco = '$preco'

        WHERE codigo = '$codigo'
    ";

    if($conexao->query($update)){

        echo "<script>
                alert('Produto alterado com sucesso!');
                window.location='consulta.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">

<title>Alterar Produto</title>

<style>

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
}

input, select{
    width:100%;
    padding:10px;
    margin-top:10px;
}

button{
    width:100%;
    padding:12px;
    margin-top:20px;
    background:#28a745;
    color:white;
    border:none;
}

a{
    text-decoration:none;
}

</style>

</head>

<body>

<div class="container">

<h2>Alterar Produto</h2>

<form method="POST">

<input type="text"
       name="produto"
       value="<?php echo $dados['produto']; ?>"
       required>

<input type="text"
       name="marca"
       value="<?php echo $dados['marca']; ?>"
       required>

<select name="tipo" required>

<option value="<?php echo $dados['tipo']; ?>">
    <?php echo $dados['tipo']; ?>
</option>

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

<input type="text"
       name="unidade"
       value="<?php echo $dados['unidade']; ?>"
       required>

<input type="number"
       step="0.01"
       name="preco"
       value="<?php echo $dados['preco']; ?>"
       required>

<button type="submit" name="alterar">
    Salvar Alterações
</button>

</form>

<br>

<a href="consulta.php">
    Voltar
</a>

</div>

</body>
</html>