<?php

session_start();

$victima = $_POST['victima'] ?? "";
$agresor = $_POST['agresor'] ?? "";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'registrarVictima') {

    $nombre = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);
    $telefono = trim($_POST['telefono']);

    if ($nombre === "" || $apellidos === "") {
        $error = "Introduce el nombre y los apellidos";
    } else {
        $fichero = fopen('../datos/victimas.csv', 'a');

        if ($fichero !== false) {
            $datosVictima = [$nombre, $apellidos, $telefono];

            $guardado = fputcsv($fichero, $datosVictima, ',', '"', '');

            fclose($fichero);

            if ($guardado !== false) {
                $victima = $nombre . " " . $apellidos;

                $_SESSION['seleccion'] = [
                    'victima' => $victima,
                    'agresor' => $agresor
                ];

                header('Location: incidencia.php');
                exit;
            }
        }

        $error = "No se pudo guardar la víctima";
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
    <title>Viogen - Registrar víctima</title>
</head>
<body>
    <h1>VIOGEN</h1>
    <h2>Víctima</h2>

    <form action="" method="post">

        <input type="hidden" name="victima" value="<?= htmlspecialchars($victima) ?>">

        <input type="hidden" name="agresor" value="<?= htmlspecialchars($agresor) ?>">

        <label>Nombre:
            <input type="text" name="nombre" required>
        </label>

        <br>

        <label>Apellidos:
            <input type="text" name="apellidos" required>
        </label>

        <br>

        <label>Teléfono:
            <input type="tel" name="telefono">
        </label>

        <br>

        <?php if ($error !== "") { ?>
            <p style="color: red;"><?= $error ?></p>
        <?php } ?>

        <button type="submit" name="accion" value="registrarVictima"> Registrar </button>

        <button type="submit" formaction="incidencia.php" name="accion" value="cancelar" formnovalidate> Cancelar </button>

    </form>
</body>
</html>