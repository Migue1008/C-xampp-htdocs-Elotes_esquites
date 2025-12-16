<?php
include("conexion.php");

if(isset($_GET{'id_producto'})){
    $id = $_GET['id_producto'];

    $query = "SELECT * FROM productos where id_producto='$id'";
    $resultado = $conexion->query($query);

    if ($resultado->num_rows > 0){
        $row = $resultado->fetch_assoc();
    }else{
      echo "producto no encontrado.";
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
     <title>Modificar productos</title>
        <link rel="stylesheet" href="CSS/modificar.css">
</head>
<body>

    <h1>Modificar productos</h1>
   <form action="Cambiar_producto.php" method ="POST">
   <input type = "hidden" name  = "Id" value ="<?php echo $row['id_producto']; ?>"> 

   <label for="nombre">Nombre:</label>
   <input type="text" Id="nombre" name="nombre" value="<?php echo $row['nombre'];?>" required>

   <label for="precio">Precio:</label>
   <input type="text" Id="precio" name="precio" value="<?php echo $row['precio'];?>" required>

   <label for="categoria">Categoria:</label>
   <input type="text" Id="categoria" name="categoria" value="<?php echo $row['categoria'];?>" required>


   <input type="submit" value="Guardar cambios"> 
</form>