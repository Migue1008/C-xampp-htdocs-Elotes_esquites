<?php
include("conexion.php");

if(isset($_GET{'id_cliente'})){
    $id = $_GET['id_cliente'];

    $query = "SELECT * FROM clientes where id_cliente='$id'";
    $resultado = $conexion->query($query);

    if ($resultado->num_rows > 0){
        $row = $resultado->fetch_assoc();
    }else{
      echo "cliente no encontrado.";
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
     <title>Modificar clientes</title>
        <link rel="stylesheet" href="CSS/modificar.css">
</head>
<body>

    <h1>Modificar clientes</h1>
   <form action="Cambiar_clientes.php" method ="POST">
   <input type = "hidden" name  = "Id" value ="<?php echo $row['id_cliente']; ?>"> 

   <label for="nombre">Nombre:</label>
   <input type="text" Id="nombre" name="nombre" value="<?php echo $row['nombre'];?>" required>

   <label for="telefono">Telefono:</label>
   <input type="text" Id="telefono" name="telefono" value="<?php echo $row['telefono'];?>" required>

   <input type="submit" value="Guardar cambios"> 
</form>