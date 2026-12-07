# Diagrama de interacción — Navegación y formularios

Navegación entre páginas (menú común) y envíos de formulario (GET).

```mermaid
flowchart LR
    Inicio["Inicio (index.php)"]
    Explorador["Explorador (explorador.php)"]
    Metodologia["Metodología (metodologia.php)"]
    Exportar["exportar.php (CSV)"]

    Inicio -->|menú| Explorador
    Inicio -->|menú| Metodologia
    Explorador -->|menú| Inicio
    Explorador -->|menú| Metodologia
    Metodologia -->|menú| Inicio
    Metodologia -->|menú| Explorador

    Inicio -->|botón Abrir explorador| Explorador
    Explorador -->|botón Descargar CSV| Exportar

    Inicio -. "F1: periodo e indicadores (GET)" .-> Inicio
    Explorador -. "F2/F3/F4 y métrica (GET)" .-> Explorador
    Metodologia -. "buscador del diccionario (GET)" .-> Metodologia
```
