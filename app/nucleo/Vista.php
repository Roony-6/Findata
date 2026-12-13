<?php
/**
 * Vista.php — Renderiza una página completa: cabecera + contenido + pie.
 *
 * Recibe el nombre de una plantilla de página y un arreglo de datos; expone
 * esos datos como variables y ensambla la respuesta HTML. La usan los
 * controladores (o, directamente, las páginas de entrada).
 */
class Vista {
    /**
     * Muestra una página completa ensamblando las plantillas base.
     *
     * @param string $pagina Nombre del archivo en plantillas/paginas/ (sin .php).
     * @param array  $datos  Variables disponibles dentro de la plantilla.
     */
    public function mostrar($pagina, array $datos = array()) {
        // Si no se indican, se derivan el título y la opción de menú activa.
        if (!isset($datos['activo']))  { $datos['activo']  = $pagina; }
        if (!isset($datos['titulo']))  { $datos['titulo']  = ucfirst($pagina); }

        // Las llaves del arreglo pasan a ser variables locales ($titulo, $activo, ...).
        extract($datos, EXTR_SKIP);

        require RUTA_BASE . '/plantillas/base/cabecera.php';
        require RUTA_BASE . '/plantillas/paginas/' . $pagina . '.php';
        require RUTA_BASE . '/plantillas/base/pie.php';
    }
}
