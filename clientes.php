<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="clientes.css">
    <title>INGRESAR REGISTRO A TABLA CLIENTES</title>
</head>
<body>
    <header>
    <nav>   
        <ul>
            <li><a href="INDES.php">INICIO</a></li>
            <li><a href="clientes.php">CLIENTES</a></li>
            <li><a href="productos.php">PRODUCTOS</a></li>
            <li><a href="ventas.php">VENTAS</a></li>
        </ul>
    </nav>

    <h1> <center>LA FAMRACIA DEL DOCTOR SIMI</center></h1>
    </header>
    <section>
        <h2>INGRESAR NUEVO CLIENTE</h2>
        <form action="" method="post">
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre_cliente" required placeholder="Ingrese el nombre...">
            <br><br>

            <label for="apellido">Apellido:</label>
            <input type="text" name="apellido_cliente" required placeholder="Ingrese el apellido...">
            <br><br>

            <label for="edad">Edad:</label>
            <input type="number" name="edad_cliente" required placeholder="Ingrese la edad...">
            <br><br>

            <label for="email">Email:</label>
            <input type="email" name="gmail_cliente" required placeholder="enriquxv@gmail.com">
            <br><br>

            <label for="telefono">Teléfono:</label>
            <input type="tel" name="tel_cliente" required placeholder="0000-0000">
            <br><br>

            <button type="submit" name="GUARDAR">GUARDAR CLIENTE</button>
        </form>
    </section>
</body>
</html>

<?php
include('conexion..php');

if (isset($_POST['GUARDAR'])) {
    $nombre_cliente = $_POST['nombre_cliente'];
    $apellido_cliente = $_POST['apellido_cliente'];
    $edad_cliente = $_POST['edad_cliente'];
    $gmail_cliente = $_POST['gmail_cliente'];
    $tel_cliente = $_POST['tel_cliente'];

    $sql = "INSERT INTO clientes (nombre_cliente, apellido_cliente, edad_cliente, gmail_cliente, tel_cliente) 
            VALUES ('$nombre_cliente', '$apellido_cliente', '$edad_cliente', '$gmail_cliente', '$tel_cliente')";
    
    if (mysqli_query($conexion, $sql)) {
        echo "Cliente registrado correctamente.";
    } else {
        echo "Error al registrar el cliente: " . mysqli_error($conexion);
    }
}
?>