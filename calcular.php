<?php
include("conexion.php");

date_default_timezone_set("America/Mexico_City");

// Obtener vehículos activos
$sql = "SELECT v.id_vehiculo, v.placa, v.fecha_entrada,
               v.hora_entrada, t.tipo_vehiculo, t.costo_hora
        FROM vehiculos v
        INNER JOIN tarifas t ON v.id_tarifa = t.id_tarifa
        WHERE v.estado = 'Activo'
        ORDER BY v.id_vehiculo DESC";

$resultado = $conexion->query($sql);

if (!$resultado) {
    die("Error al consultar vehículos: " . $conexion->error);
}

$vehiculos = [];
while ($fila = $resultado->fetch_assoc()) {
    $vehiculos[] = $fila;
}

$seleccionado = null;
$tiempo = "";
$total = 0;

$id = filter_input(INPUT_GET, "id_vehiculo", FILTER_VALIDATE_INT);

if ($id) {
    foreach ($vehiculos as $vehiculo) {
        if ((int)$vehiculo["id_vehiculo"] === $id) {
            $seleccionado = $vehiculo;
            break;
        }
    }
}

if ($seleccionado) {
    $entrada = new DateTime(
        $seleccionado["fecha_entrada"] . " " . $seleccionado["hora_entrada"]
    );

    $ahora = new DateTime();

    $segundos = max(0, $ahora->getTimestamp() - $entrada->getTimestamp());

    $dias = floor($segundos / 86400);
    $horas = floor(($segundos % 86400) / 3600);
    $minutos = floor(($segundos % 3600) / 60);

    $tiempo = "$dias días, $horas horas y $minutos minutos";

    $total = ($segundos / 3600) * (float)$seleccionado["costo_hora"];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Cobro | Estacionamiento San Agustín</title>
    <link rel="stylesheet" href="css/calculadora.css">
</head>

<body>

<header>
    <h1>Estacionamiento San Agustín</h1>

    <nav>
        <a href="index.html">Inicio</a>
        <a href="inicio.php">Vehículos Activos</a>
        <a href="registro_cliente.html">Registrar Entrada</a>
        <a href="registro_tarifa.php">Tarifas</a>
        <a href="calcular.php">Calculadora</a>
        <a href="historial.php">Historial</a>
    </nav>
</header>

<main class="contenedor">

    <h2>Calculadora de Cobro</h2>
    <p>Selecciona un vehículo activo para consultar su tiempo estacionado y el importe.</p>

    <form method="GET" action="calcular.php">
        <label for="id_vehiculo">Seleccionar vehículo:</label>

        <select name="id_vehiculo" id="id_vehiculo"
                onchange="this.form.submit()" required>

            <option value="">Selecciona una placa</option>

            <?php foreach ($vehiculos as $vehiculo): ?>
                <option
                    value="<?= $vehiculo['id_vehiculo'] ?>"
                    <?= ($id == $vehiculo['id_vehiculo']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($vehiculo['placa']) ?>
                    - <?= htmlspecialchars($vehiculo['tipo_vehiculo']) ?>
                </option>
            <?php endforeach; ?>

        </select>
    </form>

    <?php if (count($vehiculos) === 0): ?>

        <p>No hay vehículos activos en este momento.</p>

    <?php elseif ($seleccionado): ?>

        <section class="resultado">

            <h3>Información del vehículo</h3>

            <p><strong>Placa:</strong>
                <?= htmlspecialchars($seleccionado["placa"]) ?>
            </p>

            <p><strong>Tipo:</strong>
                <?= htmlspecialchars($seleccionado["tipo_vehiculo"]) ?>
            </p>

            <p><strong>Fecha de entrada:</strong>
                <?= htmlspecialchars($seleccionado["fecha_entrada"]) ?>
            </p>

            <p><strong>Hora de entrada:</strong>
                <?= htmlspecialchars($seleccionado["hora_entrada"]) ?>
            </p>

            <p><strong>Tiempo estacionado:</strong>
                <?= $tiempo ?>
            </p>

            <p><strong>Tarifa por hora:</strong>
                $<?= number_format($seleccionado["costo_hora"], 2) ?> MXN
            </p>

            <h2>Total a pagar</h2>

            <h1>$<?= number_format($total, 2) ?> MXN</h1>

        </section>

    <?php elseif ($id): ?>

        <p>El vehículo seleccionado no está activo o no existe.</p>

    <?php endif; ?>

</main>

</body>
</html>