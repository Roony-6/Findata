<?php
/**
 * MetodologiaControlador.php — Prepara la página de Metodología.
 *
 * Reúne la ficha técnica, la estructura de los CSV, el buscador del diccionario,
 * las notas de nulos y el glosario, y los entrega a la Vista. Lo invoca metodologia.php.
 */
class MetodologiaControlador {

    /** Valida la búsqueda del diccionario y arma la página. */
    public function mostrar() {
        // Buscador del diccionario (formulario GET): texto y tabla.
        $q = isset($_GET['q']) ? trim($_GET['q']) : '';
        $tablas = Diccionario::tablas();
        $tablaSel = isset($_GET['tabla']) ? $_GET['tabla'] : 'Todas';
        if ($tablaSel !== 'Todas' && !in_array($tablaSel, $tablas, true)) { $tablaSel = 'Todas'; }

        $vista = new Vista();
        $vista->mostrar('metodologia', array(
            'titulo' => 'Metodología', 'activo' => 'metodologia',
            'q' => $q, 'tablaSel' => $tablaSel, 'tablas' => $tablas,
            'resultados' => Diccionario::buscar($q, $tablaSel),
            'estructura' => Metodologia::estructuraCsv(),
            'glosario'   => Glosario::todos(),
        ));
    }
}
