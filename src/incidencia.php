<?php

$victima = "";
$agresor = "";
$fecha = "";
$descripcion = "";
$errores = [];

$victimas = [];

$fichero = fopen('../datos/victimas.csv', 'r');

while ($fila = fgetcsv($fichero, 0, ',', '"', '')) {
    $victimas[] = $fila;
}

fclose($fichero);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $victima = $_POST['victima'];
    $agresor = $_POST['agresor'];
    $fecha = $_POST['fecha'];
    $descripcion = $_POST['descripcion'];

    if(mb_strlen($descripcion) < 10)
        $errores['descripcion'] = "La descripción debe tener mínimo 10 caracteres";
    

    $hoy = date('Y-m-d');
    $fechaValida = DateTime::createFromFormat('Y-m-d', $fecha);

    if (!$fechaValida || $fechaValida->format('Y-m-d') !== $fecha)
        $errores['fecha'] = "La fecha no es válida";
    elseif ($fecha > $hoy) 
        $errores['fecha'] = "La fecha no puede ser futura a la de hoy";;
    

    if (empty($errores)) {
        $incidencia = [
            'victima' => $victima,
            'agresor' => $agresor,
            'fecha' => $fecha,
            'descripcion' => $descripcion
        ];

        $incidencias = json_decode(file_get_contents('../datos/incidencias.json'), true);

        $incidencias[] = $incidencia;

        file_put_contents('../datos/incidencias.json', json_encode($incidencias, JSON_PRETTY_PRINT));
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viogen - Registrar Incidencia</title>
</head>
<body>
    <h1>VIOGEN</h1>
    <nav> 
        <a href="index.php">Volver</a>
    </nav>

    <h2>Incidencia</h2>
    <form action="" method=post>
        <label>
            <select name="victima">
                <option value="">Seleccione una víctima</option>
                <?php foreach ($victimas as $fila) {
                    $nombreCompleto = $fila[0] . " " . $fila[1];
                ?>

                <option value="<?= htmlspecialchars($nombreCompleto) ?>"> <?= htmlspecialchars($nombreCompleto) ?> </option>

                <?php } ?>
            </select>
            <a href="victima.php">Nueva</a>
        </label>

        <br>

        <label>Nombre completo agresor:
            <input type=text name=agresor value="<?= htmlspecialchars($agresor) ?>">
        </label>

        <br>

        <label>Fecha:
            <input type=date name=fecha value="<?= htmlspecialchars($fecha) ?>">
        </label>
        <?php if (isset($errores['fecha'])) { ?>
        <p style="color: red;">
        <?= $errores['fecha'] ?>
        </p>
        <?php } ?>

        <br>

        <label>Descripción:
            <textarea name="descripcion"><?= htmlspecialchars($descripcion) ?></textarea>
        </label>
        <?php if (isset($errores['descripcion'])) { ?>
        <p style="color: red;">
        <?= $errores['descripcion'] ?>
        </p>
        <?php } ?>

        <br>

        <button type=submit>Registrar</button>
    </form>

    <br>

</body>
</html>