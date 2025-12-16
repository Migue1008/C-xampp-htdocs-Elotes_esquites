<?php 

include ("conexion.php");

$Id=$_REQUEST['id_ingrediente'];
 
$query= "DELETE FROM ingredientes WHERE id_ingrediente='$Id'";

$resultado = $conexion-> query ($query);

if ($resultado){
	header ("location: Ingredientes.php");
}

else {
	echo "eliminacion no exitosa";
}