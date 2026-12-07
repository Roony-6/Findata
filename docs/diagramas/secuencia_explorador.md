# Diagrama de secuencia — Explorador

Qué ocurre cuando el usuario aplica filtros en el Explorador.

```mermaid
sequenceDiagram
    actor U as Usuario
    participant P as explorador.php
    participant C as ExploradorControlador
    participant F as Filtros
    participant Cat as CatalogoMetricas
    participant I as Indicador
    participant Cx as Conexion
    participant DB as MariaDB
    participant V as Vista
    participant JS as graficas.js

    U->>P: GET explorador.php?tema&region&metrica&entidades
    P->>C: mostrar()
    C->>F: explorador($_GET)
    F->>Cat: existe(tema, metrica)
    F-->>C: filtros validados (lista blanca)
    C->>Cat: tablaDe(tema)
    C->>I: consultaEstatal(tabla, metrica, region, claves)
    I->>Cx: obtener()
    Cx->>DB: SELECT ... (consulta preparada)
    DB-->>I: filas
    I-->>C: filas
    C->>C: resúmenes, G5, G6 y orden de T1
    C->>V: mostrar('explorador', datos)
    V-->>U: HTML (resúmenes, tablas y canvas)
    U->>JS: la página termina de cargar
    JS->>JS: lee [data-grafica] y dibuja con Chart.js
```
