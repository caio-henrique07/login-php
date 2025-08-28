<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
</head>
<body>    
    <?php
        session_start();
        if (isset($_SESSION['statusConectado']) and $_SESSION['statusConectado'] == true) {
            $usuario = $_SESSION['login'];
            echo "Olá $usuario! <br><br>
            <a href='produtos.php'>Produtos</a><br><br>
            <a href='login.php'>Usuarios</a><br><br>
            <a href='logout.php'>Sair</a>";
        } else {
            echo "Nao logado <br><br> 
            <a href='login.php'>Login</a>"; 
        }
    ?>
</body>
</html>
