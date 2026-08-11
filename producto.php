<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>AGREGAR PRODUCTO AL INVENTARIO DE FARMACIA</h2>

    <form action="" method="post">
    <label>INGRESA EL NOMBRE DEL PRODUCTO</label><br>
    <input type="text" name="nombre_produc" required placeholder="DIGITA AQUI"><br>

    <label>INGRESA LA CATEGORIA DEL PRODUCTO</label><br>
    <input type="text" name="cat_produc" required placeholder="DIGITA AQUI"><br>

    <label>INGRESA EL PRECIO DEL PRODUCTO</label><br>
    <input type="number" name="precio_produc" step="0.01" required placeholder="DIGITA AQUI"><br>

    <button type="submit" name="guardar">Guardar Producto</button>
</form>
</body>
</html>
<?php
include 'conexion.php';

if (isset($_POST ['guardar'])){
    $nombre = $_POST ['nombre_produc'];
    $categoria = $_POST ['cat_produc'];
    $precio = $_POST ['precio_produc'];

    $sql = "INSERT INTO productoss (nombre_produc, cat_produc, precio_produc)
           VALUES ('$nombre', '$categoria','$precio')";
           
    mysqli_query($conexion, $sql);
}
?>