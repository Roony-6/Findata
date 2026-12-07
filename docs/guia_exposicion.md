# Guía de exposición — FinData

Qué abrir, qué decir y qué responder al profesor. Sigue el orden de arriba hacia abajo.

---

## 0. Frase de arranque (30 segundos)

> "FinData es una aplicación web que toma los datos públicos de inclusión financiera
> de la CNBV (corte marzo 2026) y los convierte en un panel navegable. Está hecha con
> HTML, CSS y PHP con MariaDB por PDO; el único JavaScript es para las gráficas.
> Tiene tres páginas: Inicio, Explorador y Metodología."

---

## 1. Inicio (dashboard) — `index.php`

**Qué mostrar:**
1. Las **tarjetas KPI** (población adulta, sucursales, cajeros, TPV, corresponsales del
   último trimestre, 20261T).
2. El **formulario de periodo (F1)**: cambia el indicador de G2 a "Cuentas ligadas a
   celular" y da *Aplicar* → la línea **empieza más tarde** porque ese dato no se
   reportaba al inicio (los nulos quedan como huecos).
3. **G4**: top 10 estados por cobertura (sucursales por cada 10,000 adultos).

**Qué decir:**
> "Los indicadores nacionales salen de la serie histórica; las comparativas entre
> estados usan las 32 entidades. La **tasa de cobertura** (por 10,000 adultos) permite
> comparar estados de distinto tamaño, no solo el total."

**Concepto del curso aquí:** CSS `grid` con `grid-template-areas`, pseudoelemento
`::before` (la marca de color del KPI), formulario GET validado en PHP.

---

## 2. Explorador — `explorador.php`

**Qué mostrar:**
1. Cambia de **pestaña** (Infraestructura / Captación / Crédito).
2. Elige **Región = Sur** y aplica → solo esas entidades; aparecen los **totales por
   región** y la **tabla T1**.
3. Haz clic en el encabezado **"Tasa /10,000"** para **ordenar**.
4. **G6**: elige la métrica **"Corresponsales"** → aparece el aviso *"solo existe para
   un sector"* (demuestra que la app maneja los casos límite).
5. Pulsa **Descargar CSV**.

**Qué decir:**
> "Los filtros son formularios GET que se validan en el servidor contra listas blancas.
> La métrica elegida solo puede ser una de las 54 del catálogo; nunca se usa el texto de
> la URL como nombre de columna. La descarga usa `fputcsv`."

**Concepto del curso aquí:** PDO con consultas **preparadas**, listas blancas
(seguridad), `fputcsv` a `php://output`, barras apiladas al 100 %.

---

## 3. Metodología — `metodologia.php`

**Qué mostrar:**
1. El **índice lateral** "Contenido" (se queda fijo al hacer scroll).
2. El **buscador del diccionario**: escribe "hipotecario" → encuentra sus campos.
3. El **glosario** y las **notas de nulos**.

**Qué decir:**
> "Toda la metodología sale de archivos de apoyo, no está escrita a mano. La búsqueda
> ignora acentos y mayúsculas."

**Concepto del curso aquí:** `position: sticky`, lectura de CSV con
`fopen`/`fgetcsv`/`fclose`, escapado de salida con `e()` (prueba a buscar `<script>` y
verás que no se ejecuta).

---

## 4. "Detrás de cámaras" (si piden ver código)

- **Arquitectura MVC ligero:** cada página carga `app/nucleo/arranque.php`, crea su
  **controlador** y llama `mostrar()`. El controlador pide datos a los **modelos**
  (que consultan por `Conexion`, un PDO único) y los pasa a la **Vista**.
- **Seguridad:** `config/config.php` fuera de Git; `.htaccess` bloquea `app/`, `config/`,
  `datos/`, etc.; todo se escapa con `e()`; nombres de columna solo desde listas blancas.
- **Diagramas:** `docs/diagramas/clases.md`, `secuencia_explorador.md`, `interaccion.md`.
- **Pruebas:** `php pruebas/pruebas_funcionalidad.php` → 12/12 en verde (P1–P12).

---

## 5. Preguntas típicas del profesor y respuesta corta

- **¿De dónde salen los datos?** De 4 CSV de la CNBV (corte 202603) cargados en 5 tablas
  de MariaDB; ningún número está escrito a mano.
- **¿Cómo evitas inyección SQL?** Consultas preparadas con PDO y, para los nombres de
  tabla/columna, listas blancas del catálogo; lo que llega por la URL nunca se usa como
  nombre de columna. *(Demuéstralo: `?metrica=DROP TABLE` vuelve a la métrica por defecto.)*
- **¿Funciona sin JavaScript?** Sí; solo se pierden las gráficas dibujadas. Los filtros
  son GET y cada gráfica trae su tabla de datos en un `<details>`.
- **¿Por qué "tasa por 10,000 adultos"?** Para comparar entidades de distinto tamaño;
  un total absoluto siempre favorece a las más pobladas.
- **¿Por qué la suma de estados no es igual al total nacional?** La CNBV registra algunas
  unidades sin estado identificado; la diferencia es mínima (p. ej. 7 sucursales en 20261T).
- **¿Qué pasa con los nulos?** Indican que la variable aún no se reportaba; se conservan y
  las gráficas inician cada serie en su primer trimestre con dato.
- **¿Es PHP moderno?** Es compatible desde PHP 7.4 y corre sin problemas en PHP 8.

---

## 6. Mapa rápido: tema del curso → dónde está

| Tema | Dónde verlo |
|---|---|
| Variables CSS y paleta | `assets/css/findata.css` (`:root`) |
| `grid` / `grid-template-areas` | `.tablero` (dashboard) |
| `flexbox` | encabezado y menú |
| `position: sticky` | encabezado e índice de Metodología |
| pseudoclases / pseudoelementos | `:hover`, `:focus-visible`, `:nth-child(even)`, `::before`, `::after` |
| media queries | final de `findata.css` |
| `fopen`/`fgetcsv`/`fclose` | `app/nucleo/LectorCsv.php`, `datos/generar_datos.php` |
| `file_put_contents` | `datos/generar_datos.php`, `pruebas/pruebas_funcionalidad.php` |
| `fputcsv` a `php://output` | `app/controladores/ExploradorControlador.php` (`exportar`) |
| Formularios con validación en servidor | `app/ayudantes/Filtros.php` |
| POO, `require_once`, plantillas | `app/` y `plantillas/` |
| JS mínimo (gráficas) | `assets/js/graficas.js` |
