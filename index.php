<?php
/**
 * index.php — Página de Inicio (dashboard) de FinData.
 * En la Fase 3 usará InicioControlador; por ahora solo muestra la plantilla.
 */
require __DIR__ . '/app/nucleo/arranque.php';

$vista = new Vista();
$vista->mostrar('inicio', array('titulo' => 'Inicio', 'activo' => 'inicio'));
