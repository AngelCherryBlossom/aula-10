<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de usuário</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="login">
    <h1>Página de Login</h1>

        <?php
            if (isset($_SESSION['error'])) {
                ?>
                    <p style="color:red"><?= $_SESSION['error'] ?></p>
                <?php
            }
            unset($_SESSION['error']);
        ?>
   
        <form action="formumuCadastro.php" method="post">
            <input type="text" name="nome" placeholder="Nome do Usuário"><br><br>
            <input type="text" name="username" placeholder="Usuário"><br><br>
            <input type="password" name="password" placeholder="Senha"><br><br>
            <input type="submit" value="Entrar" class="bt"><br><br><br>
            <p> </p><br><br>
        </form>
</div>

</body>
</html>