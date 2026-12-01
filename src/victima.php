<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $telefono = $_POST['telefono'];

    $fichero = fopen('../datos/victimas.csv', 'a');

    $victima = [$nombre, $apellidos, $telefono];

    fputcsv($fichero, $victima, ',', '"', '');

    fclose($fichero);
    
    header('Location: ./incidencia.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viogen - Registrar víctima</title>
</head>
<body>
    <h1>VIOGEN</h1>
    <h2>Victima</h2>

    <form action="" method=post>
        <label> Nombre:
            <input type="text" name="nombre">
        </label>

        <br>

        <label> Apellidos:
            <input type="text" name="apellidos">
        </label>

        <br>

        <label> Teléfono:
            <input type="tel" name="telefono">
        </label>

        <br>

        <button type=submit>Registrar</button>
        <a href="incidencia.php">Cancelar</a>
    </form>
</body>
</html>