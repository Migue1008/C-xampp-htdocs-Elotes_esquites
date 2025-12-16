<?php
include("conexion.php");

if(isset($_GET{'id_venta'})){
    $id = $_GET['id_venta'];

    $query = "SELECT * FROM ventas where id_venta='$id'";
    $resultado = $conexion->query($query);

    if ($resultado->num_rows > 0){
        $row = $resultado->fetch_assoc();
    }else{
      echo "venta no encontrado.";
      exit;
    }
}else{
    echo "ID no encontrado,";
    exit;
}
?>

<head>
     <meta charset="UFT-8">
     <meta name ="viewport" content="width=device-width, initial-scale=1.0">
     <title>Modificar ventas</title>
        <link rel="stylesheet" href="CSS/modificar.css">
</head>
<body>

    <h1>Modificar ventas</h1>
   <form action="Cambiar_venta.php" method ="POST">
   <input type = "hidden" name  = "Id" value ="<?php echo $row['id_venta']; ?>"> 

   <label for="id_cliente">cliente:</label>
   <input type="text" Id="id_cliente" name="id_cliente" value="<?php echo $row['id_cliente'];?>" required>

   <label for="id_empleado">Empleado:</label>
   <input type="text" Id="id_empleado" name="id_empleado" value="<?php echo $row['id_empleado'];?>" required>

   <label for="fecha_venta">Fecha:</label>
   <input type="text" Id="fecha_venta" name="fecha_venta" value="<?php echo $row['fecha_venta'];?>" required>

   <label for="total">Total:</label>
   <input type="text" Id="total" name="total" value="<?php echo $row['total'];?>" required>


   <input type="submit" value="Guardar cambios"> 
</form>