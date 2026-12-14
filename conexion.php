
<?php

$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$baseDatos = "promocion_automotriz";

try {

    $conexion = new PDO(
        "mysql:host=$servidor;dbname=$baseDatos;charset=utf8mb4",
        $usuario,
        $contrasena
    );

    $conexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch(PDOException $e) {

    die("Error de conexión: " . $e->getMessage());

}

?>
