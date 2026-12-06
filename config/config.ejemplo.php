<?php
/**
 * config/config.ejemplo.php — Plantilla de configuración de FinData.
 *
 * PASOS:
 *   1. Copia este archivo como  config/config.php  (en la misma carpeta).
 *   2. Pon tus datos reales abajo.
 *   3. NO subas config.php a GitHub: .gitignore ya lo ignora.
 *
 * Lo usa: app/nucleo/arranque.php y app/nucleo/Conexion.php.
 */

return array(
    // --- Conexión a MariaDB / MySQL ---
    // En XAMPP o en una VM local, el host suele ser 'localhost' o '127.0.0.1'.
    'host'       => 'localhost',
    'puerto'     => '3306',       // Puerto de MariaDB/MySQL (3306 por defecto).
    'base'       => 'findata',    // Nombre de la base de datos.
    'usuario'    => 'root',       // Usuario de la base.
    'contrasena' => '',           // Contraseña (en XAMPP suele ir vacía).

    // --- Modo de ejecución ---
    // 'desarrollo' muestra errores detallados (para programar y depurar).
    // 'produccion' los oculta (para el servidor final).
    'modo'       => 'desarrollo',

    // --- Instalador por FTP (instalar.php) ---
    // Token secreto para proteger  instalar.php?token=...
    // Cámbialo por un texto único y difícil de adivinar.
    'token_instalador' => 'cambia-este-token',
);
