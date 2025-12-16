<?php
session_start();
if (!isset($_SESSION['usuario'])){
    header("Location: index.php");
    exit();
}
?>
<head>
<meta charset="utf-8">
<meta name="viewport"
content="widht=device-width, initial-scale=1">
<script type ="text/javascript" src = "script_ventas.js"></script>


<link rel="stylesheet" href="CSS/Clientes.css">


<title>Ventas</title>
</head>
<body>
<nav>
  <p>Bienvenido</p>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ventas</title>
    </head>
    <body>
        
    </body>
    </html>
    <a href="Inicio.php">Ir al inicio</a>
    <a href="Empleados.php">Ir a empleados</a>
    <a href="Productos.php">Ir a productos</a>
    <a href="Ingredinetes.php">Ver los ingredientes disponibles</a>
    <a href="Clientes.php">Ir a clientes</a>
    <a href="Registro_ventas.php">Agregar ventas</a>
</nav>

<h1>Ventas</h1>

<div class=table>
    <table id ="tabla" border="1">
        <thead>
            <tr>
                <th colspan ="7"> Ventas</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>Id de la venta</th>
                <th>Id del cliente</th>
                <th>Id del empleado</th>
                <th>Fecha</th>
                <th>total</th>
                <th>Modificar</th>
                <th>Eliminar</th>
            </tr>

            <?php
            include ("conexion.php");
            $query = "SELECT * FROM ventas";
            $resultado = $conexion -> query($query);
            while ($row = $resultado -> fetch_assoc()){
  
            
            ?>
            <tr>
                <td> <?php echo $row ['id_venta'];?> </td>
                <td> <?php echo $row ['id_cliente'];?> </td>
                <td> <?php echo $row ['id_empleado'];?> </td>
                <td> <?php echo $row ['fecha_venta']?> </td>
                <td> <?php echo $row ['total']?> </td>
            
                <td><a  href="Modificar_ventas.php?id_venta=<?php echo $row['id_venta'];?>" class="mod" >Modificar</a></td>
                <td><a href="#" onclick="confirmar_eliminar(<?php echo $row['id_venta'];?>)" class="mod">Eliminar</a></td>


           

            </tr>
<?php
            }
        ?>
       </tbody>  
    </table> 
</div>
</body>