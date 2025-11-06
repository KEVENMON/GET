<?php
// Verificamos si se recibieron datos por GET
if ($_SERVER["REQUEST_METHOD"] == "GET" && !empty($_GET)) {

    // Captura de los datos
    $nombre = htmlspecialchars($_GET['nombre']);
    $descripcion = htmlspecialchars($_GET['descripcion']);
    $provincia = htmlspecialchars($_GET['provincia']);
    $tipo_turismo = htmlspecialchars($_GET['tipo_turismo']);
    $correo = htmlspecialchars($_GET['correo']);
    $fecha = htmlspecialchars($_GET['fecha']);

    // Servicios seleccionados (puede venir como string o arreglo)
    $servicios = isset($_GET['servicios']) ? $_GET['servicios'] : "No seleccionados";
} else {
    // Si no hay datos, redirigir al formulario
    header("Location: index.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos del Sitio Turístico Registrado</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f7fa;
            margin: 40px;
        }

        h1 {
            text-align: center;
            color: #004d66;
        }

        table {
            width: 80%;SS
            margin: 30px auto;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 18px;
            text-align: left;
            border-bottom: 1px solid #ccc;
        }

        th {
            background-color: #004d66;
            color: white;
        }

        tr:hover {
            background-color: #e6f3f7;
        }

        .boton-volver {
            display: block;
            width: fit-content;
            margin: 30px auto;
            padding: 10px 18px;
            background-color: #004d66;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .boton-volver:hover {
            background-color: #007a99;
        }
    </style>
</head>
<body>

    <h1>Datos Ingresados del Sitio Turístico</h1>

    <table>
        <tr>
            <th>Campo</th>
            <th>Información</th>
        </tr>
        <tr>
            <td><strong>Nombre del sitio</strong></td>
            <td><?= $nombre ?></td>
        </tr>
        <tr>
            <td><strong>Descripción</strong></td>
            <td><?= nl2br($descripcion) ?></td>
        </tr>
        <tr>
            <td><strong>Provincia</strong></td>
            <td><?= $provincia ?></td>
        </tr>
        <tr>
            <td><strong>Tipo de turismo</strong></td>
            <td><?= $tipo_turismo ?></td>
        </tr>
        <tr>
            <td><strong>Servicios disponibles</strong></td>
            <td>
                <?php 
                    if (is_array($servicios)) {
                        echo implode(", ", $servicios);
                    } else {
                        echo $servicios;
                    }
                ?>
            </td>
        </tr>
        <tr>
            <td><strong>Correo de contacto</strong></td>
            <td><?= $correo ?></td>
        </tr>
        <tr>
            <td><strong>Fecha de registro</strong></td>
            <td><?= $fecha ?></td>
        </tr>
    </table>

    <a href="index.html" class="boton-volver">Regresar</a>

</body>
</html>