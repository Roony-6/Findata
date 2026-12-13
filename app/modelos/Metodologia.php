<?php
/**
 * Metodologia.php — Datos de la ficha técnica para la página de Metodología.
 *
 * La usa MetodologiaControlador para describir la estructura de los archivos.
 */
class Metodologia {

    /**
     * Estructura de los 4 CSV de origen.
     *
     * El número de filas se consulta en vivo a la base con COUNT(*); el de
     * columnas es el del diseño de cada archivo.
     *
     * @return array Filas con [archivo, filas, columnas].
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
