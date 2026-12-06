<?php
/**
 * Formato.php — Da formato a los números al estilo es-MX (separador de miles).
 * La usan las vistas: numero(1415931) => "1,415,931".
 */
class Formato {
    /** Número entero con separador de miles. */
    public static function numero($valor, $decimales = 0) {
        if ($valor === null || $valor === '') { return 's/d'; }
        return number_format((float) $valor, $decimales, '.', ',');
    }

    /** Tasa de cobertura (por cada 10,000 adultos), con decimales. */
    public static function tasa($valor, $decimales = 1) {
        if ($valor === null || $valor === '') { return 's/d'; }
        return number_format((float) $valor, $decimales, '.', ',');
    }

    /** Porcentaje con el símbolo %. */
    public static function porcentaje($valor, $decimales = 1) {
        if ($valor === null || $valor === '') { return 's/d'; }
        return number_format((float) $valor, $decimales, '.', ',') . '%';
    }
}
