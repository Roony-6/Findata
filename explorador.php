<?php
/**
 * explorador.php — Página de Explorador de FinData.
 * Carga el arranque, crea su controlador y le pide mostrar la página.
 */
require __DIR__ . '/app/nucleo/arranque.php';

$controlador = new ExploradorControlador();
$controlador->mostrar();
