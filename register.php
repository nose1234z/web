<?php
// register.php
// Configuración de Supabase
$supabase_url = 'TU_SUPABASE_URL'; // PON AQUÍ TU URL
$supabase_key = 'TU_SUPABASE_KEY'; // PON AQUÍ TU API KEY

function register_supabase($nombre, $email, $password, $supabase_url, $supabase_key) {
    $endpoint = rtrim($supabase_url, '/') . '/auth/v1/signup';
    $data = [
        'email' => $email,
        'password' => $password,
        'data' => [ 'nombre_completo' => $nombre ]
    ];
    $options = [
        'http' => [
            'header'  => [
                'Content-type: application/json',
                'apikey: ' . $supabase_key,
            ],
            'method'  => 'POST',
            'content' => json_encode($data),
            'ignore_errors' => true
        ]
    ];
    $context  = stream_context_create($options);
    $result = file_get_contents($endpoint, false, $context);
    if ($result === FALSE) {
        return null;
    }
    $response = json_decode($result, true);
    if (isset($response['user'])) {
        // Crear usuario en tabla usuarios
        $user_id = $response['user']['id'];
        $endpoint2 = rtrim($supabase_url, '/') . '/rest/v1/usuarios';
        $usuario = [
            'id' => $user_id,
            'nombre_completo' => $nombre,
            'email' => $email
        ];
        $options2 = [
            'http' => [
                'header'  => [
                    'Content-type: application/json',
                    'apikey: ' . $supabase_key,
                    'Prefer: return=representation'
                ],
                'method'  => 'POST',
                'content' => json_encode([$usuario]),
                'ignore_errors' => true
            ]
        ];
        file_get_contents($endpoint2, false, stream_context_create($options2));
        return $response;
    } else {
        return null;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $register = register_supabase($nombre, $email, $password, $supabase_url, $supabase_key);
    if ($register) {
        header('Location: login.php');
        exit;
    } else {
        $error = 'Error al registrar usuario o email ya registrado.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro - MubClean</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main style="max-width:400px;margin:4rem auto;background:#fff;padding:2rem;border-radius:20px;box-shadow:0 8px 20px rgba(21,101,192,0.08);">
    <h2 style="color:#1565c0;">Registro de Usuario</h2>
    <?php if (!empty($error)) echo '<p style="color:red;">'.$error.'</p>'; ?>
    <form method="post">
      <label>Nombre<br><input type="text" name="nombre" required></label><br><br>
      <label>Email<br><input type="email" name="email" required></label><br><br>
      <label>Contraseña<br><input type="password" name="password" required></label><br><br>
      <button type="submit" style="background:#1565c0;color:#fff;padding:0.5rem 2rem;border:none;border-radius:8px;font-weight:bold;">Registrarse</button>
    </form>
    <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
  </main>
</body>
</html>
