<?php
/**
 * Glosario.php — Glosario de términos financieros.
 *
 * Lee datos/apoyo/glosario.csv (términos y definiciones). La usa MetodologiaControlador.
 */
class Glosario {

    /** Todos los términos del glosario: filas [termino, definicion]. */
    public static function todos() {
        return LectorCsv::leer(RUTA_BASE . '/datos/apoyo/glosario.csv');
    }
}
