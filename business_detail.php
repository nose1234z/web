<?php
// business_detail.php
// Configuración de Supabase
$supabase_url = 'TU_SUPABASE_URL';
$supabase_key = 'TU_SUPABASE_KEY';

function get_business_supabase($negocio_id, $supabase_url, $supabase_key) {
    $endpoint = rtrim($supabase_url, '/') . '/rest/v1/negocios?id=eq.' . $negocio_id . '&select=*';
    $options = [
        'http' => [
            'header'  => [
                'apikey: ' . $supabase_key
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

// Simulación: normalmente deberías obtener el id por GET
$negocio_id = $_GET['id'] ?? '';
$negocio = [
  'nombre' => 'Negocio',
  'descripcion' => '',
  'portada' => '',
  'telefono' => '',
  'servicios' => []
];
if ($negocio_id) {
    $neg = get_business_supabase($negocio_id, $supabase_url, $supabase_key);
    if ($neg) {
        $negocio['nombre'] = $neg['nombre'];
        $negocio['descripcion'] = $neg['descripcion'];
        $negocio['portada'] = $neg['portada_url'];
        $negocio['telefono'] = $neg['telefono_contacto'];
        // Aquí podrías hacer otra consulta para servicios
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title><?php echo $negocio['nombre']; ?> - MubClean</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main style="max-width:700px;margin:4rem auto;background:#fff;padding:2rem;border-radius:20px;box-shadow:0 8px 20px rgba(21,101,192,0.08);">
    <h2 style="color:#1565c0;"><?php echo $negocio['nombre']; ?></h2>
    <?php if ($negocio['portada']) { ?>
      <img src="<?php echo $negocio['portada']; ?>" alt="Portada" style="width:100%;max-height:200px;object-fit:cover;border-radius:16px;">
    <?php } else { ?>
      <div style="width:100%;height:200px;background:#e3eaf6;border-radius:16px;margin-bottom:1rem;"></div>
    <?php } ?>
    <p><?php echo $negocio['descripcion']; ?></p>
    <p><strong>Teléfono:</strong> <?php echo $negocio['telefono']; ?></p>
    <h3>Servicios</h3>
    <ul>
      <?php foreach ($negocio['servicios'] as $servicio) { ?>
        <li><?php echo $servicio; ?></li>
      <?php } ?>
    </ul>
    <a href="index.html" style="color:#1565c0;">Volver al inicio</a>
  </main>
</body>
</html>
