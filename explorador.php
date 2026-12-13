<?php
/**
 * explorador.php — Página de entrada del Explorador.
 *
 * Patrón MVC: incluye el arranque, crea el controlador y delega en él.
 */
require __DIR__ . '/app/nucleo/arranque.php';

$controlador = new ExploradorControlador();
$controlador->mostrar();
