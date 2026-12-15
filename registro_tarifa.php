
<?php
include("conexion.php");

$sql = "SELECT * FROM tarifas ORDER BY id_tarifa ASC";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Estacionamiento San Agustín | Tarifas</title>
     
    <link rel="stylesheet" href="css/registro_tarifa.css">
</head>

<body>

<header class="topbar">
    <div class="brand">
        <h1>Estacionamiento San Agustín</h1>
        <span>Catálogo de Tarifas</span>
    </div>

    <nav class="nav-menu" aria-label="Navegación principal">
       <a href="index.html" class="active">Inicio</a>
      <a href="inicio.php">Vehículos Activos</a>
      <a href="registro_cliente.html">Registrar Entrada</a>
      <a href="registro_tarifa.php">Tarifas</a>
      <a href="calcular.php">Calculadora</a>
      <a href="historial.php">Historial</a>
    </nav>
</header>

<main class="container">

    <section class="panel" aria-label="Listado de tarifas">

        <h2>Tarifas Registradas</h2>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>ID Tarifa</th>
                        <th>Tipo de Vehículo</th>
                        <th>Costo por Hora</th>
                    </tr>
                </thead>

                <tbody id="tabla-tarifas">

                    <?php if ($resultado && $resultado->num_rows > 0): ?>

                        <?php while ($tarifa = $resultado->fetch_assoc()): ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars($tarifa['id_tarifa']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($tarifa['tipo_vehiculo']) ?>
                                </td>

                                <td>
                                    $<?= number_format($tarifa['costo_hora'], 2) ?>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="3">
                                No hay tarifas registradas.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    </section>

</main>

<footer class="footer">
    <p>Estacionamiento San Agustín &copy; 2026 - Gestión de Tarifas</p>
</footer>

</body>
</html>

<?php
$conexion->close();
?>
