<?php
    session_start();
    include_once "backend/conexion.php";
    /**esencial para redirigir la pagina de login si no tenemos una sesion iniciada */
    if(!isset($_SESSION['usuario_id'])){
        header("Location: login.php");
        exit;
    }
    $con = new conexion();
    $db= $con->getConexion();
    $stmn = $db->prepare("SELECT * FROM categorias");
    $stmn->execute();
    $categorias = $stmn->fetchAll(PDO::FETCH_ASSOC);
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
            <li><a href="mantenimiento.php">mantenimiento</a></li>
            <li><a href="suministro.php">Suministros</a></li>
            <li><a href="pedidos.php">Pedidos</a></li>
        </ul>
    </nav>
    <hr>
    <h1>Suministro disponible por categorias</h1>
    <?php
        echo "<table>";
        foreach($categorias as $fila){
            echo '<tr><td>';
            echo htmlspecialchars($fila["Nombre"]);
            echo "</td></tr>";
        }
        echo "</table>";
        echo "Bienvenido,".htmlspecialchars($_SESSION["usuario_name"]);
    ?>
</body>
</html>