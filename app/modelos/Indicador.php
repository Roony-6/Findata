<?php
/**
 * Indicador.php — Cálculos estatales que cruzan una métrica con la población.
 * La usa InicioControlador para la gráfica G4 (top de cobertura).
 */
class Indicador {

    /**
     * Top de entidades por cobertura: métrica por cada 10,000 adultos.
     * Para G4 de Inicio se usa ts_sucursales (valor fijo, no viene de $_GET).
     * @return array filas [estado, valor, poblacion_adulta, tasa]
     */
    public static function topCobertura($metrica = 'ts_sucursales', $limite = 10) {
        // Seguridad: métrica fija; la tabla es infraestructura_estatal.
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
}
