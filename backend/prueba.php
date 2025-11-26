<?php
    include_once "conexion.php";
    $con = new conexion();
    $db = $con->getConexion();
    $stmn = $db->prepare("SELECT * FROM pedidos");
    $stmn->execute();
    $sentencia = $stmn->fetchAll(PDO::FETCH_ASSOC);
    
    $seleccionar= "SELECT * FROM pedidosproductos where Unidades = ?";
    $resultado =$con->Seleccionar($seleccionar,[1]);
    print_r($resultado);
    
?>