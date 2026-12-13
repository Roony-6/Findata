<?php
/**
 * LectorCsv.php — Lee un archivo CSV y lo devuelve como filas asociativas.
 *
 * Cada fila usa los encabezados de la primera línea como llaves. Se apoya en
 * fopen/fgetcsv/fclose. La usan los modelos que leen datos/apoyo/*.csv
 * (catálogo de métricas, diccionario y glosario).
 */
class LectorCsv {
    /**
     * @param  string $ruta Ruta del archivo CSV.
     * @return array         Lista de filas; cada una es un arreglo asociativo.
     * @throws RuntimeException Si el archivo no se puede abrir.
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
                // Solo se toman las filas bien formadas (mismo número de columnas).
                if (count($fila) === count($encabezado)) {
                    $filas[] = array_combine($encabezado, $fila);
                }
            }
        }
        fclose($manejador);
        return $filas;
    }
}
