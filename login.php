<?php
    session_start();
    include_once "backend/conexion.php";
    /**
     * validacion del login:
     * - Recibe un email y password con GET
     * - Busca al usuario 
     * - En el caso de que sea correcto crea la sesion y redirige
     * - En el caso de que sea falso nos indicara que las credenciales estan mal 
     */
    if(isset($_GET["email"]) || isset($_GET["password"])){
        $con = new conexion();
        $db = $con->getConexion();

        $name=$_GET["email"];
        $password = $_GET["password"];
        $stmn =$db->prepare("SELECT * FROM ferreterias where Correo= :usuario");
        $stmn->bindParam(":usuario",$name);
        $stmn->execute();
        $usuario = $stmn->fetch(PDO::FETCH_ASSOC);
        /* verifica el usuario y la clave*/
        if($usuario && $password === $usuario["Clave"]){

            $_SESSION["usuario_id"]= $usuario["CodRes"];
            $_SESSION["usuario_name"]=$usuario["Nombre"];
            $_SESSION["usuario_email"]=$usuario["Correo"];
            header("Location:home.php");
            exit;
        }else{
            echo "Credenciales incorrectas";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login">
    <h1>acceso a la aplicacion</h1>
    <form action="#" method="get" class="formulario">
        <label for="email">Email:</label>
        <input type="text" id="email" name="email">
        <label for="password">Contraseña:</label>
        <input type="text" id="password" name="password">
        <input type="submit" value="entrar" class="enviar">
    </form>
</body>
</html>