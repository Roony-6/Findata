<div align="center">

<img src="assets/img/logotipo_findata.png" alt="FinData" width="420">

**Analítica financiera, decisiones más inteligentes**

### [▶ Ver el sitio en vivo](https://findata.infinityfreeapp.com/)

</div>

---

## Qué es FinData

La CNBV publica su Base de Datos de Inclusión Financiera en un libro de Excel de 19 hojas, con
encabezados apilados en varias filas y registros agregados intercalados. Ese formato dificulta
consultar la información, compararla entre estados o seguir su evolución en el tiempo.

**FinData** depura cuatro de esas hojas en un modelo relacional y las presenta en un sitio web
navegable: un panel de indicadores nacionales, un explorador filtrable por entidad y una página
de metodología que da trazabilidad a cada dato. Corte de los datos: **marzo 2026 (202603)**.

## Capturas

### Inicio
![Inicio de FinData](docs/capturas/inicio.png)

### Explorador
![Explorador de FinData](docs/capturas/explorador.png)

### Resultados del Explorador
![Resultados del Explorador](docs/capturas/explorador_resultados.png)

### Metodología
![Metodología de FinData](docs/capturas/metodologia.png)

## Funcionalidades

### Inicio (`index.php`)
- Tarjetas de **KPI nacionales** del último corte: sucursales, cajeros, TPV, corresponsales y población adulta.
- **Evolución trimestral** de 20104T a 20261T: infraestructura (G2) y captación/crédito de la banca (G3).
- **Top 10 de cobertura**: entidades con más unidades por cada 10,000 adultos (G4).

### Explorador (`explorador.php`)
- Tres **temas**: Infraestructura, Captación y Crédito.
- **Filtros** por región y por entidad federativa, y selección entre las **54 métricas** del catálogo.
- **Tarjetas de resumen**: total filtrado, promedio por entidad y tasa del grupo (por 10,000 adultos).
- Gráfica **G5** (cobertura por entidad), **G6** (distribución por sector, barras apiladas al 100 %) y
  **tabla ordenable** por columnas.
- **Descarga en CSV** de la consulta actual.

### Metodología (`metodologia.php`)
- Ficha técnica (fuente, corte, serie y archivos).
- **Diccionario de datos** con buscador.
- Notas de **tratamiento de nulos**.
- **Glosario** de términos.

## Stack tecnológico

| Capa | Tecnología | Uso |
|---|---|---|
| Presentación | HTML5, CSS3 | Estructura y estilos, sin frameworks |
| Gráficas | Chart.js 4 (local, en `assets/js/vendor/`) | Dibujo de G2–G6 |
| Lógica | PHP 7.4 o superior (producción en 8.3), MVC ligero | Controladores, modelos y plantillas |
| Datos | MariaDB / MySQL vía PDO | 5 tablas, consultas preparadas |
| Servidor | Apache | `.htaccess` y rutas relativas |


## Datos

- **Fuente:** CNBV, [Bases de Datos de Inclusión Financiera](https://www.gob.mx/cnbv/acciones-y-programas/bases-de-datos-de-inclusion-financiera), corte marzo 2026 (202603).
- **4 archivos CSV:** `historico_nacional`, `infraestructura_estados`, `captacion_estados` y `credito_estados`.
- **5 tablas:** `serie_historica_nacional` (serie trimestral nacional), `entidad_federativa` (32 estados) y las temáticas `infraestructura_estatal`, `captacion_estatal` y `credito_estatal`.
- **Nota:** la suma de las 32 entidades puede diferir ligeramente del total nacional porque la CNBV registra algunas unidades sin estado identificado ("No identificado").

## Estructura del proyecto

```
findata/
├── index.php, explorador.php, metodologia.php, exportar.php   # páginas
├── app/            # MVC ligero: nucleo, modelos, controladores, ayudantes
├── plantillas/     # vistas: base, componentes y paginas
├── assets/         # css, js, js/vendor (Chart.js) e img
├── config/         # config.ejemplo.php (se copia a config.php)
├── datos/          # csv/, apoyo/, sql/ (esquema.sql y datos.sql) y generar_datos.php
├── pruebas/        # pruebas_funcionalidad.php
├── docs/           # FinData_TerceraEntrega.pdf y capturas/
├── .htaccess
└── README.md
```

## Instalación local

**Requisitos:** PHP 7.4 o superior con `pdo_mysql`, MariaDB 10.x o MySQL, y Apache (por ejemplo XAMPP).

1. Copia la carpeta del proyecto a tu servidor web (en XAMPP, dentro de `htdocs/`).
2. Copia la plantilla de configuración y llénala con tus datos:
   ```bash
   cp config/config.ejemplo.php config/config.php
   ```
3. Crea la base de datos e importa los dos SQL, en este orden (phpMyAdmin o terminal):
   ```bash
   mysql -u USUARIO -p BASE < datos/sql/esquema.sql
   mysql -u USUARIO -p BASE < datos/sql/datos.sql
   ```
4. Abre el sitio en el navegador (por ejemplo `http://localhost/findata/`).

> `datos/sql/datos.sql` solo se regenera si cambian los CSV, con `php datos/generar_datos.php`.


## Pruebas

```bash
php pruebas/pruebas_funcionalidad.php
```

Ejecuta **12 pruebas (P1–P12)** contra la base de datos (conteos de registros, KPI de control, suma
estatal, validación de filtros, tasa del grupo, búsqueda del diccionario y exportación CSV) e imprime
una tabla PASA/FALLA. Requiere la base cargada y `config/config.php` configurado.

## Seguridad

- **PDO con consultas preparadas** en todas las consultas a la base.
- **Listas blancas** para los nombres de tabla y columna (en `Filtros` y en el catálogo de métricas);
  nunca se usan directamente los valores de `$_GET`.
- **Escapado de salida** con la función `e()` (`htmlspecialchars`).
- **`.htaccess`** que restringe el acceso web a `app/`, `config/`, `datos/`, `plantillas/` y `pruebas/`.
- `config/config.php` (credenciales reales) queda **fuera del repositorio** (`.gitignore`).

## Documentación

Documento completo del proyecto: [`docs/FinData_TerceraEntrega.pdf`](docs/FinData_TerceraEntrega.pdf).

## Equipo

Proyecto académico del **Instituto Politécnico Nacional — Escuela Superior de Cómputo (ESCOM)**,
Licenciatura en Ciencia de Datos, unidad de aprendizaje *Desarrollo de Aplicaciones Web*, grupo **4AV1**.

- Domínguez Chimal Alan Eduardo
- González Miranda Joseline L.
- Roldán Cruz Roony

## Créditos de datos

Los datos provienen de la **Comisión Nacional Bancaria y de Valores (CNBV)** y son de acceso público.
Este es un proyecto académico, sin fines de lucro.
