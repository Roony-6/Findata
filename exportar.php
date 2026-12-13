<?php
/**
 * exportar.php — Punto de entrada para la descarga en CSV del Explorador.
 *
 * Reutiliza los mismos filtros (GET) y delega en ExploradorControlador::exportar(),
 * que escribe el CSV con fputcsv hacia php://output.
 */
require __DIR__ . '/app/nucleo/arranque.php';

$controlador = new ExploradorControlador();
$controlador->exportar();
