<?php
include("conexion.php");
       $id = $_POST['id'];
       $nombre = $_POST['nombre'];
       $sueldo = $_POST['sueldo'];
       $fecha_ingreso = $_POST['fecha_ingreso'];

       $sql = "UPDATE empleados SET nombre= '$nombre', sueldo ='$sueldo', fecha_ingreso='$fecha_ingreso'
       WHERE id_empleado='$id'";

       if ($conexion->query($sql) === TRUE){
        echo '<script>alert("Datos actualizados correctamente");
        window.location.href = "Empleados.php";
        </script>
        ';
       }else{
        echo '<script>alert("error al actualizar datos de empleados");
        window.location.href = "Modificar_empleado.php"; 
        </script>
    
    
     ';    }