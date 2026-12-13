<?php
/**
 * Diccionario.php — Diccionario de datos con búsqueda.
 *
 * Lee datos/apoyo/diccionario.csv y permite buscar campos sin distinguir
 * mayúsculas ni acentos. La usa MetodologiaControlador.
 */
class Diccionario {

    private static $filas = null;

    /** Carga el diccionario desde el CSV una sola vez por petición. */
    private static function cargar() {
        if (self::$filas === null) {
            self::$filas = LectorCsv::leer(RUTA_BASE . '/datos/apoyo/diccionario.csv');
        }
        return self::$filas;
    }

    /** Nombres de tabla presentes en el diccionario (para el selector de filtro). */
    public static function tablas() {
        $vistas = array();
        foreach (self::cargar() as $r) { $vistas[$r['tabla']] = true; }
        return array_keys($vistas);
    }

    /**
     * Busca filas por texto (en campo, identificador y descripción) y por tabla.
     *
     * @param  string $q     Texto a buscar; '' devuelve todas las filas.
     * @param  string $tabla Nombre de tabla, o 'Todas' para no filtrar por tabla.
     * @return array         Filas del diccionario que coinciden.
     */
    public static function buscar($q, $tabla) {
        $qn = self::normaliza($q);
        $out = array();
        foreach (self::cargar() as $r) {
            if ($tabla !== '' && $tabla !== 'Todas' && $r['tabla'] !== $tabla) { continue; }
            if ($qn === '') { $out[] = $r; continue; }
            $texto = self::normaliza($r['campo'] . ' ' . $r['identificador'] . ' ' . $r['descripcion'] . ' ' . $r['tabla']);
            if (strpos($texto, $qn) !== false) { $out[] = $r; }
        }
        return $out;
    }

    /** Pasa a minúsculas y quita acentos para poder comparar sin distinguirlos. */
    public static function normaliza($s) {
        $de = array('á','à','ä','â','é','è','ë','ê','í','ì','ï','î','ó','ò','ö','ô','ú','ù','ü','û','ñ',
                    'Á','É','Í','Ó','Ú','Ñ','Ü');
        $a  = array('a','a','a','a','e','e','e','e','i','i','i','i','o','o','o','o','u','u','u','u','n',
                    'a','e','i','o','u','n','u');
        return strtolower(str_replace($de, $a, (string) $s));
    }
}
