<?php /* cabecera.php — <head> del documento, apertura del cuerpo e inclusión del menú. */ ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> · FinData</title>
    <link rel="icon" href="assets/img/isotipo_findata.png" type="image/png">
    <link rel="stylesheet" href="assets/css/findata.css">
</head>
<body>
<?php require RUTA_BASE . '/plantillas/base/navegacion.php'; ?>
<main class="contenido">
