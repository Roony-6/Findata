<?php
/**
 * metodologia.php — Página de Metodología de FinData.
 * En la Fase 5 usará MetodologiaControlador; por ahora solo muestra la plantilla.
 */
require __DIR__ . '/app/nucleo/arranque.php';

$vista = new Vista();
$vista->mostrar('metodologia', array('titulo' => 'Metodología', 'activo' => 'metodologia'));
