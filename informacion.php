
<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $placa = trim($_POST["placa"]);
    $id_tarifa = $_POST["id_tarifa"];
    $cajon = trim($_POST["cajon"]);
    $fecha_entrada = $_POST["fecha_entrada"];
    $hora_entrada = $_POST["hora_entrada"];

    if (
        empty($placa) || empty($id_tarifa) ||
        empty($cajon) || empty($fecha_entrada) ||
        empty($hora_entrada)
    ) {
        die("Error: completa todos los campos.");
    }

    // Revisar si la placa ya tiene un vehículo activo
    $consulta = $conexion->prepare(
        "SELECT id_vehiculo FROM vehiculos
         WHERE placa = ? AND estado = 'Activo'"
    );
    $consulta->bind_param("s", $placa);
    $consulta->execute();
    $resultado = $consulta->get_result();

    if ($resultado->num_rows > 0) {
        die("Error: esta placa ya tiene un vehículo registrado.");
    }

    // Revisar si el cajón está ocupado
    $consulta = $conexion->prepare(
        "SELECT id_vehiculo FROM vehiculos
         WHERE cajon = ? AND estado = 'Activo'"
    );
    $consulta->bind_param("s", $cajon);
    $consulta->execute();
    $resultado = $consulta->get_result();

    if ($resultado->num_rows > 0) {
        die("Error: ese cajón ya está ocupado.");
    }

    // Generar folio
    $folio = "SA-" . date("YmdHis") . rand(10, 99);

    // Guardar vehículo
    $consulta = $conexion->prepare(
        "INSERT INTO vehiculos
        (folio, placa, cajon, id_tarifa, fecha_entrada, hora_entrada)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $consulta->bind_param(
        "sssiss",
        $folio,
        $placa,
        $cajon,
        $id_tarifa,
        $fecha_entrada,
        $hora_entrada
    );

    if ($consulta->execute()) {
        echo "¡Vehículo registrado correctamente!<br>";
        echo "Folio: " . htmlspecialchars($folio);
        echo "<br><a href='registro_cliente.html'>Registrar otro vehículo</a>";
    } else {
        echo "Error al registrar: " . $consulta->error;
    }

    $consulta->close();
    $conexion->close();

} else {
    echo "Acceso no válido.";
}
?>
