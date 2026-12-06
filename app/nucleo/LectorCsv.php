<?php
/**
 * LectorCsv.php — Lee un CSV y devuelve sus filas como arreglos asociativos
 * (cada fila usa los encabezados como llaves).
 * Tema del curso: lectura de archivos con fopen / fgetcsv / fclose.
 * La usan los modelos que leen datos/apoyo/*.csv (diccionario, glosario).
 */
class LectorCsv {
    /**
     * @param  string $ruta ruta del archivo CSV
     * @return array        lista de filas asociativas
     */
    public static function leer($ruta) {
        $filas = array();
        $manejador = fopen($ruta, 'r');
        if ($manejador === false) {
            throw new RuntimeException('No se pudo abrir el CSV: ' . $ruta);
        }
        $encabezado = fgetcsv($manejador, 0, ',', '"', '');
        if ($encabezado !== false) {
            while (($fila = fgetcsv($manejador, 0, ',', '"', '')) !== false) {
                // array_combine une encabezados con valores: ['campo' => 'valor'].
                if (count($fila) === count($encabezado)) {
                    $filas[] = array_combine($encabezado, $fila);
                }
            }
        }
        fclose($manejador);
        return $filas;
    }
}
