<?php

include("conexao.php");

$filtro = isset($_GET['filtro']) ? $_GET['filtro'] : '';

if($filtro != ''){

    $sql = "SELECT * FROM produtos 
            WHERE tipo = '$filtro'
            ORDER BY codigo DESC";

}else{

    $sql = "SELECT * FROM produtos 
            ORDER BY codigo DESC";
}

$resultado = $conexao->query($sql);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">

<title>Consulta de Produtos</title>

<style>

body{
    font-family: Arial;
    background: #f4f4f4;
    margin:0;
    padding:20px;
}

.container{
    width:95%;
    margin:auto;
}

h1{
    text-align:center;
    color:#333;
}

.botao{
    display:inline-block;
    background:#28a745;
    color:white;
    padding:10px 20px;
    text-decoration:none;
    border-radius:5px;
    margin-bottom:20px;
}

.filtro{
    margin-bottom:20px;
}

select{
    padding:10px;
}

button{
    padding:10px 15px;
    background:#007bff;
    color:white;
    border:none;
    cursor:pointer;
    border-radius:5px;
}

button:hover{
    background:#0056b3;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

table th{
    background:#007bff;
    color:white;
    padding:12px;
}

table td{
    padding:10px;
    border:1px solid #ddd;
}

table tr:nth-child(even){
    background:#f9f9f9;
}

</style>

</head>

<body>

<div class="container">

<h1>Lista de Produtos</h1>

<a href="cadastro.php" class="botao">
    Cadastrar Produto
</a>

<form method="GET" class="filtro">

<select name="filtro">

    <option value="">Todos os Tipos</option>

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

<button type="submit">
    Filtrar
</button>

</form>

<table>

<tr>
    <th>Código</th>
    <th>Produto</th>
    <th>Marca</th>
    <th>Tipo</th>
    <th>Unidade</th>
    <th>Preço</th>
    <th>Ações</th>
</tr>

<?php while($dados = $resultado->fetch_assoc()) { ?>

<tr>

    <td><?php echo $dados['codigo']; ?></td>

    <td><?php echo $dados['produto']; ?></td>

    <td><?php echo $dados['marca']; ?></td>

    <td><?php echo $dados['tipo']; ?></td>

    <td><?php echo $dados['unidade']; ?></td>

    <td>
        R$ <?php echo number_format($dados['preco'],2,',','.'); ?>
    </td>

    <td>

        <a href="editar.php?codigo=<?php echo $dados['codigo']; ?>">
            Alterar
        </a>

        |

        <a href="excluir.php?codigo=<?php echo $dados['codigo']; ?>"
           onclick="return confirm('Deseja excluir este produto?')">
            Excluir
        </a>

    </td>

</tr>

<?php } ?>

</table>
</div>
<button onclick="history.back()" class="btn-voltar">
    ⬅ Voltar
</button>
<br>
<!-- FOOTER -->
<footer class="footer">
    © 2026 Bar do Doió
</footer>
</body>
</html>