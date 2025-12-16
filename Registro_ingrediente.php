<?php 
session_start(); 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>

    <style>
        body {
            background-image: url("Multimedia/ingredientes.jpg");
            background-position: center;
            background-size: cover;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }

        form {
            display: flex;
            flex-direction: column;
            text-align: center;
            align-items: center;
            justify-content: center;
            gap: 20px;
            width: 50%;
            margin: 0 auto;
        }

        input {
            width: 80%;
            padding: 20px;
            border-radius: 20px;
        }

        button {
            width: 50%;
            padding: 10px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 10px;
            border: solid 4px wheat;
        }

        h1 {
            font-size: 36px;
            color: #FF69B4;
            margin-bottom: 20px;
            text-align: center;
        }

        .enlace {
            text-align: center;
            margin-top: 20px;
        }

        .enlace a {
            color: #4CAF50;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <h1 style="text-align: center;">Registro de ingredientes</h1>

    <form action = "Registrar_ingrediente.php" method="post">
        <input type="text" name="nombre_ingrediente" placeholder="Nombre">
        <input type="text" name="cantidad" placeholder="Cantidad">
        <input type="text" name="unidad" placeholder="Unidad">
        <input type="text" name="costo_unitario" placeholder="Costo del ingrediente">
        <button type="submit" name="registrarme">Registrar ingrediente</button>
    </form>

</body>
</html>