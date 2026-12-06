<?php
/**
 * CatalogoMetricas.php — Lee datos/apoyo/catalogo_metricas.csv y lo usa como
 * LISTA BLANCA de métricas estatales (tema, tabla, columna, sector, concepto...).
 * Garantiza que ningún nombre de tabla/columna salga de $_GET directo.
 */
class CatalogoMetricas {

    private static $filas = null;

    /** Carga (una sola vez) el catálogo desde el CSV. */
    private static function cargar() {
        if (self::$filas === null) {
            self::$filas = LectorCsv::leer(RUTA_BASE . '/datos/apoyo/catalogo_metricas.csv');
        }
        return self::$filas;
    }

    /** Nombre de la tabla de base de datos para un tema. */
    public static function tablaDe($tema) {
        $mapa = array(
            'infraestructura' => 'infraestructura_estatal',
            'captacion'       => 'captacion_estatal',
            'credito'         => 'credito_estatal',
        );
        return isset($mapa[$tema]) ? $mapa[$tema] : 'infraestructura_estatal';
    }

    /** Filas del catálogo que pertenecen a un tema. */
    public static function porTema($tema) {
        $out = array();
        foreach (self::cargar() as $r) {
            if ($r['tema'] === $tema) { $out[] = $r; }
        }
        return $out;
    }

    /** Identificadores (columnas) válidos de un tema. */
    public static function idsDe($tema) {
        $out = array();
        foreach (self::porTema($tema) as $r) { $out[] = $r['identificador']; }
        return $out;
    }

    /** ¿El identificador pertenece al tema? (validación de lista blanca). */
    public static function existe($tema, $id) {
        if ($id === '' || $id === null) { return false; }
        return in_array($id, self::idsDe($tema), true);
    }

    /** Fila completa de una métrica por su identificador (o null). */
    public static function info($id) {
        foreach (self::cargar() as $r) {
            if ($r['identificador'] === $id) { return $r; }
        }
        return null;
    }

    /** Opciones para el <select>, agrupadas por sector: [etiqueta_sector => [id => etiqueta]]. */
    public static function opcionesPorTema($tema) {
        $grupos = array();
        foreach (self::porTema($tema) as $r) {
            $grupos[$r['etiqueta_sector']][$r['identificador']] = $r['etiqueta'];
        }
        return $grupos;
    }
}
