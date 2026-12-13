<?php
/**
 * arranque.php — Punto de arranque común de FinData.
 *
 * Carga la configuración (valores por defecto fusionados con config/config.php),
 * expone el helper e() para escapar la salida y registra un autoload sencillo
 * para las clases de app/. Lo incluyen todas las páginas de entrada
 * (index.php, explorador.php, metodologia.php y exportar.php).
 */

// Raíz del proyecto (dos niveles arriba de app/nucleo/).
define('RUTA_BASE', dirname(__DIR__, 2));

// Configuración: valores por defecto que config/config.php puede sobrescribir.
$GLOBALS['config_findata'] = array(
    'host' => 'localhost', 'puerto' => '3306', 'base' => 'findata',
    'usuario' => 'root', 'contrasena' => '', 'modo' => 'desarrollo',
);
$rutaConfig = RUTA_BASE . '/config/config.php';
if (is_file($rutaConfig)) {
    $cfg = require $rutaConfig;
    if (is_array($cfg)) {
        $GLOBALS['config_findata'] = array_merge($GLOBALS['config_findata'], $cfg);
    }
}

/** Devuelve un valor de configuración por su clave (o $defecto si no existe). */
function configuracion($clave, $defecto = null) {
    $c = $GLOBALS['config_findata'];
    return isset($c[$clave]) ? $c[$clave] : $defecto;
}

// Los errores solo se muestran en modo desarrollo; en producción se ocultan.
if (configuracion('modo') === 'desarrollo') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

/** Escapa texto para imprimirlo de forma segura en HTML (previene XSS). */
function e($texto) {
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// Autoload: carga la clase solicitada desde las subcarpetas de app/.
spl_autoload_register(function ($clase) {
    $carpetas = array('nucleo', 'modelos', 'controladores', 'ayudantes');
    foreach ($carpetas as $carpeta) {
        $ruta = RUTA_BASE . '/app/' . $carpeta . '/' . $clase . '.php';
        if (is_file($ruta)) { require_once $ruta; return; }
    }
});
