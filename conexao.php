<?php

$host = "sql213.infinityfree.com";
$usuario = "if0_41874268";
$senha = "uxb7W1MZxPawqY";
$banco = "if0_41874268_bd_produtos";

$conexao = new mysqli($host, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die("Erro de conexão: " . $conexao->connect_error);
}

$conexao->set_charset("utf8");

?>