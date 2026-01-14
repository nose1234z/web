<?php
// admin_dashboard.php
// Pantalla principal del administrador
$admin = [
  'nombre' => 'Admin MubClean',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel de Control - MubClean</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main style="max-width:700px;margin:4rem auto;background:#fff;padding:2rem;border-radius:20px;box-shadow:0 8px 20px rgba(21,101,192,0.08);">
    <h2 style="color:#1565c0;">Panel de Control</h2>
    <p>Bienvenido, <?php echo $admin['nombre']; ?>.</p>
    <nav style="margin:2rem 0;">
      <a href="admin_employees.php" style="margin-right:2rem;color:#1565c0;">Mi Equipo</a>
      <a href="admin_services.php" style="color:#1565c0;">Catálogo de Servicios</a>
    </nav>
    <section>
      <h3>Estadísticas rápidas</h3>
      <ul>
        <li>Negocios activos: 1</li>
        <li>Pedidos recientes: 2</li>
        <li>Empleados: 3</li>
      </ul>
    </section>
    <a href="index.html" style="color:#1565c0;">Volver al inicio</a>
  </main>
</body>
</html>
