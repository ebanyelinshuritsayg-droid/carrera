
<?php

require_once "conexion.php";

// Recibir los datos del formulario
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$mensaje = $_POST['mensaje'];

// Guardar los datos en MySQL
$sql = "INSERT INTO promocion_automotriz
(nombre, correo, telefono, mensaje)
VALUES (?, ?, ?, ?)";

$consulta = $conexion->prepare($sql);

$consulta->execute([
    $nombre,
    $correo,
    $telefono,
    $mensaje
]);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro exitoso</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eaf0f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .contenedor {
            background: white;
            width: 85%;
            max-width: 450px;
            padding: 35px;
            text-align: center;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .icono {
            background: #d8f3e3;
            color: #16834a;
            width: 75px;
            height: 75px;
            border-radius: 50%;
            font-size: 45px;
            line-height: 75px;
            margin: auto;
        }

        h1 {
            color: #115d3b;
            margin-top: 20px;
        }

        p {
            color: #555;
            line-height: 1.6;
        }

        .boton {
            display: inline-block;
             background-color: #115d3b;
            color: white;
            padding: 13px 25px;
            text-decoration: none;
            border-radius: 7px;
            margin-top: 15px;
            font-weight: bold;
        }

        .boton:hover {
            background-color: #115d3b;
        }

        footer {
            margin-top: 25px;
            color: #888;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <div class="contenedor">

        <div class="icono">✓</div>

        <h1>¡Registro exitoso!</h1>

        <p>
            Gracias por tu interés en la carrera de
            <strong>Mantenimiento Automotriz</strong>
            del CECyTEM Plantel Metepec.
        </p>

        <p>
            Tus datos se han guardado correctamente.
            ¡Esperamos que conozcas más sobre nuestra carrera!
        </p>

        <a href="index.php" class="boton">
            Regresar a la página
        </a>

        <footer>
            CECyTEM Plantel Metepec
            <br>
            Mantenimiento Automotriz
        </footer>

    </div>

</body>
</html>
