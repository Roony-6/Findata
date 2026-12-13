<?php
/**
 * Formato.php — Da formato a números al estilo mexicano (es-MX).
 *
 * Centraliza el formateo que usan las vistas, por ejemplo
 * numero(1415931) => "1,415,931". Un valor nulo o vacío se muestra como "s/d".
 */
class Formato {
    /** Entero con separador de miles. */
    public static function numero($valor, $decimales = 0) {
        if ($valor === null || $valor === '') { return 's/d'; }
        return number_format((float) $valor, $decimales, '.', ',');
    }

    /** Tasa de cobertura (unidades por cada 10,000 adultos). */
    public static function tasa($valor, $decimales = 1) {
        if ($valor === null || $valor === '') { return 's/d'; }
        return number_format((float) $valor, $decimales, '.', ',');
    }

    /** Porcentaje, añadiendo el símbolo %. */
    public static function porcentaje($valor, $decimales = 1) {
        if ($valor === null || $valor === '') { return 's/d'; }
        return number_format((float) $valor, $decimales, '.', ',') . '%';
    }
}
