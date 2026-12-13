<?php
/**
 * index.php — Página de entrada de Inicio (dashboard).
 *
 * Patrón MVC: incluye el arranque, crea el controlador y delega en él.
 */
require __DIR__ . '/app/nucleo/arranque.php';

$controlador = new InicioControlador();
$controlador->mostrar();
