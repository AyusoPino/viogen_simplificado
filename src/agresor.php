<?php

//Cargar sesión
session_start();

// Inicializar variables
$victima = $_POST['victima'] ?? "";
$agresor = $_POST['agresor'] ?? "";
$error = "";

// Registrar agresor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'registrarAgresor') {

    // Recoger los datos del formulario
    $nombre = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);
    $descripcion = trim($_POST['descripcion']);

    // Validar los campos del formulario
    if ($nombre === "" || $apellidos === "") {
        $error = "Introduce el nombre y los apellidos";
    } elseif (str_contains($nombre, '|') || str_contains($apellidos, '|')) {
        $error = "El nombre y los apellidos no pueden contener el separador |";
    } else {
        // Si no hay errores, guardar el agresor en el archivo de texto
        $fichero = fopen('../datos/agresores.txt', 'a');

        if ($fichero !== false) {
            $descripcion = str_replace(["\r", "\n"], " ", $descripcion);

            $datosAgresor = "\n" . $nombre . "|" . $apellidos . "|" . $descripcion . PHP_EOL;

            $guardado = fwrite($fichero, $datosAgresor);

            fclose($fichero);

            // Redirigir a la página de incidencia con los datos del agresor recién registrado
            if ($guardado !== false) {
                $agresor = $nombre . " " . $apellidos;

                $_SESSION['seleccion'] = [
                    'victima' => $victima,
                    'agresor' => $agresor
                ];

                header('Location: incidencia.php');
                exit;
            }
        }

        $error = "No se pudo guardar el agresor";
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
    <title>Viogen - Registrar agresor</title>
</head>
<body>
    <h1>VIOGEN</h1>
    <h2>Agresor</h2>

    <form action="" method="post">

        <input type="hidden" name="victima"
            value="<?= htmlspecialchars($victima) ?>">

        <input type="hidden" name="agresor"
            value="<?= htmlspecialchars($agresor) ?>">

        <label>Nombre:
            <input type="text" name="nombre" required>
        </label>

        <br>

        <label>Apellidos:
            <input type="text" name="apellidos" required>
        </label>

        <br>

        <label>Descripción:
            <textarea name="descripcion"></textarea>
        </label>

        <br>

        <?php if ($error !== "") { ?>
            <p style="color: red;"><?= $error ?></p>
        <?php } ?>

        <button type="submit" name="accion" value="registrarAgresor">
            Registrar
        </button>

        <button type="submit" formaction="incidencia.php" name="accion" value="cancelar" formnovalidate> Cancelar </button>

    </form>
</body>
</html>