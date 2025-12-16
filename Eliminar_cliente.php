<?php 

include ("conexion.php");

$Id=$_REQUEST['id_cliente'];
 
$query= "DELETE FROM clientes WHERE id_cliente='$Id'";

$resultado = $conexion-> query ($query);

if ($resultado){
	header ("location: Clientes.php");
}

else {
	echo "eliminacion no exitosa";
}