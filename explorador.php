<?php
/**
 * explorador.php — Página del Explorador de FinData.
 * En la Fase 4 usará ExploradorControlador; por ahora solo muestra la plantilla.
 */
require __DIR__ . '/app/nucleo/arranque.php';

$vista = new Vista();
$vista->mostrar('explorador', array('titulo' => 'Explorador', 'activo' => 'explorador'));
