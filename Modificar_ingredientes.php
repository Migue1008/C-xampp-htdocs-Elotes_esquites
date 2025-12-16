<?php
include("conexion.php");

if(isset($_GET{'id_ingrediente'})){
    $id = $_GET['id_ingrediente'];

    $query = "SELECT * FROM ingredientes where id_ingrediente='$id'";
    $resultado = $conexion->query($query);

    if ($resultado->num_rows > 0){
        $row = $resultado->fetch_assoc();
    }else{
      echo "Ingrediente no encontrado.";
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
     <title>Modificar Ingredientes</title>
        <link rel="stylesheet" href="CSS/modificar.css">
</head>
<body>

    <h1>Modificar Ingredientes</h1>
   <form action="Cambiar_ingrediente.php" method ="POST">
   <input type = "hidden" name  = "id" value ="<?php echo $row['id_ingrediente']; ?>"> 

   <label for="nombre_ingrediente">Ingrediente:</label>
   <input type="text" id="nombre_ingrediente" name="nombre_ingrediente" value="<?php echo $row['nombre_ingrediente'];?>" required>

   <label for="cantidad">Cantidad:</label>
   <input type="text" id="cantidad" name="cantidad" value="<?php echo $row['cantidad'];?>" required>

   <label for="unidad">Unidad:</label>
   <input type="text" id="unidad" name="unidad" value="<?php echo $row['unidad'];?>" required>
   
   <label for="costo_unitario">Unidad:</label>
   <input type="text" id="costo_unitario" name="costo_unitario" value="<?php echo $row['costo_unitario'];?>" required>


   <input type="submit" value="Guardar cambios"> 
</form>