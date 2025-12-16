<?php
  
  include("conexion.php");
  $nombre = $_POST['nombre'];
  $precio = $_POST['precio'];
  $categoria = $_POST['categoria'];

$sql = "INSERT INTO productos(nombre, precio, categoria) VALUES('$nombre' , '$precio', '$categoria')";

$resultado = $conexion-> query($sql);

if ($resultado){
    echo  '<script>alert("Producto registrado correctamente");
    window.location.href  = "Productos.php";
    </script>';

}else{
    echo '<script> alert("Error");
    window.location.href = "Registro_producto.php";
    </script>';
}
?>