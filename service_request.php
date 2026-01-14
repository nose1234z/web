<?php
// service_request.php
// Configuración de Supabase
$supabase_url = 'TU_SUPABASE_URL';
$supabase_key = 'TU_SUPABASE_KEY';

function create_request_supabase($user_token, $data, $supabase_url, $supabase_key) {
    $endpoint = rtrim($supabase_url, '/') . '/rest/v1/pedidos';
    $data['cliente_id'] = $user_token['user']['id'];
    $options = [
        'http' => [
            'header'  => [
                'Content-type: application/json',
                'apikey: ' . $supabase_key,
                'Authorization: Bearer ' . $user_token['access_token']
            ],
            'method'  => 'POST',
            'content' => json_encode([$data]),
            'ignore_errors' => true
        ]
    ];
    $context  = stream_context_create($options);
    $result = file_get_contents($endpoint, false, $context);
    if ($result === FALSE) {
        return false;
    }
    $response = json_decode($result, true);
    return isset($response[0]['id']);
}

// Simulación: normalmente deberías obtener el token de sesión
$user_token = null; // Recupera el token de sesión aquí
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user_token) {
    $data = [
        'direccion' => $_POST['direccion'] ?? '',
        'fecha' => $_POST['fecha'] ?? '',
        'servicio' => $_POST['servicio'] ?? ''
    ];
    $ok = create_request_supabase($user_token, $data, $supabase_url, $supabase_key);
    if ($ok) {
        header('Location: orders.php');
        exit;
    } else {
        $error = 'Error al crear la solicitud.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nueva Solicitud - MubClean</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main style="max-width:600px;margin:4rem auto;background:#fff;padding:2rem;border-radius:20px;box-shadow:0 8px 20px rgba(21,101,192,0.08);">
    <h2 style="color:#1565c0;">Nueva Solicitud</h2>
    <?php if (!empty($error)) echo '<p style="color:red;">'.$error.'</p>'; ?>
    <form method="post">
      <label>Dirección<br><input type="text" name="direccion" required></label><br><br>
      <label>Fecha<br><input type="date" name="fecha" required></label><br><br>
      <label>Servicio<br>
        <select name="servicio" required>
          <option value="Limpieza básica">Limpieza básica</option>
          <option value="Limpieza profunda">Limpieza profunda</option>
          <option value="Desinfección">Desinfección</option>
        </select>
      </label><br><br>
      <button type="submit" style="background:#1565c0;color:#fff;padding:0.5rem 2rem;border:none;border-radius:8px;font-weight:bold;">Enviar Solicitud</button>
    </form>
    <a href="index.html" style="color:#1565c0;">Volver al inicio</a>
  </main>
</body>
</html>
