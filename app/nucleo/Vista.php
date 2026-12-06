<?php
/**
 * Vista.php — Arma la página final: cabecera + plantilla de página + pie.
 * La usan los controladores (o, por ahora, directamente las páginas de entrada).
 */
class Vista {
    /**
     * Muestra una página completa.
     * @param string $pagina nombre del archivo en plantillas/paginas/ (sin .php)
     * @param array  $datos  variables que quedan disponibles dentro de la plantilla
     */
    public function mostrar($pagina, array $datos = array()) {
        // Valores por defecto para el menú y el título.
        if (!isset($datos['activo']))  { $datos['activo']  = $pagina; }
        if (!isset($datos['titulo']))  { $datos['titulo']  = ucfirst($pagina); }

        // Convierte las llaves del arreglo en variables ($titulo, $activo, ...).
        extract($datos, EXTR_SKIP);

        require RUTA_BASE . '/plantillas/base/cabecera.php';
        require RUTA_BASE . '/plantillas/paginas/' . $pagina . '.php';
        require RUTA_BASE . '/plantillas/base/pie.php';
    }
}
