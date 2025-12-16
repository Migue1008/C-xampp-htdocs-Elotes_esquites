<?php
  
  include("conexion.php");
  $nombre = $_POST['nombre'];
  $telefono = $_POST['telefono'];

$sql = "INSERT INTO clientes(nombre, telefono) VALUES('$nombre' , '$telefono')";

$resultado = $conexion-> query($sql);

if ($resultado){
    echo  '<script>alert("Cliente registrado correctamente");
    window.location.href  = "Clientes.php";
    </script>';

}else{
    echo '<script> alert("Error");
    window.location.href = "Registro_clientes.php";
    </script>';
}
?>