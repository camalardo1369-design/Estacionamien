<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Estacionamiento San Agustín | Vehículos Activos</title>
  <link rel="stylesheet" href="css/inicio.css" />
</head>
<body>
  <header class="topbar">
    <div class="brand">
      <h1>Estacionamiento San Agustín</h1>
    </div>
    <nav class="menu">
           <a href="inicio.html">Inicio</a>
           <a href="registro_cliente.html">Registro Cliente</a>
           <a href="resgistro_tarifa.php">Registro Tarifa</a>
           <a href="historial.php">Historial</a>
       </nav>
  </header>


  <main class="container">
    <section class="resumen-grid" aria-label="Indicadores de ocupación">
      <article class="card">
        <h3>Vehículos Dentro</h3>
    <p id="activos-contador" style="font-size: 1.9rem; font-weight: 700; color: #111827;">
    <?= $total_activos ?>
    </p>
        <p>Unidades en estancia activa</p>
      </article>
      <article class="card">
        <h3>Cajones Libres</h3>
      <p id="cajones-libres" style="font-size: 1.9rem; font-weight: 700; color: #1d4ed8;">
    <?= max(0, $cajones_libres) ?>
</p>
        <p>Espacios disponibles para asignar</p>
      </article>
    </section>


    <section class="panel" aria-label="Vehículos activos en el estacionamiento">
      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem;">
        <h2 style="margin-bottom: 0; border-bottom: none; padding-bottom: 0;">Vehículos Activos (Control de Salida)</h2>
        <a href="registro_cliente.html" class="btn-primario">+ Nuevo Ingreso</a>
      </div>


      <div style="width: 100%; overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; font-size: 0.92rem;">
          <thead>
            <tr style="background-color: #f9fafb; text-align: left;">
              <th style="padding: 0.85rem 1rem; border-bottom: 1px solid #e5e7eb;">Folio</th>
              <th style="padding: 0.85rem 1rem; border-bottom: 1px solid #e5e7eb;">Placa</th>
              <th style="padding: 0.85rem 1rem; border-bottom: 1px solid #e5e7eb;">Cajón</th>
              <th style="padding: 0.85rem 1rem; border-bottom: 1px solid #e5e7eb;">Categoría</th>
              <th style="padding: 0.85rem 1rem; border-bottom: 1px solid #e5e7eb;">Hora Entrada</th>
              <th style="padding: 0.85rem 1rem; border-bottom: 1px solid #e5e7eb;">Tiempo Transcurrido</th>
              <th style="padding: 0.85rem 1rem; border-bottom: 1px solid #e5e7eb;">Estado</th>
              <th style="padding: 0.85rem 1rem; border-bottom: 1px solid #e5e7eb;">Acción</th>
            </tr>
          </thead>
          <script src="js/operacion.js"></script>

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

$total_activos = $resultado->num_rows;
$cajones_libres = 30 - $total_activos;
?>

          
<tbody id="tabla-vehiculos-activos">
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
                    $vehiculo['fecha_entrada'] . ' ' . $vehiculo['hora_entrada'] );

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

        <button type="submit">Registrar Salida</button>
    </form>
</td>
        </tr>
    <?php endwhile; ?>

<?php else: ?>
    <tr>
        <td colspan="8">No hay vehículos activos en este momento.</td>
    </tr>
<?php endif; ?>
</tbody>
