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
<script type="text/javascript" src = "script_empleado.js" ></script>


<link rel="stylesheet" href="CSS/empleado.css">

<script> type ="text/javascript" src = "script_empleado.js"></script>
<title>Empleados</title>
</head>
<body>
<nav> 
    <p>Bienvenido</p>

    <a href="Inicio.php">Ir al inicio</a>
    <a href="Clientes.php">Ir a clientes</a>
    <a href="Productos.php">Ir a productos</a>
    <a href="Ingredientes.php">Ver los ingredientes disponibles</a>
    <a href="Ventas.php">Ver las ventas del dia</a>
    <a href="Registro_empleados.php">registrar empleado</a>
</nav>

<h1>Empleados</h1>

<div class=table>
    <table id ="tabla" border="1">
        <thead>
            <tr>
                <th colspan ="6"> Empleados</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Sueldo</th>
                <th>Fecha de ingreso</th>
                <th>MOdificar</th>
                <th>Eliminar</th> 
            </tr>

            <?php
            include ("conexion.php");
            $query = "SELECT * FROM empleados";
            $resultado = $conexion -> query($query);
            while ($row = $resultado -> fetch_assoc()){
  
            
            ?>
            <tr>
                <td> <?php echo $row ['id_empleado'];?> </td>
                <td> <?php echo $row ['nombre'];?> </td>
                <td> <?php echo $row ['sueldo'];?> </td>
                <td> <?php echo $row ['fecha_ingreso'];?> </td>
                <td><a href="Modificar_empleados.php?id_empleado=<?php echo $row['id_empleado'];?>" class="mod">Modificar</a></td>
                <td><a href="#" onclick="confirmar_eliminar(<?php echo $row['id_empleado'];?>)" class="mod">Eliminar</a></td>

            </tr>
<?php
            }
        ?>
       </tbody>  
    </table> 
</div>
</body>