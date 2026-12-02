<?php
// Abrimos el archivo incidencias.json y lo decodificamos en un array asociativo
$incidencias = json_decode(file_get_contents('../datos/incidencias.json'), true) ?? [];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Vicente Ayuso Pino - vayusop01@educarex.es">
    <link rel="stylesheet" href="../css/estilo.css">
    <title>Viogen - Listado de Incidencias</title>
</head>
<body>
    <h1>VIOGEN</h1>

    <nav>
        <a href="index.php">Volver</a>
    </nav>

    <h2>Listado de Incidencias</h2>

    <table border="1">
        <thead>
            <tr>
                <th>Nombre completo víctima</th>
                <th>Nombre completo agresor</th>
                <th>Fecha</th>
                <th>Descripción</th>
            </tr>
        </thead>

        <tbody>
            <?php 
            // Recorremos el array de incidencias y mostramos cada incidencia en una fila de la tabla
            foreach ($incidencias as $incidencia) {

                if (trim($incidencia['victima']) === '') {
                    $victima = 'Desconocida';
                } else {
                    $victima = htmlspecialchars($incidencia['victima']);
                }

                if (trim($incidencia['agresor']) === '') {
                    $agresor = 'Desconocido';
                } else {
                    $agresor = htmlspecialchars($incidencia['agresor']);
                }

            ?>

                <tr>
                    <td><?= $victima ?></td>
                    <td><?= $agresor ?></td>
                    <td><?= htmlspecialchars($incidencia['fecha']) ?></td>
                    <td><?= htmlspecialchars($incidencia['descripcion']) ?></td>
                </tr>

            <?php } ?>
        </tbody>
    </table>
</body>
</html>