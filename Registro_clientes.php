<?php 
session_start(); 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registro de clientes</title>

    <style>
        body {
            background-image: url("Multimedia/elote4.jpeg");
            background-position: center;
            background-size: cover;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }

        title{
            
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
            color: white;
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
    <h1 style="text-align: center;">Registro de clientes</h1>

    <form action = "Registrar_clientes.php" method="post">
        <input type="text" name="nombre" placeholder="Nombre">
        <input type="text" name="telefono" placeholder="Telefono">
        <button type="submit" name="registrarme">Registrar clientes</button>
    </form>

</body>
</html>