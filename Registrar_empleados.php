<?php
  
  include("conexion.php");
  $nombre = $_POST['nombre'];
  $sueldo = $_POST['sueldo'];
  $fecha_ingreso = $_POST['fecha_ingreso'];

$sql = "INSERT INTO empleados(nombre, sueldo, fecha_ingreso) VALUES('$nombre' , '$sueldo', '$fecha_ingreso')";

$resultado = $conexion-> query($sql);

if ($resultado){
    echo  '<script>alert("Empleado registrado correctamente");
    window.location.href  = "Empleados.php";
    </script>';

}else{
    echo '<script> alert("Error");
    window.location.href = "Registro_empleado.php";
    </script>';
}
?>