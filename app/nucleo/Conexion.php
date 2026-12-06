<?php
/**
 * Conexion.php — Conexión única a MariaDB con PDO (patrón singleton).
 * La usan los modelos para consultar. Usa utf8mb4 y activa las excepciones.
 */
class Conexion {
    // Instancia única de PDO que se comparte en toda la petición.
    private static $pdo = null;

    // Constructor privado: nadie crea objetos Conexion directamente.
    private function __construct() {}

    /** Devuelve la conexión PDO, creándola la primera vez. */
    public static function obtener() {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . configuracion('host')
                 . ';port=' . configuracion('puerto')
                 . ';dbname=' . configuracion('base')
                 . ';charset=utf8mb4';
            $opciones = array(
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            );
            self::$pdo = new PDO($dsn, configuracion('usuario'), configuracion('contrasena'), $opciones);
        }
        return self::$pdo;
    }
}
