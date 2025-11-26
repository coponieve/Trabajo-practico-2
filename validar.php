<?php
    session_start();
        /**esencial para redirigir la pagina de login si no tenemos una sesion iniciada */
    if(!isset($_SESSION['usuario_id'])){
        header("Location: login.php");
        exit;
    }
    include_once "backend/conexion.php";
    $con = new conexion();
    $db = $con->getConexion();
    /**
     * insertamos en la tabla pedidos
     */
    $query= $db->prepare("INSERT INTO pedidos(Fecha,Enviado,Ferreteria) values(NOW(),?,?)");
    $query->execute([0,$_SESSION["usuario_id"]]);
    $ultId=$db->lastInsertId();
    /**preparo la sentencia para actualizar e insertar el datalle*/
    $actualizar= $db->prepare("UPDATE productos SET Stock = Stock - ? WHERE CodProd = ?");
    $insertar= $db->prepare("INSERT INTO pedidosproductos(Pedido,Producto,Unidades) values(?,?,?)");
    /**insertamos en la tabla pedidosproductos y actualizamos el stock*/
    foreach($_SESSION["pedido"] as $item){
        $insertar->execute([$ultId,$item["id"],$item["cantidad"]]);

        $actualizar->execute([$item["cantidad"],$item["id"]]);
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
            <li><a href="mantenimiento.php">mantenimiento</a></li>
            <li><a href="suministro.php">Suministros</a></li>
            <li><a href="pedidos.php">Pedidos</a></li>
        </ul>
    </nav>
    <hr>
    <?php
        if(isset($_SESSION["pedido"]) && count($_SESSION['pedido'])>0){
            echo "<h1>Pedido Realizado con exito</h1>";
            echo "<hr>";
            echo "<h2>Detalle del pedido".$ultId."</h2>";
            echo "<hr>";
            echo "<table>";
            /*primera fila de la tabla */
            echo "<tr><td><strong>Nombre</strong></td><td><strong>Descripcion</strong></td><td><strong>Peso</strong></td><td><strong>unidades</strong></td></tr>";
            foreach($_SESSION['pedido'] as $item){
                /*$producto= $con->SeleccionarUno("SELECT * FROM productos WHERE CodProd= ?",[$item["id"]]);*/
                /*if($producto){*/
                    echo "<tr>";
                    echo '<td>'.htmlspecialchars($item['nombre']).'</td>';
                    echo '<td>'.$item['descripcion'].'</td>';
                    echo '<td>'.$item['peso'].'</td>';
                    echo '<td>'.$item['cantidad'].'</td>';
            }
            echo "</table>";
        }
        unset($_SESSION["pedido"]);
    ?>
</body>
</html>