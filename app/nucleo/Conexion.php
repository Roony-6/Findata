<?php
/**
 * Conexion.php — Conexión única a la base de datos (MariaDB/MySQL) con PDO.
 *
 * Patrón singleton: toda la aplicación comparte una sola conexión durante la
 * petición, creada la primera vez que se solicita. Los datos de acceso provienen
 * de config/config.php. La usan los modelos para ejecutar sus consultas.
 */
class Conexion {
    /** @var PDO|null Conexión compartida; null hasta la primera llamada. */
    private static $pdo = null;

    /** Constructor privado: la clase se usa de forma estática, no se instancia. */
    private function __construct() {}

    /**
     * Devuelve la conexión PDO y la crea la primera vez que se invoca.
     *
     * Se configura con utf8mb4, errores como excepciones, resultados como
     * arreglos asociativos y consultas preparadas reales (sin emulación).
     *
     * @return PDO
     */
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
