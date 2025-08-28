<html>
    <form action="" method="post">

        Nome<br>
        <input type="text" name="usuario" required><br><br>
        Senha<br>
        <input type="password" name="senha" required><br><br>

        <input type="submit" value="Enviar">
    </form>

    <?php
        session_start();

        if ($_POST) {
            $usuario = $_POST['usuario'];
            $senha = $_POST['senha'];

            if ($usuario === "rodrigo" && $senha === "123") {
                $_SESSION["statusConectado"] = true;
                $_SESSION["login"] = $usuario;
                header("Location: index.php");
                exit;
            } else {
                echo "<br>Usuário ou senha inválidos!";
                $_SESSION["statusConectado"] = false;
                $_SESSION["login"] = "";
            }
        }

        echo "<a href='index.php'><br><br>Voltar</a>";
    ?>
</html>
