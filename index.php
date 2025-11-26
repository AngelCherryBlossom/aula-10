<?php
session_start();

if (!$_SESSION["logado"]) {
    header("Location: public/formLogin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início</title>
</head>
<body>
    <h2>Bem-vindo, Admin!</h2>
    <div class="container">
        <div class="link">
            <a href="public/formCadastro.php">Cadastrar Itens</a><br>
        </div>
        <div class="link">
            <a href="public/listar.php">Listar Itens</a><br>
        </div>
        <div class="link">
            <a href="public/logout.php">Sair</a>
        </div>
        <div class="link">
            <a href="public/formumu.php">Cadastrar Usuários</a> 
        </div>
    </div>
</body>
</html>

