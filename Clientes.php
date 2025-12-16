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
<script type ="text/javascript" src = "script_clientes.js"></script>


<link rel="stylesheet" href="CSS/Clientes.css">


<title>Clientes</title>
</head>
<body>
<nav>
  <p>Bienvenido</p>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Clientes</title>
    </head>
    <body>
        
    </body>
    </html>
    <a href="Inicio.php">Ir al inicio</a>
    <a href="Empleados.php">Ir a empleados</a>
    <a href="Productos.php">Ir a productos</a>
    <a href="Ingredinetes.php">Ver los ingredientes disponibles</a>
    <a href="Ventas.php">Ver las ventas del dia</a>
    <a href="Registro_clientes.php">Agregar Clientes</a>
</nav>

<h1>Clientes</h1>

<div class=table>
    <table id ="tabla" border="1">
        <thead>
            <tr>
                <th colspan ="5"> Clientes</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>Id del cliente</th>
                <th>Nombre</th>
                <th>Telefono</th>
                <th>Modificar</th>
                <th>Eliminar</th>
            </tr>

            <?php
            include ("conexion.php");
            $query = "SELECT * FROM clientes";
            $resultado = $conexion -> query($query);
            while ($row = $resultado -> fetch_assoc()){
  
            
            ?>
            <tr>
                <td> <?php echo $row ['id_cliente'];?> </td>
                <td> <?php echo $row ['nombre'];?> </td>
                <td> <?php echo $row ['telefono'];?> </td>
            
                <td><a  href="Modificar_clientes.php?id_cliente=<?php echo $row['id_cliente'];?>" class="mod" >Modificar</a></td>
                <td><a href="#" onclick="confirmar_eliminar(<?php echo $row['id_cliente'];?>)" class="mod">Eliminar</a></td>


           

            </tr>
<?php
            }
        ?>
       </tbody>  
    </table> 
</div>
</body>