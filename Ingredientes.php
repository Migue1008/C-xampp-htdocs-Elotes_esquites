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
<script type ="text/javascript" src = "script_ingredientes.js"></script>


<link rel="stylesheet" href="CSS/ingredientes.css">


<title>Ingredientes</title>
</head>
<body>
<nav>
  <p>Bienvenido</p>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ingredientes</title>
    </head>
    <body>
        
    </body>
    </html>
    <a href="Inicio.php">Ir al inicio</a>
    <a href="Clientes.php">Ir a clientes</a>
    <a href="Productos.php">Ir a productos</a>
    <a href="Empleados.php">Ir a empleados</a>
    <a href="Ventas.php">Ver las ventas del dia</a>
    <a href="Registro_ingredientes.php">registrar ingredientes</a>
</nav>

<h1>Ingredientes</h1>

<div class=table>
    <table id ="tabla" border="1">
        <thead>
            <tr>
                <th colspan ="7"> Ingredientes</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>Id</th>
                <th>Nombre del ingrediente</th>
                <th>Cantidad</th>
                <th>Unidad</th>
                <th>Costo</th>
                <th>Modificar</th>
                <th>Eliminar</th>
            </tr>

            <?php
            include ("conexion.php");
            $query = "SELECT * FROM ingredientes";
            $resultado = $conexion -> query($query);
            while ($row = $resultado -> fetch_assoc()){
  
            
            ?>
            <tr>
                <td> <?php echo $row ['id_ingrediente'];?> </td>
                <td> <?php echo $row ['nombre_ingrediente'];?> </td>
                <td> <?php echo $row ['cantidad'];?> </td>
                <td> <?php echo $row ['unidad'];?> </td>
                <td> <?php echo $row ['costo_unitario'];?> </td>
            
                <td><a  href="Modificar_ingredientes.php?id_ingrediente=<?php echo $row['id_ingrediente'];?>" class="mod" >Modificar</a></td>
                <td><a href="#" onclick="confirmar_eliminar(<?php echo $row['id_ingrediente'];?>)" class="mod">Eliminar</a></td>


           

            </tr>
<?php
            }
        ?>
       </tbody>  
    </table> 
</div>
</body>