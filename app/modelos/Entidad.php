<?php
/**
 * Entidad.php — Consulta la tabla entidad_federativa (los 32 estados).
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

    /** Claves de estado de una región ('Todas' => las 32). Sirve para validar F3. */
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
