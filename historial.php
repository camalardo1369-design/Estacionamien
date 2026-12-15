
<?php
include("conexion.php");

$sql = "SELECT v.folio, v.placa, v.cajon,
               t.tipo_vehiculo,
               v.fecha_entrada, v.hora_entrada,
               v.fecha_salida, v.hora_salida,
               v.estado
        FROM vehiculos v
        INNER JOIN tarifas t ON v.id_tarifa = t.id_tarifa
        WHERE v.estado = 'Finalizado'
        ORDER BY v.id_vehiculo DESC";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estacionamiento San Agustín | Historial</title>
    <link rel="stylesheet" href="css/inicio.css">
</head>
<body>

<header class="topbar">
    <div class="brand">
        <h1>Estacionamiento San Agustín</h1>
    </div>

    <nav class="menu">
      <a href="index.html" class="active">Inicio</a>
      <a href="inicio.php">Vehículos Activos</a>
      <a href="registro_cliente.html">Registrar Entrada</a>
      <a href="registro_tarifa.php">Tarifas</a>
      <a href="calcular.php">Calculadora</a>
      <a href="historial.php">Historial</a>
    </nav>
</header>

<main class="container">
    <section class="panel">
        <h2>Historial de Vehículos</h2>

        <div style="width:100%; overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Placa</th>
                        <th>Cajón</th>
                        <th>Categoría</th>
                        <th>Fecha de entrada</th>
                        <th>Hora de entrada</th>
                        <th>Fecha de salida</th>
                        <th>Hora de salida</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($resultado && $resultado->num_rows > 0): ?>

                        <?php while ($vehiculo = $resultado->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($vehiculo['folio']) ?></td>
                                <td><?= htmlspecialchars($vehiculo['placa']) ?></td>
                                <td><?= htmlspecialchars($vehiculo['cajon']) ?></td>
                                <td><?= htmlspecialchars($vehiculo['tipo_vehiculo']) ?></td>
                                <td><?= htmlspecialchars($vehiculo['fecha_entrada']) ?></td>
                                <td><?= htmlspecialchars($vehiculo['hora_entrada']) ?></td>
                                <td><?= htmlspecialchars($vehiculo['fecha_salida']) ?></td>
                                <td><?= htmlspecialchars($vehiculo['hora_salida']) ?></td>
                                <td><?= htmlspecialchars($vehiculo['estado']) ?></td>
                            </tr>
                        <?php endwhile; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="9">No hay vehículos en el historial.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

</body>
</html>
