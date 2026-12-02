<?php

//Cargar sesión
session_start();

// Inicializar variables
$victima = $_POST['victima'] ?? $_SESSION['seleccion']['victima'] ?? "";
$agresor = $_POST['agresor'] ?? $_SESSION['seleccion']['agresor'] ?? "";
$resumen = $_SESSION['resumen'] ?? null;

// Limpiar selección y resumen de sesión
unset($_SESSION['seleccion']);
unset($_SESSION['resumen']);

// Inicializar variables del formulario
$fecha = "";
$descripcion = "";
$errores = [];
$victimas = [];
$agresores = [];

// Leer víctimas
$fichero = fopen('../datos/victimas.csv', 'r');

while ($fila = fgetcsv($fichero, 0, ',', '"', '')) {
    if (count($fila) >= 3) {
        $victimas[] = $fila;
    }
}

fclose($fichero);

// Leer agresores
$fichero = fopen('../datos/agresores.txt', 'r');

while ($linea = fgets($fichero)) {
    $fila = explode('|', trim($linea), 3);

    if (count($fila) >= 3) {
        $agresores[] = $fila;
    }
}

fclose($fichero);

// Registrar incidencia
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'registrarIncidencia') {

    $victima = $_POST['victima'];
    $agresor = $_POST['agresor'];
    $fecha = $_POST['fecha'];
    $descripcion = $_POST['descripcion'];

    // Validar la descripción
    if (mb_strlen(trim($descripcion)) < 10)
        $errores['descripcion'] = "La descripción debe tener mínimo 10 caracteres";
    

    // Validar la fecha
    $hoy = date('Y-m-d');
    $fechaValida = DateTime::createFromFormat('Y-m-d', $fecha);

    if (!$fechaValida || $fechaValida->format('Y-m-d') !== $fecha) {
        $errores['fecha'] = "La fecha no es válida";
    } elseif ($fecha > $hoy) {
        $errores['fecha'] = "La fecha no puede ser futura";
    }

    // Si no hay errores, guardar la incidencia en el archivo JSON
    if (empty($errores)) {
        $incidencia = [
            'victima' => $victima,
            'agresor' => $agresor,
            'fecha' => $fecha,
            'descripcion' => $descripcion
        ];

        $incidencias = json_decode( file_get_contents('../datos/incidencias.json'), true) ?? [];

        $incidencias[] = $incidencia;

        $guardado = file_put_contents('../datos/incidencias.json', json_encode($incidencias, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // Redirigir a la misma página para mostrar el resumen de la incidencia registrada si se guardó correctamente, o mostrar un error si no se pudo guardar
        if ($guardado !== false) {
            $_SESSION['resumen'] = $incidencia;
            header('Location: incidencia.php');
            exit;
        } else {
            $errores['guardado'] = "No se pudo guardar la incidencia";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Vicente Ayuso Pino - vayusop01@educarex.es">
    <link rel="stylesheet" href="../css/estilo.css">
    <title>Viogen - Registrar Incidencia</title>
</head>
<body>
    <h1>VIOGEN</h1>

    <nav>
        <a href="index.php">Volver</a>
    </nav>

    <?php if ($resumen !== null) { ?>

        <h2>Incidencia registrada correctamente</h2>

        <p>Víctima: <?= htmlspecialchars($resumen['victima'] ?: 'Desconocida') ?></p>
        <p>Agresor: <?= htmlspecialchars($resumen['agresor'] ?: 'Desconocido') ?></p>
        <p>Fecha: <?= htmlspecialchars($resumen['fecha']) ?></p>
        <p>Descripción: <?= htmlspecialchars($resumen['descripcion']) ?></p>

        <a href="incidencia.php">Registrar nueva incidencia</a>

    <?php } else { ?>

    <h2>Incidencia</h2>

    <form action="" method="post">

        <label>Nombre completo víctima:
            <select name="victima">
                <option value="">Seleccione una víctima</option>

                <?php foreach ($victimas as $fila_victima) {
                    $nombreCompleto = $fila_victima[0] . " " . $fila_victima[1];
                ?>

                    <option value="<?= htmlspecialchars($nombreCompleto) ?>"
                        <?= $victima === $nombreCompleto ? 'selected' : '' ?>>
                        <?= htmlspecialchars($nombreCompleto) ?>
                    </option>

                <?php } ?>
            </select>

            <button type="submit" formaction="victima.php" name="accion" value="abrir" formnovalidate> Nueva </button>
        </label>

        <br>

        <label>Nombre completo agresor:
            <select name="agresor">
                <option value="">Seleccione un agresor</option>

                <?php foreach ($agresores as $fila_agresor) {
                    $nombreCompleto = $fila_agresor[0] . " " . $fila_agresor[1];
                ?>

                    <option value="<?= htmlspecialchars($nombreCompleto) ?>"
                        <?= $agresor === $nombreCompleto ? 'selected' : '' ?>>
                        <?= htmlspecialchars($nombreCompleto) ?>
                    </option>

                <?php } ?>
            </select>

            <button type="submit" formaction="agresor.php" name="accion" value="abrir" formnovalidate> Nuevo </button>
        </label>

        <br>

        <label>Fecha:
            <input type="date" name="fecha" value="<?= htmlspecialchars($fecha) ?>">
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
            <p style="color: red;"> <?= $errores['descripcion'] ?></p>
        <?php } ?>

        <br>

        <?php if (isset($errores['guardado'])) { ?>
            <p style="color: red;"> <?= $errores['guardado'] ?></p>
        <?php } ?>

        <button type="submit" name="accion" value="registrarIncidencia"> Registrar </button>
    </form>

    <?php } ?>

</body>
</html>