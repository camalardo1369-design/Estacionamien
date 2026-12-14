
<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso no válido.");
}

$id_vehiculo = filter_input(INPUT_POST, "id_vehiculo", FILTER_VALIDATE_INT);

if (!$id_vehiculo || $id_vehiculo <= 0) {
    die("Error: vehículo no válido.");
}

$fecha_salida = date("Y-m-d");
$hora_salida = date("H:i:s");

$sql = "UPDATE vehiculos
        SET fecha_salida = ?,
            hora_salida = ?,
            estado = 'Finalizado'
        WHERE id_vehiculo = ?
        AND estado = 'Activo'";

$consulta = $conexion->prepare($sql);
$consulta->bind_param("ssi", $fecha_salida, $hora_salida, $id_vehiculo);

if ($consulta->execute() && $consulta->affected_rows === 1) {
    header("Location: inicio.php");
    exit;
} else {
    echo "No se pudo registrar la salida. Verifica que el vehículo siga activo.";
}

$consulta->close();
$conexion->close();
?>
