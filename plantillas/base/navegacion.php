<?php
/*
 * navegacion.php — Encabezado con la marca "FinData" y el menú principal.
 * La página activa lleva aria-current="page", que el CSS usa para subrayarla.
 */
$paginas = array(
    'inicio'      => array('etiqueta' => 'Inicio',      'archivo' => 'index.php'),
    'explorador'  => array('etiqueta' => 'Explorador',  'archivo' => 'explorador.php'),
    'metodologia' => array('etiqueta' => 'Metodología', 'archivo' => 'metodologia.php'),
);
$activo = isset($activo) ? $activo : '';
?>
<header class="encabezado">
    <div class="encabezado__contenido">
        <!-- La marca va en texto: el logotipo PNG es azul marino y no contrasta aquí. -->
        <a class="marca" href="index.php">
            <span class="marca__fin">Fin</span><span class="marca__data">Data</span>
        </a>
        <nav aria-label="Principal">
            <ul class="menu">
                <?php foreach ($paginas as $clave => $p): ?>
                    <li>
                        <a class="menu__enlace" href="<?= e($p['archivo']) ?>"
                           <?= $activo === $clave ? 'aria-current="page"' : '' ?>>
                            <?= e($p['etiqueta']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</header>
