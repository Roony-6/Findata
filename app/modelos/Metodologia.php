<?php
/**
 * Metodologia.php — Datos de la ficha técnica que se leen de la base.
 * La usa MetodologiaControlador.
 */
class Metodologia {

    /**
     * Estructura de los 4 CSV: filas leídas en vivo de la base con COUNT(*)
     * y columnas según el diseño.
     * @return array filas [archivo, filas, columnas]
     */
    public static function estructuraCsv() {
        $pdo = Conexion::obtener();
        $contar = function ($tabla) use ($pdo) {
            return (int) $pdo->query('SELECT COUNT(*) FROM ' . $tabla)->fetchColumn();
        };
        return array(
            array('archivo' => 'historico_nacional.csv',      'filas' => $contar('serie_historica_nacional'), 'columnas' => 18),
            array('archivo' => 'infraestructura_estados.csv', 'filas' => $contar('infraestructura_estatal'),  'columnas' => 26),
            array('archivo' => 'captacion_estados.csv',       'filas' => $contar('captacion_estatal'),        'columnas' => 26),
            array('archivo' => 'credito_estados.csv',         'filas' => $contar('credito_estatal'),          'columnas' => 26),
        );
    }
}
