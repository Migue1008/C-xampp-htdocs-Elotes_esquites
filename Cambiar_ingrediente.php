<?php
include("conexion.php");
       $id = $_POST['id'];
       $nombre_ingrediente = $_POST['nombre_ingrediente'];
       $cantidad = $_POST['cantidad'];
       $unidad = $_POST['unidad'];
       $costo_unitario = $_POST['costo_unitario'];

       $sql = "UPDATE ingredientes SET nombre_ingrediente = '$nombre_ingrediente', cantidad ='$cantidad', unidad ='$unidad', costo_unitario ='$costo_unitario'
       WHERE id_ingrediente='$id'";

       if ($conexion->query($sql) === TRUE){
        echo '<script>alert("Datos actualizados correctamente");
        window.location.href = "Ingredientes.php";
        </script>
        ';
       }else{
        echo '<script>alert("error al actualizar datos de empleados");
        window.location.href = "Modificar_ingredientes.php"; 
        </script>
    
    
     ';    }