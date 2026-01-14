<?php
// profile.php
// Configuración de Supabase
$supabase_url = 'TU_SUPABASE_URL';
$supabase_key = 'TU_SUPABASE_KEY';

function get_profile_supabase($user_token, $supabase_url, $supabase_key) {
    $endpoint = rtrim($supabase_url, '/') . '/rest/v1/perfiles?select=nombre,telefono,avatar_url&user_id=eq.' . $user_token['user']['id'];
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
        return null;
    }
    $response = json_decode($result, true);
    if (isset($response[0])) {
        return $response[0];
    } else {
        return null;
    }
}

// Simulación: normalmente deberías obtener el token de sesión
$user_token = null; // Recupera el token de sesión aquí
$usuario = [
  'nombre' => 'Usuario',
  'email' => 'usuario@ejemplo.com',
  'telefono' => '',
  'avatar' => ''
];
if ($user_token) {
    $perfil = get_profile_supabase($user_token, $supabase_url, $supabase_key);
    if ($perfil) {
        $usuario['nombre'] = $perfil['nombre'];
        $usuario['telefono'] = $perfil['telefono'];
        $usuario['avatar'] = $perfil['avatar_url'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mi Perfil - MubClean</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main style="max-width:500px;margin:4rem auto;background:#fff;padding:2rem;border-radius:20px;box-shadow:0 8px 20px rgba(21,101,192,0.08);">
    <h2 style="color:#1565c0;">Mi Perfil</h2>
    <div style="text-align:center;">
      <?php if ($usuario['avatar']) { ?>
        <img src="<?php echo $usuario['avatar']; ?>" alt="Avatar" style="width:100px;height:100px;border-radius:50%;margin-bottom:1rem;">
      <?php } else { ?>
        <div style="width:100px;height:100px;border-radius:50%;background:#e3eaf6;display:inline-block;margin-bottom:1rem;"></div>
      <?php } ?>
    </div>
    <p><strong>Nombre:</strong> <?php echo $usuario['nombre']; ?></p>
    <p><strong>Email:</strong> <?php echo $usuario['email']; ?></p>
    <p><strong>Teléfono:</strong> <?php echo $usuario['telefono']; ?></p>
    <a href="index.html" style="color:#1565c0;">Volver al inicio</a>
  </main>
</body>
</html>
