<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}

include("conexao.php");

$codigo = $_GET['codigo'];

$sql = "DELETE FROM produtos
        WHERE codigo = '$codigo'";

if($conexao->query($sql)){

    echo "<script>
            alert('Produto excluído com sucesso!');
            window.location='consulta.php';
          </script>";
}
?>