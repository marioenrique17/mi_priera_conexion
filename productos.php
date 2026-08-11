<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GUARDAR REGISTROS</title>
    <link rel="stylesheet" href="DISEÑO_PRODUCT.css">
</head>
<body>
       <h2>AGREGAR PRODUCTO AL INVENTARIO DE FARMACIA</h2><br><br>

       <form action="productos.php" method="POST">
        <label>INGRESAR EL NOMBRE DEL PRODUCTO:</label> <br>
        <input type="text" name="nombre_product" required placeholder="Digita aqui..."><br><br>

        <label>INGRESAR LA CATEGORIA DEL PRODUCTO:</label><br>
        <input type="text" name="tipo_product" required placeholder="Categoría del producto"><br><br>

        <label>INGRESAR EL PRECIO DEL PRODUCTO:</label><br>
        <input type="number" name="precio_producto" step="0.01" required placeholder="Precio del producto"><br><br>

        <label>INGRESAR LA CANTIDAD DEL PRODUCTO:</label><br>
        <input type="number" name="cat_product" required placeholder="Cantidad del producto"><br><br>

        <button type="submit" name="GUARDAR">GUARDAR PRODUCTO</button>
       </form>
</body>
</html>

<?php
include('conexion..php');

if (isset($_POST['GUARDAR'])) {
    $nombre_product = $_POST['nombre_product'];
    $tipo_product = $_POST['tipo_product'];
    $precio_producto = $_POST['precio_producto'];
    $cat_product = $_POST['cat_product'];

    $sql = "INSERT INTO productos (nombre_product, tipo_product, precio_producto, cat_product) 
    VALUES ('$nombre_product', '$tipo_product', '$precio_producto', '$cat_product')";
    
     if (mysqli_query($conexion, $sql)) {
        echo "Producto guardado correctamente.";
    } else {
        echo "Error al guardar el producto: " . mysqli_error($conexion);
    }
   
}
?>