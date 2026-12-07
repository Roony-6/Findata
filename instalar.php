<?php
/**
 * instalar.php — Instalador opcional para el caso "solo FTP".
 * Ejecuta esquema.sql y datos.sql con PDO y verifica la base (V1 a V9).
 * Protegido por token: instalar.php?token=XXXX  (debe coincidir con config.php).
 * IMPORTANTE: BÓRRALO del servidor en cuanto termines de instalar.
 */
require __DIR__ . '/app/nucleo/arranque.php';

header('Content-Type: text/html; charset=utf-8');

// --- Seguridad: token obligatorio ---
$tokenEsperado = (string) configuracion('token_instalador');
$token = isset($_GET['token']) ? (string) $_GET['token'] : '';
if ($tokenEsperado === '' || !hash_equals($tokenEsperado, $token)) {
    http_response_code(403);
    exit('<!doctype html><meta charset="utf-8"><p style="font-family:sans-serif">403 — Token inválido. Acceso denegado.</p>');
}

/** Ejecuta un archivo .sql: quita los comentarios y corre cada sentencia. */
function ejecutarSql(PDO $pdo, $ruta) {
    $sql = file_get_contents($ruta);
    // Quitar comentarios "-- ..." (pueden contener ";") antes de dividir.
    $sql = preg_replace('/--[^\n]*/', '', $sql);
    foreach (explode(';', $sql) as $sentencia) {
        $sentencia = trim($sentencia);
        if ($sentencia !== '') { $pdo->exec($sentencia); }
    }
}

$pasos = array();
$error = '';
try {
    $pdo = Conexion::obtener();
    ejecutarSql($pdo, RUTA_BASE . '/datos/sql/esquema.sql');
    $pasos[] = 'esquema.sql ejecutado (5 tablas creadas).';
    ejecutarSql($pdo, RUTA_BASE . '/datos/sql/datos.sql');
    $pasos[] = 'datos.sql ejecutado (190 INSERT).';
} catch (Exception $ex) {
    $error = $ex->getMessage();
}

// --- Verificaciones V1 a V9 contra la base ---
$verif = array();
if ($error === '') {
    $num = function ($sql) use ($pdo) { return (int) $pdo->query($sql)->fetchColumn(); };

    $verif[] = array('V1', 'serie_historica_nacional = 62', $num('SELECT COUNT(*) FROM serie_historica_nacional') === 62);

    $okV2 = $num('SELECT COUNT(*) FROM infraestructura_estatal') === 32
         && $num('SELECT COUNT(*) FROM captacion_estatal') === 32
         && $num('SELECT COUNT(*) FROM credito_estatal') === 32;
    $verif[] = array('V2', 'cada tabla estatal = 32', $okV2);

    $verif[] = array('V3', 'entidad_federativa = 32', $num('SELECT COUNT(*) FROM entidad_federativa') === 32);

    $verif[] = array('V4', 'claves de estado de 1 a 32',
        $num('SELECT COUNT(DISTINCT clave_estado) FROM entidad_federativa') === 32
        && $num('SELECT MIN(clave_estado) FROM entidad_federativa') === 1
        && $num('SELECT MAX(clave_estado) FROM entidad_federativa') === 32);

    $k = $pdo->query("SELECT sucursales, cajeros, tpv, corresponsales_unicos
                      FROM serie_historica_nacional WHERE clave_periodo='20261T'")->fetch();
    $verif[] = array('V5', 'KPI 20261T correctos',
        (int) $k['sucursales'] === 17612 && (int) $k['cajeros'] === 69810
        && (int) $k['tpv'] === 1415931 && (int) $k['corresponsales_unicos'] === 65316);

    $s = $pdo->query('SELECT SUM(ts_sucursales) a, SUM(ts_cajeros) b, SUM(ts_tpv) c FROM infraestructura_estatal')->fetch();
    $verif[] = array('V6', 'sumas estatales ts correctas',
        (int) $s['a'] === 17605 && (int) $s['b'] === 69807 && (int) $s['c'] === 1415927);

    $verif[] = array('V7', 'poblacion adulta = 102992063',
        $num('SELECT SUM(poblacion_adulta) FROM entidad_federativa') === 102992063);

    $verif[] = array('V8', '6 regiones',
        $num('SELECT COUNT(DISTINCT region) FROM entidad_federativa') === 6);

    $verif[] = array('V9', 'cuentas_celular nula en 20104T',
        $num("SELECT COUNT(*) FROM serie_historica_nacional WHERE clave_periodo='20104T' AND cuentas_celular IS NULL") === 1);
}

$todoOk = ($error === '');
foreach ($verif as $v) { if (!$v[2]) { $todoOk = false; } }
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Instalador · FinData</title>
    <link rel="stylesheet" href="assets/css/findata.css">
</head>
<body>
<main class="contenido">
    <h1 class="pagina__titulo">Instalador de FinData</h1>

    <?php if ($error !== ''): ?>
        <p class="aviso"><strong>Error al instalar:</strong> <?= e($error) ?></p>
        <p>Revisa <code>config/config.php</code> (host, usuario, contraseña, base) y que la base exista.</p>
    <?php else: ?>
        <div class="tarjeta">
            <ul><?php foreach ($pasos as $p): ?><li><?= e($p) ?></li><?php endforeach; ?></ul>
            <table class="tabla">
                <thead><tr><th>Código</th><th>Verificación</th><th>Resultado</th></tr></thead>
                <tbody>
                    <?php foreach ($verif as $v): ?>
                        <tr>
                            <td><?= e($v[0]) ?></td>
                            <td><?= e($v[1]) ?></td>
                            <td><?= $v[2] ? 'PASA' : 'FALLA' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p class="aviso">
                <?= $todoOk ? 'Instalacion correcta.' : 'Hay verificaciones en FALLA; revisa los datos.' ?>
                <br><strong>Por seguridad, BORRA este archivo (instalar.php) del servidor ahora.</strong>
            </p>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
