<?php
/**
 * arranque.php — Arranque de FinData.
 * Carga la configuración, define e() para escapar la salida y registra un
 * autoload simple de las clases de app/.
 * Lo usan: index.php, explorador.php, metodologia.php y exportar.php.
 */

// Raíz del proyecto (dos niveles arriba de app/nucleo/).
define('RUTA_BASE', dirname(__DIR__, 2));

// --- Configuración (valores por defecto + los de config.php si existe) ---
$GLOBALS['config_findata'] = array(
    'host' => 'localhost', 'puerto' => '3306', 'base' => 'findata',
    'usuario' => 'root', 'contrasena' => '', 'modo' => 'desarrollo',
    'token_instalador' => '',
);
$rutaConfig = RUTA_BASE . '/config/config.php';
if (is_file($rutaConfig)) {
    $cfg = require $rutaConfig;
    if (is_array($cfg)) {
        $GLOBALS['config_findata'] = array_merge($GLOBALS['config_findata'], $cfg);
    }
}

/** Devuelve un valor de configuración por su clave. */
function configuracion($clave, $defecto = null) {
    $c = $GLOBALS['config_findata'];
    return isset($c[$clave]) ? $c[$clave] : $defecto;
}

// --- Errores: visibles solo en modo desarrollo ---
if (configuracion('modo') === 'desarrollo') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

/** Tema del curso: e() escapa toda salida con htmlspecialchars. */
function e($texto) {
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// --- Autoload simple de clases de app/ (POO + require_once) ---
spl_autoload_register(function ($clase) {
    $carpetas = array('nucleo', 'modelos', 'controladores', 'ayudantes');
    foreach ($carpetas as $carpeta) {
        $ruta = RUTA_BASE . '/app/' . $carpeta . '/' . $clase . '.php';
        if (is_file($ruta)) { require_once $ruta; return; }
    }
});
