<?php 

include ("conexion.php");

$Id=$_REQUEST['id_producto'];
 
$query= "DELETE FROM productos WHERE id_producto='$Id'";

$resultado = $conexion-> query ($query);

if ($resultado){
	header ("location: Productos.php");
}

else {
	echo "eliminacion no exitosa";
}