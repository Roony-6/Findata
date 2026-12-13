<?php
/**
 * Indicador.php — Cálculos estatales que cruzan una métrica con la población.
 *
 * Produce las filas con la tasa por cada 10,000 adultos. La usan
 * InicioControlador (G4, top de cobertura) y ExploradorControlador
 * (resúmenes, G5, G6 y tabla T1). Como defensa adicional, revalida los
 * nombres de tabla y columna antes de interpolarlos en el SQL.
 */
class Indicador {

    /** Tablas estatales permitidas (lista blanca, defensa extra). */
    private static $tablas = array('infraestructura_estatal', 'captacion_estatal', 'credito_estatal');

    /** Un nombre de columna es seguro si solo lleva minúsculas, dígitos y guion bajo. */
    private static function columnaSegura($nombre) {
        return (bool) preg_match('/^[a-z][a-z0-9_]*$/', (string) $nombre);
    }

    /**
     * Top de entidades por cobertura: la métrica por cada 10,000 adultos.
     * En G4 de Inicio se usa ts_sucursales (valor fijo, no proviene de $_GET).
     */
    public static function topCobertura($metrica = 'ts_sucursales', $limite = 10) {
        if ($metrica !== 'ts_sucursales') { $metrica = 'ts_sucursales'; }
        $sql = 'SELECT e.estado,
                       i.' . $metrica . ' AS valor,
                       e.poblacion_adulta,
                       (i.' . $metrica . ' / e.poblacion_adulta * 10000) AS tasa
                FROM infraestructura_estatal i
                JOIN entidad_federativa e ON e.clave_estado = i.clave_estado
                ORDER BY tasa DESC
                LIMIT :limite';
        $st = Conexion::obtener()->prepare($sql);
        $st->bindValue(':limite', (int) $limite, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    /**
     * Filas estatales de una métrica, filtradas por región y por claves de estado.
     *
     * $tabla y $columna deben venir de CatalogoMetricas (lista blanca); aquí se
     * revalidan por seguridad. Un arreglo $claves vacío no filtra por entidad.
     *
     * @return array Filas con [clave_estado, estado, region, poblacion_adulta, valor, tasa].
     */
    public static function consultaEstatal($tabla, $columna, $region, array $claves) {
        if (!in_array($tabla, self::$tablas, true)) { $tabla = 'infraestructura_estatal'; }
        if (!self::columnaSegura($columna)) { $columna = 'ts_sucursales'; }

        $sql = 'SELECT e.clave_estado, e.estado, e.region, e.poblacion_adulta,
                       t.' . $columna . ' AS valor,
                       (t.' . $columna . ' / e.poblacion_adulta * 10000) AS tasa
                FROM ' . $tabla . ' t
                JOIN entidad_federativa e ON e.clave_estado = t.clave_estado';
        list($where, $params) = self::filtro($region, $claves);
        $sql .= $where . ' ORDER BY e.clave_estado';

        $st = Conexion::obtener()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    /**
     * Devuelve, por entidad, el conjunto de columnas pedido.
     * Lo usa la distribución por sector (G6) para obtener el total y sus segmentos.
     *
     * @return array Filas con [estado, clave_estado, <col1>, <col2>, ...].
     */
    public static function consultaColumnas($tabla, array $columnas, $region, array $claves) {
        if (!in_array($tabla, self::$tablas, true)) { $tabla = 'infraestructura_estatal'; }
        $sel = array('e.estado', 'e.clave_estado');
        foreach ($columnas as $col) {
            if (self::columnaSegura($col)) { $sel[] = 't.' . $col . ' AS ' . $col; }
        }
        $sql = 'SELECT ' . implode(', ', $sel) . '
                FROM ' . $tabla . ' t
                JOIN entidad_federativa e ON e.clave_estado = t.clave_estado';
        list($where, $params) = self::filtro($region, $claves);
        $sql .= $where . ' ORDER BY e.clave_estado';

        $st = Conexion::obtener()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    /** Construye la cláusula WHERE (región y claves) con parámetros preparados. */
    private static function filtro($region, array $claves) {
        $cond = array();
        $params = array();
        if ($region !== 'Todas') {
            $cond[] = 'e.region = :region';
            $params[':region'] = $region;
        }
        if (!empty($claves)) {
            $marcas = array();
            foreach (array_values($claves) as $i => $c) {
                $marcas[] = ':c' . $i;
                $params[':c' . $i] = (int) $c;
            }
            $cond[] = 'e.clave_estado IN (' . implode(', ', $marcas) . ')';
        }
        return array($cond ? (' WHERE ' . implode(' AND ', $cond)) : '', $params);
    }
}
