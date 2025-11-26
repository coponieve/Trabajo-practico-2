<?php
    session_start();
    /**esencial para redirigir la pagina de login si no tenemos una sesion iniciada */
    if(!isset($_SESSION['usuario_id'])){
        header("Location: login.php");
        exit;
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
<body>
    <nav class="navegacion">
        <ul>
            <li><?php echo htmlspecialchars($_SESSION["usuario_email"])?></li>
            <li><a href="logout.php">cerrar sesion</a></li>
            <li><a href="manteminiento.php">mantenimiento</a></li>
            <li><a href="suministro.php">Suministros</a></li>
            <li><a href="pedidos.php">Pedidos</a></li>
        </ul>
    </nav>
    <hr>
    <h1>Modulo de Mantenimiento</h1>
    <table>
        <tr>
            <td><strong><a href="disponible.php">1.-Categorias</a></strong></td>
        </tr>
        <tr>
            <td><strong><a href="disponible.php">2.-Productos</a></strong></td>
        </tr>
    </table>
</body>
</html>