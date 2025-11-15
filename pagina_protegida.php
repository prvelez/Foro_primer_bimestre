<?php
session_start();

/* ---------- Config de seguridad / sesión ---------- */
$TIEMPO_LIMITE = 300; // 5 minutos de inactividad

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_SESSION['ultimo_acceso']) && (time() - $_SESSION['ultimo_acceso'] > $TIEMPO_LIMITE)) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}
$_SESSION['ultimo_acceso'] = time();

/* ---------- Utilidades para descarga local de imágenes ---------- */
function asegurarDirectorio($rutaDir) {
    if (!is_dir($rutaDir)) {
        // 0755 suele ser suficiente; en Windows el modo no aplica igual, pero no estorba
        @mkdir($rutaDir, 0755, true);
    }
    return is_dir($rutaDir) && is_writable($rutaDir);
}

function descargarImagen($url, $rutaLocal) {
    // Prioriza cURL si está disponible (más confiable); si no, usa file_get_contents
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        $fp = fopen($rutaLocal, 'wb');
        if ($ch && $fp) {
            curl_setopt_array($ch, [
                CURLOPT_FILE => $fp,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT => 20,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_USERAGENT => 'PHP Downloader'
            ]);
            $ok = curl_exec($ch);
            $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            fclose($fp);
            if (!$ok || $http >= 400) {
                @unlink($rutaLocal);
                return false;
            }
            return true;
        }
        if ($fp) fclose($fp);
        if ($ch) curl_close($ch);
        return false;
    } else {
        // Fallback
        $ctx = stream_context_create([
            'http' => ['timeout' => 20, 'follow_location' => 1, 'header' => "User-Agent: PHP Downloader\r\n"],
            'ssl'  => ['verify_peer' => false, 'verify_peer_name' => false]
        ]);
        $data = @file_get_contents($url, false, $ctx);
        if ($data === false) return false;
        return @file_put_contents($rutaLocal, $data) !== false;
    }
}

/* ---------- Lista de libros (20) ---------- */
/* Usamos Lorem Picsum (libre de uso; sirve imágenes de Unsplash con licencia apta para uso libre).
   Clave: descargamos a local para evitar cualquier bloqueo/hotlink. */
$coversDir = __DIR__ . '/assets/covers';
asegurarDirectorio($coversDir);

// Generamos 20 “libros” con seeds estables y tamaño 400x560
$libros = [];
for ($i = 1; $i <= 20; $i++) {
    $seed = str_pad((string)$i, 2, '0', STR_PAD_LEFT); // 01..20
    $nombre = "Libro $i";
    $urlRemota = "https://picsum.photos/seed/libro{$seed}/400/560";
    $archivo = "cover{$seed}.jpg";
    $rutaLocal = $coversDir . '/' . $archivo;
    $rutaWeb  = "assets/covers/" . $archivo; // para el <img src="...">

    // Descarga si no existe
    if (!file_exists($rutaLocal)) {
        descargarImagen($urlRemota, $rutaLocal);
    }

    $libros[] = [
        'nombre'    => $nombre,
        'ruta_web'  => $rutaWeb,
        'existe'    => file_exists($rutaLocal)
    ];
}

/* ---------- Definir texto de inactividad ---------- */
$texto_limite = ($TIEMPO_LIMITE >= 60)
    ? (floor($TIEMPO_LIMITE / 60) . ' min')
    : ($TIEMPO_LIMITE . ' s');

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Protegida - Biblioteca</title>
    <style>
        /* Estilo sobrio tipo “NASA” */
        :root{
            --bg:#0f1115;
            --panel:#ffffff;
            --text:#222;
            --muted:#6b7280;
            --accent:#0a84ff;
            --tile:#f4f5f7;
        }
        *{box-sizing:border-box}
        html,body{height:100%}
        body{
            margin:0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji","Segoe UI Emoji", "Segoe UI Symbol";
            background:var(--bg);
            color:var(--text);
        }
        .wrap{
            min-height:100%;
            display:flex;
            align-items:flex-start;
            justify-content:center;
            padding:40px 20px;
        }
        .card{
            width:100%;
            max-width:1200px;
            background:var(--panel);
            border-radius:12px;
            box-shadow:0 10px 30px rgba(0,0,0,.25);
            padding:32px;
        }
        .header{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            margin-bottom:24px;
        }
        .title{
            margin:0;
            font-size:28px;
            letter-spacing:.2px;
        }
        .muted{
            color:var(--muted);
            font-size:14px;
        }
        .grid{
            list-style:none;
            margin:0;
            padding:0;
            display:grid;
            grid-template-columns: repeat( auto-fit, minmax(210px, 1fr) );
            gap:20px;
        }
        .tile{
            background:var(--tile);
            border-radius:10px;
            padding:12px;
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:flex-start;
            min-height:320px;
        }
        .cover{
            width:100%;
            aspect-ratio: 5 / 7; /* aprox 400x560 */
            border-radius:8px;
            object-fit:cover;
            background:#e5e7eb;
            display:block;
        }
        .placeholder{
            width:100%;
            aspect-ratio: 5 / 7;
            border-radius:8px;
            background: repeating-linear-gradient(
                135deg,
                #e5e7eb,
                #e5e7eb 12px,
                #f3f4f6 12px,
                #f3f4f6 24px
            );
            display:flex;
            align-items:center;
            justify-content:center;
            color:#6b7280;
            font-weight:600;
            letter-spacing:.4px;
        }
        .name{
            margin:10px 4px 0;
            text-align:center;
            font-size:15px;
            font-weight:600;
        }
        .actions{
            display:flex;
            justify-content:center; /* centra el botón */
            margin-top:28px;
        }
        .btn{
            appearance:none;
            border:0;
            background:var(--accent);
            color:#fff;
            padding:12px 18px;
            border-radius:8px;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
            transition: transform .04s ease, box-shadow .2s ease, background .2s ease;
            box-shadow:0 6px 18px rgba(10,132,255,.28);
        }
        .btn:hover{ transform: translateY(-1px); }
        .btn:active{ transform: translateY(0); }
        .meta{
            margin:0;
            font-size:13px;
        }
    </style>
</head>
<body>
<div class="wrap">
    <div class="card">
        <div class="header">
            <div>
                <!-- Mostrar nombre completo del usuario -->
                <h1 class="title">Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></h1>
                <!-- Mostrar "Biblioteca" y el mensaje de inactividad -->
                <p class="muted meta">Biblioteca - Sesión activa. Se cerrará por inactividad a los <?= htmlspecialchars($texto_limite) ?>.</p>
            </div>
        </div>

        <ul class="grid">
            <?php foreach ($libros as $i => $lib): ?>
                <li class="tile">
                    <?php if ($lib['existe']): ?>
                        <img class="cover" src="<?= htmlspecialchars($lib['ruta_web']) ?>" alt="<?= htmlspecialchars($lib['nombre']) ?>">
                    <?php else: ?>
                        <div class="placeholder">Sin imagen</div>
                    <?php endif; ?>
                    <div class="name"><?= htmlspecialchars($lib['nombre']) ?></div>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="actions">
            <form action="cerrar_sesion.php" method="post">
                <button class="btn" type="submit">Cerrar sesión</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
