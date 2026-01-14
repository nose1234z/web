<?php
// admin_services.php
// Pantalla de catálogo de servicios para admin
$servicios = [
  ['nombre' => 'Limpieza básica', 'precio' => '$200'],
  ['nombre' => 'Limpieza profunda', 'precio' => '$350'],
  ['nombre' => 'Desinfección', 'precio' => '$250'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Catálogo de Servicios - MubClean</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main style="max-width:700px;margin:4rem auto;background:#fff;padding:2rem;border-radius:20px;box-shadow:0 8px 20px rgba(21,101,192,0.08);">
    <h2 style="color:#1565c0;">Catálogo de Servicios</h2>
    <table style="width:100%;border-collapse:collapse;">
      <thead>
        <tr style="background:#e3eaf6;">
          <th>Servicio</th>
          <th>Precio</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($servicios as $serv) { ?>
          <tr>
            <td><?php echo $serv['nombre']; ?></td>
            <td><?php echo $serv['precio']; ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
    <a href="admin_dashboard.php" style="color:#1565c0;">Volver al panel</a>
  </main>
</body>
</html>
