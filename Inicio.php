<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu lateral</title>
    <link rel="stylesheet" href="menu.css">
</head>
<body>

<link rel="stylesheet" href="CSS/menu.css">
<nav>
    <a href="Clientes.php">Ir a clientes</a>
    <a href="Empleados.php">Ir a empleados</a>
    <a href="Ingredientes.php">Ir a ingredientes</a>
    <a href="Productos.php">Ir a productos</a> 
    <a href="Ventas.php">Ir a ventas</a>
</nav>

<div class="slider">
   <div class="slides">
   <input type="radio" name="radio-btn" id = "radio1" checked>
   <input type="radio" name="radio-btn" id = "radio2">
   <input type="radio" name="radio-btn" id = "radio3"> 

  <div class = "slide first"> 
    <img src="Multimedia/elote1.jpg" alt="Imagen 1">
  </div>

<div class = "slide">
    <img src = "Multimedia/elote2.jpg" alt="Imagen 2">
     </div>

<div class = "slide">
    <img src ="Multimedia/elote3.jpg" alt="Imagen 3">
</div>

    <div class="navigation-auto">
        <div class="auto-btn1"></div>
        <div class="auto-btn2"></div>
        <div class="auto-btn3"></div>
</div>
  </div>
       <div class="navigation-manual">
         <label for="radio1" class="manual-btn"></label>
         <label for="radio2" class="manual-btn"></label>
         <label for="radio3" class="manual-btn"></label>
       </div>

</div>