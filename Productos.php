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
<script type="text/javascript" src = "script_productos.js" ></script>


<link rel="stylesheet" href="CSS/ingredinetes.css">

<script> type ="text/javascript" src = "script_productos.js"></script>
<title>Productos</title>
</head>
<body>
<nav> 
    <p>Bienvenido</p>

    <a href="Inicio.php">Ir al inicio</a>
    <a href="Clientes.php">Ir a clientes</a>
    <a href="Empleados.php">Ir a empleados</a>
    <a href="Ingredientes.php">Ver los ingredientes disponibles</a>
    <a href="Ventas.php">Ver las ventas del dia</a>
    <a href="Registro_productos.php">registrar producto</a>
</nav>

<h1>Producto</h1>

<div class=table>
    <table id ="tabla" border="1">
        <thead>
            <tr>
                <th colspan ="6"> Productos</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Categoria</th>
                <th>MOdificar</th>
                <th>Eliminar</th> 
            </tr>

            <?php
            include ("conexion.php");
            $query = "SELECT * FROM productos";
            $resultado = $conexion -> query($query);
            while ($row = $resultado -> fetch_assoc()){
  
            
            ?>
            <tr>
                <td> <?php echo $row ['id_producto'];?> </td>
                <td> <?php echo $row ['nombre'];?> </td>
                <td> <?php echo $row ['precio'];?> </td>
                <td> <?php echo $row ['categoria'];?> </td>
                <td><a href="Modificar_producto.php?id_producto=<?php echo $row['id_producto'];?>" class="mod">Modificar</a></td>
                <td><a href="#" onclick="confirmar_eliminar(<?php echo $row['id_producto'];?>)" class="mod">Eliminar</a></td>

            </tr>
<?php
            }
        ?>
       </tbody>  
    </table> 
</div>
</body>