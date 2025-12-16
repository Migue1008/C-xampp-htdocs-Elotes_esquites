<?php
  
  include("conexion.php");
  $cliente = $_POST['id_cliente'];
  $empleado = $_POST['id_empleado'];
  $fecha_venta = $POST['fecha_venta'];
  $total = $_POST['total'];

$sql = "INSERT INTO ventas(id_cliente, id_empleado, fecha_venta, total) VALUES('$cliente' , '$empleado', '$fecha_venta, '$toatl)";

$resultado = $conexion-> query($sql);

if ($resultado){
    echo  '<script>alert("Cliente registrado correctamente");
    window.location.href  = "Ventas.php";
    </script>';

}else{
    echo '<script> alert("Error");
    window.location.href = "Registro_venta.php";
    </script>';
}
?>