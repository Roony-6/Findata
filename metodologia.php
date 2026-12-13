<?php
/**
 * metodologia.php — Página de entrada de Metodología.
 *
 * Patrón MVC: incluye el arranque, crea el controlador y delega en él.
 */
require __DIR__ . '/app/nucleo/arranque.php';

$controlador = new MetodologiaControlador();
$controlador->mostrar();
