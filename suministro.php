<?php
    session_start();
    /**esencial para redirigir la pagina de login si no tenemos una sesion iniciada */
    if(!isset($_SESSION['usuario_id'])){
        header("Location: login.php");
        exit;
    }
    include_once "backend/conexion.php";
    $con = new conexion();
    $db= $con->getConexion();
    /*primero recogemos toda la informacion de categorias */
    $stmn = $db->prepare("SELECT * FROM productos");
    $stmn->execute();
    $categorias = $stmn->fetchAll(PDO::FETCH_ASSOC);
    $stmn = $db->prepare("SELECT CodCat,Nombre,Descripcion FROM categorias");
    $stmn->execute();
    $claves = $stmn->fetchAll(PDO::FETCH_ASSOC);
    $valores = [];
    /*este foreach es para recoger los valores que vamos a usar como la informacion del producto y sus categorias con sus descripciones */
    foreach($claves as $clave){
        foreach($categorias as $categoria){
            if($clave["CodCat"]===$categoria["Categoria"]){
                $llave = $clave["Nombre"];
                if(!isset($valores[$llave]["categoria_desc"])){
                    $valores[$llave]["categoria_desc"]=$clave["Descripcion"];
                }
                $valores[$llave]["productos"][]= [ 
                    "id"=>$categoria["CodProd"],
                    "nombre"=>$categoria["Nombre"],
                    "desc_prod"=>$categoria["Descripcion"],
                    "peso"=>$categoria["Peso"],
                    "stock"=>$categoria["Stock"]
                ];
            }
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
    $contador=0;
    foreach($valores as $categoria=>$datos){
        echo "<h1>".$categoria."</h1>";
        echo "<p>".$datos["categoria_desc"]."</p>";
        echo '<form action="pedidos.php" method="get">';
        echo"   
        <table>
        <thead>
            <tr>
                <td><strong>Nombre</strong></td>
                <td><strong>Descripcion</strong></td>
                <td><strong>Peso</strong></td>
                <td><strong>Stock</strong></td>
                <td><strong>Comprar</strong></td>
            </tr>
        </thead>";
        foreach($datos["productos"] as $dato=>$info){
            echo "<tr>";
            echo "<td>".$info["nombre"]."</td>";
            echo "<td>".$info["desc_prod"]."</td>";
            echo "<td>".$info["peso"]."</td>";
            echo "<td>".$info["stock"]."</td>";
            echo '<td>'
                .'<input type="hidden" name="producto_codigo['.$contador.']" value="'.htmlspecialchars($info["id"]).'">'
                .'<input type="number" id="cantidad" name="cantidad['.$contador.']" min="1" max="'
                .intval($info["stock"]).'"name="cantidad" ><input type="submit" value="Comprar">'
                .'</td>';
            echo "</tr>";
            $contador++;
        }
        echo "</table>";
        echo '</form>';
    }
    ?>
 
</body>
</html>