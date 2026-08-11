<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INGRESAR REGISTROS A TABLA CLIENTES</title>
</head>
<body>
    <header>
        <h1 style="text-align: center;">FARMACIA SIMILARES</h1>
    </header>
    <nav>
        <a href="index.php">IR AL MENU PRINCIPAL</a><br><br>
        <a href="producto.php">AGREGAR PRODUCTO</a><br><br>
    </nav>

    <section style="text-align: center;">
        <!-- El form envuelve a todos los inputs y al botón -->
        <form action="" method="POST">
            <h2>AGREGAR CLIENTE</h2>

            <label>Ingresa nombre del cliente</label><br>
            <input type="text" name="nombre_cliente" required placeholder="Escriba aquí el nombre"><br><br>

            <label>Ingresa el apellido del cliente</label><br>
            <input type="text" name="apellido_cliente" required placeholder="Escriba aquí el apellido"><br><br>

            <label>Ingrese la fecha de nacimiento del cliente</label><br>
            <input type="date" name="fnaci_cliente" id="fnaci_cliente" required><br><br>

            <label>Ingrese el email del cliente</label><br>
            <input type="email" name="email_cliente" id="email_cliente" required placeholder="usuario@example.com"><br><br>

            <label>Ingrese el número telefónico del cliente</label><br>
            <input type="number" name="tel_cliente" id="tel_cliente" required placeholder="Digite el número aquí"><br><br>

            <button type="submit" name="enviar">ENVIAR</button>
        </form>
    </section>

    <footer style="text-align: center;">
        <h5>SOMOS TU MEJOR OPCION EN VENTA DE MEDICINA</h5>
        <h6>CONTACTANOS</h6>

        <a href="https://www.facebook.com/?locale=es_LA" target="_blank" rel="noopener">NUESTRA PAGINA DE FACEBOOK</a><br><br>
        <a href="https://www.instagram.com/" target="_blank" rel="noopener">NUESTRA PAGINA DE INSTAGRAM</a>
    </footer>
</body>
</html>

<?php
include 'conexion.php';

// Verificamos si la conexión existe y no falló
if (!$conexion) {
    die("Error de conexión a la base de datos: " . mysqli_connect_error());
}

if (isset($_POST['enviar'])){
    // Recibir los valores desde el formulario
    $nombre     = $_POST['nombre_cliente'];
    $apellido   = $_POST['apellido_cliente'];
    $nacimiento = $_POST['fnaci_cliente'];
    $correo     = $_POST['email_cliente'];
    $telefono   = $_POST['tel_cliente'];

    // Consulta SQL con concatenación limpia de variables
    $sql = "INSERT INTO clientes (nombre_cliente, apellido_cliente, fnaci_cliente, email_cliente, tel_cliente)
            VALUES (' $nombre', '$apellido', '$nacimiento', '$correo', '$telefono')";

    // Ejecutar la consulta y verificar la respuesta
    $query = mysqli_query($conexion, $sql);

}
?>