
<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso no válido.");
}

$id_vehiculo = filter_input(INPUT_POST, "id_vehiculo", FILTER_VALIDATE_INT);

if (!$id_vehiculo || $id_vehiculo <= 0) {
    die("Error: vehículo no válido.");
}

$sql = "DELETE FROM vehiculos WHERE id_vehiculo = ?";

$consulta = $conexion->prepare($sql);
$consulta->bind_param("i", $id_vehiculo);

if ($consulta->execute() && $consulta->affected_rows === 1) {
    header("Location: historial.php");
    exit;
} else {
    echo "No se pudo eliminar el registro.";
}

$consulta->close();
$conexion->close();
?>
