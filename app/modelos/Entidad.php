<?php
/**
 * Entidad.php — Consultas sobre las 32 entidades federativas.
 *
 * Lee la tabla entidad_federativa (población, región y nombre de cada estado).
 */
class Entidad {

    /** Suma de la población adulta de las 32 entidades (KPI de Inicio). */
    public static function sumaPoblacionAdulta() {
        $sql = 'SELECT SUM(poblacion_adulta) FROM entidad_federativa';
        return (int) Conexion::obtener()->query($sql)->fetchColumn();
    }

    /** Lista de entidades (clave, estado, región) ordenada por región y estado. */
    public static function listar() {
        $sql = 'SELECT clave_estado, estado, region
                FROM entidad_federativa
                ORDER BY region, estado';
        return Conexion::obtener()->query($sql)->fetchAll();
    }

    /**
     * Claves de estado de una región ('Todas' devuelve las 32).
     * Se usa para validar la selección de entidades del Explorador (F3).
     */
    public static function clavesPorRegion($region) {
        if ($region === 'Todas') {
            $st = Conexion::obtener()->query('SELECT clave_estado FROM entidad_federativa ORDER BY clave_estado');
        } else {
            $st = Conexion::obtener()->prepare('SELECT clave_estado FROM entidad_federativa WHERE region = :r ORDER BY clave_estado');
            $st->execute(array(':r' => $region));
        }
        $out = array();
        foreach ($st->fetchAll() as $row) { $out[] = (int) $row['clave_estado']; }
        return $out;
    }
}
