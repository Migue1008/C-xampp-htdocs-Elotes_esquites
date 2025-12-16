<?php 

include ("conexion.php");

$Id=$_REQUEST['id_venta'];
 
$query= "DELETE FROM ventas WHERE id_venta='$Id'";

$resultado = $conexion-> query ($query);

if ($resultado){
	header ("location: Ventas.php");
}

else {
	echo "eliminacion no exitosa";
}