<?php
 include('conexion..php');
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MI PRIMERA CONEXION A BASE DE DATOS</title>
    <link rel="stylesheet" href="DISEÑO.css">
</head>
<body>
    <h1>MI PRIMERA CONEXION A BASE DE DATOS</h1>
    <br>
    
    <div class="contenedor1">
        <h5>CONTENEDOR DIV 1</h5>
        <p>Estoy comezando a trabajar con mi primera conexion de base de datos</p>  
           ⏩estoy utilizando el editor de VCS
    </div>
        <br>

    <div class="contenedor2">
        <h5>CONTENEDOR DIV 2</h5>
        <p>Aprendere a utilizar formularios</p>
        <h6>⏩este es un input</h6>
        <input type="text" id="nombre-usuario" name="usuario" required placeholder="Ingrese su nombre">
    </div>
        <br> 

    <div class="contenedor3">
        <h5>CONTENEDOR DIV 3</h5>
        <p>Aprendere a utilizar formularios</p>
        <h6>⏩este es un button</h6>
        <button type="submit">Enviar</button>   
    </div>
    
    <h6>⏩Haz clic en el siguiente enlace para ir a la página de productos:</h6>
    <a href="productos.php">Ir a la página de productos...</a>
    <style>
        a {
            text-decoration: none;
            color: #f83838;
            font-size: 18px;
            transition: background-color 0.5s ease;
        }

        a:hover {
            box-shadow: 0 0 10px #f83838;
            color: #fff;
        }       
    </style>

</body>
</html>