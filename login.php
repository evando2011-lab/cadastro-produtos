<?php
session_start();

include("conexao.php");

if(isset($_POST['entrar'])){

    $usuario = trim($_POST['usuario']);
    $senha   = trim($_POST['senha']);

    $sql = "SELECT * FROM usuarios
            WHERE usuario = '$usuario'
            AND senha = '$senha'";

    $resultado = $conexao->query($sql);

    if($resultado->num_rows > 0){

        $_SESSION['usuario'] = $usuario;

        header("Location: cadastro.php");
        exit;

    }else{

        $erro = "Usuário ou senha inválidos.";

    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">

<title>Login</title>

<style>

body{
    font-family: Arial;
    background: #f4f4f4;
}

.login{
    width:350px;
    background:white;
    margin:100px auto;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
}

input{
    width:100%;
    padding:10px;
    margin-top:10px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    width:100%;
    padding:12px;
    margin-top:15px;
    background:#007bff;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#0056b3;
}

.erro{
    color:red;
    text-align:center;
    margin-top:10px;
}

</style>

</head>

<body>

<div class="login">

<h2>Login do Sistema</h2>

<form method="POST">

<input type="text"
       name="usuario"
       placeholder="Usuário"
       required>

<input type="password"
       name="senha"
       placeholder="Senha"
       required>

<button type="submit" name="entrar">
    Entrar
</button>

</form>

<?php
if(isset($erro)){
    echo "<div class='erro'>$erro</div>";
}
?>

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