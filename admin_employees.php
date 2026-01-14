<?php
// admin_employees.php
// Pantalla de gestión de empleados para admin
$empleados = [
  ['nombre' => 'Ana López', 'email' => 'ana@ejemplo.com'],
  ['nombre' => 'Carlos Ruiz', 'email' => 'carlos@ejemplo.com'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mi Equipo - MubClean</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main style="max-width:700px;margin:4rem auto;background:#fff;padding:2rem;border-radius:20px;box-shadow:0 8px 20px rgba(21,101,192,0.08);">
    <h2 style="color:#1565c0;">Mi Equipo</h2>
    <table style="width:100%;border-collapse:collapse;">
      <thead>
        <tr style="background:#e3eaf6;">
          <th>Nombre</th>
          <th>Email</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($empleados as $emp) { ?>
          <tr>
            <td><?php echo $emp['nombre']; ?></td>
            <td><?php echo $emp['email']; ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
    <a href="admin_dashboard.php" style="color:#1565c0;">Volver al panel</a>
  </main>
</body>
</html>
