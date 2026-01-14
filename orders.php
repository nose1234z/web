<?php
// orders.php
// Configuración de Supabase
$supabase_url = 'TU_SUPABASE_URL';
$supabase_key = 'TU_SUPABASE_KEY';

function get_orders_supabase($user_token, $supabase_url, $supabase_key) {
    $endpoint = rtrim($supabase_url, '/') . '/rest/v1/pedidos?select=id,fecha,negocio_id,estado&cliente_id=eq.' . $user_token['user']['id'];
    $options = [
        'http' => [
            'header'  => [
                'apikey: ' . $supabase_key,
                'Authorization: Bearer ' . $user_token['access_token']
            ],
            'method'  => 'GET',
            'ignore_errors' => true
        ]
    ];
    $context  = stream_context_create($options);
    $result = file_get_contents($endpoint, false, $context);
    if ($result === FALSE) {
        return [];
    }
    $response = json_decode($result, true);
    return $response;
}

// Simulación: normalmente deberías obtener el token de sesión
$user_token = null; // Recupera el token de sesión aquí
$pedidos = [];
if ($user_token) {
    $pedidos = get_orders_supabase($user_token, $supabase_url, $supabase_key);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mis Pedidos - MubClean</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main style="max-width:700px;margin:4rem auto;background:#fff;padding:2rem;border-radius:20px;box-shadow:0 8px 20px rgba(21,101,192,0.08);">
    <h2 style="color:#1565c0;">Historial de Pedidos</h2>
    <?php if (empty($pedidos)) { ?>
      <p>No tienes pedidos aún.</p>
    <?php } else { ?>
      <table style="width:100%;border-collapse:collapse;">
        <thead>
          <tr style="background:#e3eaf6;">
            <th>ID</th>
            <th>Fecha</th>
            <th>Negocio</th>
            <th>Estado</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pedidos as $p) { ?>
            <tr>
              <td><?php echo $p['id']; ?></td>
              <td><?php echo $p['fecha']; ?></td>
              <td><?php echo $p['negocio_id']; ?></td>
              <td><?php echo $p['estado']; ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    <?php } ?>
    <a href="index.html" style="color:#1565c0;">Volver al inicio</a>
  </main>
</body>
</html>
