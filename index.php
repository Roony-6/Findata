<?php
/**
 * index.php — Página de Inicio (dashboard) de FinData.
 * Carga el arranque, crea su controlador y le pide mostrar la página.
 */
require __DIR__ . '/app/nucleo/arranque.php';

$controlador = new InicioControlador();
$controlador->mostrar();
