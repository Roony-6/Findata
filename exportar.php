<?php
/**
 * exportar.php — Descarga en CSV de la consulta actual del Explorador.
 * Usa los mismos filtros (GET) y escribe con fputcsv hacia php://output.
 */
require __DIR__ . '/app/nucleo/arranque.php';

$controlador = new ExploradorControlador();
$controlador->exportar();
