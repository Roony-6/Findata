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
}
