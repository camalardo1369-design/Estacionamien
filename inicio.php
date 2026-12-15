
<?php
include("conexion.php");

$sql = "SELECT v.id_vehiculo, v.folio, v.placa, v.cajon,
               t.tipo_vehiculo, v.fecha_entrada,
               v.hora_entrada, v.estado
        FROM vehiculos v
        INNER JOIN tarifas t ON v.id_tarifa = t.id_tarifa
        WHERE v.estado = 'Activo'
        ORDER BY v.id_vehiculo DESC";

$resultado = $conexion->query($sql);

if (!$resultado) {
    die("Error al consultar vehículos: " . $conexion->error);
}

$total_activos = $resultado->num_rows;
$cajones_libres = 30 - $total_activos;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estacionamiento San Agustín | Vehículos Activos</title>
    <link rel="stylesheet" href="css/inicio.css">
</head>

<body>

<header class="topbar">
    <div class="brand">
        <h1>Estacionamiento San Agustín</h1>
        <span>Control y administración de vehículos</span>
    </div>

    <nav class="menu">
        <a href="index.html">Inicio</a>
        <a href="inicio.php" class="active">Vehículos Activos</a>
        <a href="registro_cliente.html">Registrar Entrada</a>
        <a href="registro_tarifa.php">Tarifas</a>
        <a href="calcular.php">Calculadora</a>
        <a href="historial.php">Historial</a>
    </nav>
</header>

<main class="container">

    <section class="resumen-grid">
        <article class="card">
            <h3>Vehículos Dentro</h3>
            <h2><?= $total_activos ?></h2>
            <p>Unidades en estancia activa</p>
        </article>

        <article class="card">
            <h3>Cajones Libres</h3>
            <h2><?= max(0, $cajones_libres) ?></h2>
            <p>Espacios disponibles para asignar</p>
        </article>
    </section>

    <section class="panel">

        <div class="acciones-panel">
            <h2>Vehículos Activos (Control de Salida)</h2>
            <a href="registro_cliente.html" class="btn-primario">
                + Nuevo Ingreso
            </a>
        </div>

        <div class="tabla-contenedor">
            <table>
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Placa</th>
                        <th>Cajón</th>
                        <th>Categoría</th>
                        <th>Hora Entrada</th>
                        <th>Tiempo Transcurrido</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($total_activos > 0): ?>

                    <?php while ($vehiculo = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($vehiculo['folio']) ?></td>
                            <td><?= htmlspecialchars($vehiculo['placa']) ?></td>
                            <td><?= htmlspecialchars($vehiculo['cajon']) ?></td>
                            <td><?= htmlspecialchars($vehiculo['tipo_vehiculo']) ?></td>

                            <td>
                                <?= htmlspecialchars($vehiculo['fecha_entrada']) ?>
                                <?= htmlspecialchars($vehiculo['hora_entrada']) ?>
                            </td>

                            <td>
                                <?php
                                $entrada = new DateTime(
                                    $vehiculo['fecha_entrada'] . ' ' . $vehiculo['hora_entrada']
                                );

                                $ahora = new DateTime();
                                $tiempo = $entrada->diff($ahora);

                                echo $tiempo->days . " días, "
                                    . $tiempo->h . " horas y "
                                    . $tiempo->i . " minutos";
                                ?>
                            </td>

                            <td><?= htmlspecialchars($vehiculo['estado']) ?></td>

                            <td>
                                <form action="salida.php" method="POST"
                                    onsubmit="return confirm('¿Registrar la salida de este vehículo?');">

                                    <input type="hidden" name="id_vehiculo"
                                        value="<?= $vehiculo['id_vehiculo'] ?>">

                                    <button type="submit" class="btn-salida">
                                        Registrar Salida
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8">
                            No hay vehículos activos en este momento.
                        </td>
                    </tr>

                <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>

</main>

<footer>
    Estacionamiento San Agustín | Sistema de administración
</footer>

</body>
</html>
