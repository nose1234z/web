<?php
// login.php
// Configuración de Supabase
$supabase_url = 'TU_SUPABASE_URL'; // PON AQUÍ TU URL
$supabase_key = 'TU_SUPABASE_KEY'; // PON AQUÍ TU API KEY

function login_supabase($email, $password, $supabase_url, $supabase_key) {
    $endpoint = rtrim($supabase_url, '/') . '/auth/v1/token?grant_type=password';
    $data = [
        'email' => $email,
        'password' => $password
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
    if (isset($response['access_token'])) {
        // Guardar token en sesión
        session_start();
        $_SESSION['user_token'] = $response;
        return $response;
    } else {
        return null;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $login = login_supabase($email, $password, $supabase_url, $supabase_key);
    if ($login) {
        header('Location: index.html');
        exit;
    } else {
        $error = 'Credenciales incorrectas o error de conexión.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión - MubClean</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main style="max-width:400px;margin:4rem auto;background:#fff;padding:2rem;border-radius:20px;box-shadow:0 8px 20px rgba(21,101,192,0.08);">
    <h2 style="color:#1565c0;">Iniciar Sesión</h2>
    <?php if (!empty($error)) echo '<p style="color:red;">'.$error.'</p>'; ?>
    <form method="post">
      <label>Email<br><input type="email" name="email" required></label><br><br>
      <label>Contraseña<br><input type="password" name="password" required></label><br><br>
      <button type="submit" style="background:#1565c0;color:#fff;padding:0.5rem 2rem;border:none;border-radius:8px;font-weight:bold;">Entrar</button>
    </form>
  </main>
</body>
</html>
