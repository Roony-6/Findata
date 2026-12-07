# FinData

> Analítica financiera, decisiones más inteligentes.

Aplicación web escolar (IPN ESCOM, Desarrollo de Aplicaciones Web) que muestra la
inclusión financiera en México con datos públicos de la **CNBV**, corte **marzo 2026
(202603)**. Hecha con **HTML5, CSS3, PHP (compatible desde 7.4) y MariaDB vía PDO**.
El único JavaScript es para dibujar las gráficas con **Chart.js**.

---

## 1. Requisitos

- **PHP 7.4 o superior** con la extensión `pdo_mysql`.
- **MariaDB 10.x** (o MySQL equivalente).
- **Apache** con `mod_rewrite` (recomendado, para que el `.htaccess` proteja las carpetas).

## 2. Estructura de carpetas

```
findata/
├── index.php, explorador.php, metodologia.php   # páginas
├── exportar.php, instalar.php                    # descarga CSV e instalador
├── app/           núcleo (Conexion, Vista, LectorCsv), modelos, controladores, ayudantes
├── plantillas/    base (cabecera, navegación, pie), componentes y páginas
├── assets/        css/findata.css, js/graficas.js, js/vendor/chart.umd.min.js, img/
├── config/        config.ejemplo.php (plantilla) y config.php (real, NO se versiona)
├── datos/         csv/ (4 CSV), apoyo/ (diccionario, catálogo, glosario), sql/ (esquema y datos)
├── pruebas/       pruebas_funcionalidad.php y pruebas_interfaz.md
└── docs/          documento de diseño y diagramas (Mermaid)
```

## 3. Desarrollo local

Opción **XAMPP** (recomendada, usa Apache y respeta el `.htaccess`):
1. Copia la carpeta `findata/` dentro de `htdocs`.
2. Arranca Apache y MySQL desde el panel de XAMPP.
3. Abre `http://localhost/findata/`.

Opción **servidor embebido de PHP** (rápida para probar; no aplica `.htaccess`):
```bash
cd findata
php -S localhost:8000
# abre http://localhost:8000/
```

## 4. Configuración

Copia la plantilla y pon tus datos reales:
```bash
cp config/config.ejemplo.php config/config.php
```
Edita `config/config.php`: `host`, `puerto`, `base`, `usuario`, `contrasena`,
`modo` (`desarrollo` muestra errores; `produccion` los oculta) y `token_instalador`.
**`config.php` nunca se sube a Git/GitHub** (lo ignora `.gitignore`).

## 5. Generar `datos.sql` (solo si cambian los CSV)

```bash
php datos/generar_datos.php
```
Lee los 4 CSV, corre las validaciones **V1–V9** y, si todo pasa, reescribe
`datos/sql/datos.sql`. Si alguna validación falla, se detiene y explica cuál.

## 6. Instalar la base de datos (tres vías)

Primero crea la base y un usuario (una sola vez):
```sql
CREATE DATABASE findata CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'findata'@'localhost' IDENTIFIED BY 'TuContraseña';
GRANT ALL PRIVILEGES ON findata.* TO 'findata'@'localhost';
FLUSH PRIVILEGES;
```

- **a) phpMyAdmin:** importa primero `datos/sql/esquema.sql` y luego `datos/sql/datos.sql`.
- **b) Terminal:**
  ```bash
  mysql -u findata -p findata < datos/sql/esquema.sql
  mysql -u findata -p findata < datos/sql/datos.sql
  ```
- **c) Solo FTP:** abre `instalar.php?token=TU_TOKEN` (el de `config.php`). Ejecuta los
  dos archivos, muestra las verificaciones V1–V9 contra la base y te pide **borrar
  `instalar.php`** al terminar. Si el token no coincide, responde 403.

## 7. Subir al servidor por FTP/FileZilla

1. Conéctate por SFTP/FTP y sube **el contenido de `findata/`** a la carpeta web
   (p. ej. `/var/www/html/findata/`). Como las rutas son relativas, funciona también
   dentro de una subcarpeta.
2. En FileZilla activa **Servidor → Forzar mostrar archivos ocultos** para que suba
   el `.htaccess` (es la protección de seguridad).
3. Crea en el servidor `config/config.php` con las credenciales del servidor y
   `modo = 'produccion'`. **No subas** `config.php` de pruebas con `modo desarrollo`.
4. No subas la carpeta `.git/`.
5. Instala la base por cualquiera de las 3 vías y, si usaste `instalar.php`, **bórralo**.

## 8. Correr las pruebas

```bash
php pruebas/pruebas_funcionalidad.php
```
Imprime una tabla PASA/FALLA (P1–P12) y escribe `pruebas/resultados.txt`.
Las pruebas de interfaz se llenan a mano en `pruebas/pruebas_interfaz.md`.

## 9. Solución de problemas comunes

- **Acentos raros (�):** asegúrate de que la base use `utf8mb4` y que `config.php`
  apunte a ella; el proyecto fuerza `charset=utf8mb4` en la conexión.
- **Error de conexión:** revisa host, usuario, contraseña y que la base `findata`
  exista. Con `modo = 'desarrollo'` verás el mensaje exacto.
- **Página en blanco:** suele ser un error de PHP oculto; pon `modo = 'desarrollo'`
  para verlo, o revisa el log de Apache.
- **Se ve el listado de archivos en vez de la página:** asegúrate de abrir la carpeta
  correcta (`.../findata/`) y de que exista `index.php`.
- **Las gráficas no aparecen:** revisa que `assets/js/vendor/chart.umd.min.js` se haya
  subido. Si falta, descárgalo una vez desde
  `https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js`.
