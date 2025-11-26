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

    /**inicia el carrito si no existe */
    if(!isset($_SESSION['pedido'])){
        $_SESSION["pedido"]=[];
    }

    if(isset($_GET["producto_codigo"]) && isset($_GET["cantidad"])){
        $ides = $_GET["producto_codigo"];
        $cantidades = $_GET["cantidad"];
        if(is_array($ides) && is_array($cantidades) && count($ides)=== count($cantidades)){
            foreach($ides as $i =>$id){
                
                if(!isset($cantidades[$i]))continue;

                $cantidad=$_GET['cantidad'][$i];
            if($cantidad<=0) continue; //Esto es para evitar cantidades negativas o 0
            
            $producto = $con->SeleccionarUno("SELECT * FROM productos WHERE CodProd = ?",[$id]);
            if($producto){
                $buscar = false;
                foreach($_SESSION['pedido'] as &$p){
                    if(intval($p["id"])==$id){
                        $p["cantidad"]+=$cantidad;
                        $buscar=true;
                        break;
                    }
                }
                unset($p);
                if(!$buscar){
                    $_SESSION["pedido"][]=[
                        "id"=>$producto["CodProd"],
                        "nombre"=>$producto["Nombre"],
                        "cantidad"=>$cantidad,
                        "peso"=>$producto["Peso"],
                        "descripcion"=>$producto["Descripcion"]
                    ];
                }
            }
        }
    }
    }
    /**esta parte sera encargada de controlar lo que eliminamos de nuestro pedido */
    if(isset($_GET["id_eliminar"]) && isset($_GET["cantidad_eliminar"])){
        $id = intval($_GET["id_eliminar"]);
        $canEli= intval($_GET['cantidad_eliminar']);
        if($canEli>0){

        foreach($_SESSION["pedido"] as $i=> &$producto){
            if(intval($producto["id"])==$id){
                $producto["cantidad"]-=$canEli;

                if($producto["cantidad"]<=0){
                    unset($_SESSION['pedido'][$i]);
                }
                break;
            }
            
        }
            unset($producto);
            $_SESSION["pedido"]=array_values($_SESSION["pedido"]);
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
        if(isset($_SESSION["pedido"]) && count($_SESSION['pedido'])>0){
            echo "<h1>Pedido de compra</h1>";
            echo "<table>";
            /*primera fila de la tabla */
            echo "<tr><td>Nombre</td><td>Descripcion</td><td>Peso</td><td>unidades</td><td>eliminar</td></tr>";
            foreach($_SESSION['pedido'] as $item){
                /*$producto= $con->SeleccionarUno("SELECT * FROM productos WHERE CodProd= ?",[$item["id"]]);*/
                /*if($producto){*/
                    echo "<tr>";
                    echo '<td>'.htmlspecialchars($item['nombre']).'</td>';
                    echo '<td>'.$item['descripcion'].'</td>';
                    echo '<td>'.$item['peso'].'</td>';
                    echo '<td>'.$item['cantidad'].'</td>';
                    echo '<td>'.'<form method="get" action=""> <input type="number" name="cantidad_eliminar" max="'.$item["cantidad"].'">
                        <input type="hidden" name="id_eliminar" value="'.$item['id'].'">
                        <input type="submit" value="eliminar"></form></td>';
                    echo "</tr>";
            }
            echo "</table>";
            echo '<a href="validar.php">Validar pedido</a>';
        }else{
            echo "<h1>No hay productos seleccionados aun</h1>";
        }
    ?>
</body>
</html>