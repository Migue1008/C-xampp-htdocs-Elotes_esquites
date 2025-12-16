<?php 

include ("conexion.php");

$Id=$_REQUEST['id_empleado'];
 
$query= "DELETE FROM empleados WHERE id_empleado='$Id'";

$resultado = $conexion-> query ($query);

if ($resultado){
	header ("location: Empleados.php");
}

else {
	echo "eliminacion no exitosa";
}