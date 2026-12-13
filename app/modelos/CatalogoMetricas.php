<?php
/**
 * CatalogoMetricas.php — Catálogo de métricas estatales (lista blanca).
 *
 * Lee datos/apoyo/catalogo_metricas.csv, que relaciona cada métrica con su tema,
 * tabla, columna, sector y etiqueta. Al ser la única fuente de nombres de tabla
 * y columna, impide que esos nombres provengan directamente de $_GET.
 */
class CatalogoMetricas {

    private static $filas = null;

    /** Carga el catálogo desde el CSV una sola vez por petición. */
    private static function cargar() {
        if (self::$filas === null) {
            self::$filas = LectorCsv::leer(RUTA_BASE . '/datos/apoyo/catalogo_metricas.csv');
        }
        return self::$filas;
    }

    /** Nombre de la tabla de base de datos que corresponde a un tema. */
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

    /** Indica si un identificador pertenece al tema (validación de lista blanca). */
    public static function existe($tema, $id) {
        if ($id === '' || $id === null) { return false; }
        return in_array($id, self::idsDe($tema), true);
    }

    /** Fila completa de una métrica por su identificador, o null si no existe. */
    public static function info($id) {
        foreach (self::cargar() as $r) {
            if ($r['identificador'] === $id) { return $r; }
        }
        return null;
    }

    /** Opciones del <select> agrupadas por sector: [etiqueta_sector => [id => etiqueta]]. */
    public static function opcionesPorTema($tema) {
        $grupos = array();
        foreach (self::porTema($tema) as $r) {
            $grupos[$r['etiqueta_sector']][$r['identificador']] = $r['etiqueta'];
        }
        return $grupos;
    }
}
