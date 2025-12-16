<?php
  
  include("conexion.php");
  $nombre_ingrediente = $_POST['nombre_ingrediente'];
  $cantidad = $_POST['cantidad'];
  $unidad = $_POST['unidad'];
  $costo_unitario = $_POST['costo_unitario'];

$sql = "INSERT INTO ingredientes(nombre_ingrediente, cantidad, unidad, costo_unitario) VALUES('$nombre_ingrediente' , '$cantidad', '$unidad','$costo_unitario')";

$resultado = $conexion-> query($sql);

if ($resultado){
    echo  '<script>alert("Ingrediente registrado correctamente");
    window.location.href  = "Ingredientes.php";
    </script>';

}else{
    echo '<script> alert("Error");
    window.location.href = "Registro_ingrediente.php";
    </script>';
}
?>