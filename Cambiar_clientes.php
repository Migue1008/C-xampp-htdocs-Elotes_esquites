<?php
include("conexion.php");
       $id = $_POST['id'];
       $nombre = $_POST['nombre'];
       $telefono = $_POST['telefono'];

       $sql = "UPDATE clientes SET nombre= '$nombre', telefono ='$telefono'
       WHERE id_cliente='$id'";

       if ($conexion->query($sql) === TRUE){
        echo '<script>alert("Datos actualizados correctamente");
        window.location.href = "Clientes.php";
        </script>
        ';
       }else{
        echo '<script>alert("error al actualizar datos de clientes");
        window.location.href = "Modificar_clientes.php"; 
        </script>
    
    
     ';    }