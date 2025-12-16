<?php
include("conexion.php");

if(isset($_GET{'id_empleado'})){
    $id = $_GET['id_empleado'];

    $query = "SELECT * FROM empleados where id_empleado='$id'";
    $resultado = $conexion->query($query);

    if ($resultado->num_rows > 0){
        $row = $resultado->fetch_assoc();
    }else{
      echo "Empleado no encontrado.";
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
     <title>Modificar Empleados</title>
        <link rel="stylesheet" href="CSS/modificar.css">
</head>
<body>

    <h1>Modificar Empleados</h1>
   <form action="Cambiar_empleado.php" method ="POST">
   <input type = "hidden" name  = "id" value ="<?php echo $row['id_empleado']; ?>"> 

   <label for="nombre">Nombre:</label>
   <input type="text" id="nombre" name="nombre" value="<?php echo $row['nombre'];?>" required>

   <label for="sueldo">Sueldo:</label>
   <input type="text" id="sueldo" name="sueldo" value="<?php echo $row['sueldo'];?>" required>

   <label for="fecha_ingreso">Fecha de ingreso:</label>
   <input type="text" id="fecha_ingreso" name="fecha_ingreso" value="<?php echo $row['fecha_ingreso'];?>" required>

   <input type="submit" value="Guardar cambios"> 
</form>