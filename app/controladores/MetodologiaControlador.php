<?php
/**
 * MetodologiaControlador.php — Prepara la página de Metodología: ficha técnica,
 * estructura de los CSV, buscador del diccionario, notas de nulos y glosario.
 * Lo llama metodologia.php.
 */
class MetodologiaControlador {

    public function mostrar() {
        // Buscador del diccionario (formulario GET).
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
