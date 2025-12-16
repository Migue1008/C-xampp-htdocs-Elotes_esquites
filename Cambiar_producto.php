<?php
include("conexion.php");
       $id = $_POST['id'];
       $nombre = $_POST['nombre'];
       $telefono = $_POST['precio'];
       $categoria = $_POST['categoria'];

       $sql = "UPDATE productos SET nombre= '$nombre', precio ='$precio', categoria ='$categoria'
       WHERE id_producto='$id'";

       if ($conexion->query($sql) === TRUE){
        echo '<script>alert("Datos actualizados correctamente");
        window.location.href = "Productos.php";
        </script>
        ';
       }else{
        echo '<script>alert("error al actualizar datos de clientes");
        window.location.href = "Modificar_productos.php"; 
        </script>
    
    
     ';    }