<?php
/**
 * InicioControlador.php — Prepara la página de Inicio (dashboard).
 *
 * Valida los filtros de periodo (F1), reúne los KPI nacionales y las series de
 * las gráficas G1–G4, y entrega todo a la Vista. Lo invoca index.php.
 */
class InicioControlador {

    /** Reúne KPI, series de evolución y top de cobertura, y muestra el dashboard. */
    public function mostrar() {
        // 1) Validar los filtros de periodo e indicadores (F1).
        $f1 = Filtros::f1($_GET);

        // 2) G1: tarjetas KPI (último corte) + población adulta nacional.
        $kpi = SerieNacional::obtenerKpis();
        $tarjetas = array(
            array('etiqueta' => 'Población adulta', 'valor' => Entidad::sumaPoblacionAdulta()),
            array('etiqueta' => 'Sucursales',       'valor' => $this->dato($kpi, 'sucursales')),
            array('etiqueta' => 'Cajeros',          'valor' => $this->dato($kpi, 'cajeros')),
            array('etiqueta' => 'TPV',              'valor' => $this->dato($kpi, 'tpv')),
            array('etiqueta' => 'Corresponsales',   'valor' => $this->dato($kpi, 'corresponsales_unicos')),
        );

        // 3) G2 y G3: series nacionales filtradas por F1.
        $infra    = Filtros::indicadoresInfra();
        $captcred = Filtros::indicadoresCaptCred();
        $graficaG2 = $this->armarSerie('g2', 'G2 · Evolución de la infraestructura',
            $infra[$f1['g2']], SerieNacional::obtenerSerie($f1['g2'], $f1['desde'], $f1['hasta'], $f1['trimestre']));
        $graficaG3 = $this->armarSerie('g3', 'G3 · Evolución de captación y crédito',
            $captcred[$f1['g3']], SerieNacional::obtenerSerie($f1['g3'], $f1['desde'], $f1['hasta'], $f1['trimestre']));

        // 4) G4: top 10 entidades por sucursales por cada 10,000 adultos.
        $graficaG4 = $this->armarTop(Indicador::topCobertura('ts_sucursales', 10));

        // 5) Opciones de los <select> del formulario.
        $anios = array();
        for ($a = Filtros::ANIO_MIN; $a <= Filtros::ANIO_MAX; $a++) { $anios[$a] = (string) $a; }
        $trimestres = array('Todos' => 'Todos', '1T' => '1T', '2T' => '2T', '3T' => '3T', '4T' => '4T');

        // 6) Mostrar la página.
        $vista = new Vista();
        $vista->mostrar('inicio', array(
            'titulo' => 'Inicio', 'activo' => 'inicio',
            'tarjetas' => $tarjetas, 'f1' => $f1,
            'infra' => $infra, 'captcred' => $captcred,
            'anios' => $anios, 'trimestres' => $trimestres,
            'graficaG2' => $graficaG2, 'graficaG3' => $graficaG3, 'graficaG4' => $graficaG4,
        ));
    }

    /** Devuelve un valor del KPI, o null si la columna faltara. */
    private function dato($fila, $clave) {
        return isset($fila[$clave]) ? $fila[$clave] : null;
    }

    /** Convierte filas [clave_periodo, valor] al formato de gráfica de líneas. */
    private function armarSerie($id, $titulo, $etiquetaSerie, $filas) {
        $etiquetas = array();
        $valores = array();
        foreach ($filas as $f) {
            $etiquetas[] = $f['clave_periodo'];
            $valores[] = ($f['valor'] === null) ? null : (int) $f['valor']; // null deja un hueco en la línea
        }
        return array(
            'id' => $id, 'titulo' => $titulo, 'eje' => 'Periodo',
            'datos' => array(
                'tipo' => 'linea', 'etiquetas' => $etiquetas,
                'series' => array(array('nombre' => $etiquetaSerie, 'valores' => $valores)),
                'unidad' => 'registros', 'decimales' => 0,
            ),
        );
    }

    /** Convierte el top de cobertura al formato de barras horizontales. */
    private function armarTop($filas) {
        $etiquetas = array();
        $valores = array();
        foreach ($filas as $f) {
            $etiquetas[] = $f['estado'];
            $valores[] = round((float) $f['tasa'], 1);
        }
        return array(
            'id' => 'g4', 'titulo' => 'G4 · Top 10 por sucursales (por 10,000 adultos)', 'eje' => 'Entidad',
            'datos' => array(
                'tipo' => 'barras_horizontales', 'etiquetas' => $etiquetas,
                'series' => array(array('nombre' => 'Sucursales por 10,000 adultos', 'valores' => $valores)),
                'unidad' => 'por 10,000 adultos', 'decimales' => 1,
            ),
        );
    }
}
