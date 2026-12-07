# Pruebas de interfaz — FinData

Lista para llenar a mano. Marca **Resultado** (OK / Falla) y pega la **Evidencia**
(captura de pantalla) de cada punto.

| # | Qué probar | Cómo | Resultado | Evidencia |
|---|---|---|---|---|
| I1 | Navegación entre las 3 páginas | Clic en Inicio, Explorador, Metodología desde el menú | | |
| I2 | Página activa marcada | La opción actual queda **subrayada en cian** y con `aria-current` | | |
| I3 | Responsivo 375 px (celular) | Reducir el ancho a 375 px: tarjetas y gráficas en una sola columna | | |
| I4 | Responsivo 768 px (tablet) | Revisar a 768 px: el tablero se reacomoda | | |
| I5 | Responsivo 1280 px (escritorio) | Revisar a 1280 px: dos columnas en el dashboard | | |
| I6 | Navegador Chrome | Abrir las 3 páginas en Chrome | | |
| I7 | Navegador Firefox | Abrir las 3 páginas en Firefox | | |
| I8 | Teclado (`:focus-visible`) | Navegar con Tab: los enlaces/campos muestran contorno de foco | | |
| I9 | Sin JavaScript | Desactivar JS: los filtros (GET) y las tablas de datos siguen funcionando; solo faltan las gráficas dibujadas | | |
| I10 | Paleta de colores | Encabezado #0B2D5B, acento #00B4D8, superficie #E6EEF6 | | |
| I11 | Pie de página | Aparece "Fuente: CNBV… corte 202603" en todas las páginas | | |
| I12 | Valores inválidos en la URL | `index.php?desde=9999&g2=abc` → vuelve a valores por defecto, sin error | | |
| I13 | Filtro de región (F2) | En Explorador, elegir "Sur": solo aparecen esas entidades | | |
| I14 | Orden de la tabla T1 | Clic en encabezados: ordena asc/desc | | |
| I15 | Descargar CSV | El archivo se descarga con nombre `findata_<tema>_<metrica>.csv` | | |
| I16 | Buscador del diccionario | Buscar "hipotecario" (con y sin acentos/mayúsculas) devuelve filas | | |
