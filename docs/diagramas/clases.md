# Diagrama de clases — FinData

Clases reales de `app/` (núcleo, modelos, controladores y ayudantes) y sus relaciones.

```mermaid
classDiagram
    class Conexion {
      +obtener() PDO
    }
    class Vista {
      +mostrar(pagina, datos)
    }
    class LectorCsv {
      +leer(ruta) array
    }
    class SerieNacional {
      +obtenerKpis() array
      +obtenerSerie(ind, desde, hasta, trim) array
    }
    class Entidad {
      +sumaPoblacionAdulta() int
      +listar() array
      +clavesPorRegion(region) array
    }
    class Indicador {
      +topCobertura(metrica, limite) array
      +consultaEstatal(tabla, col, region, claves) array
      +consultaColumnas(tabla, cols, region, claves) array
    }
    class CatalogoMetricas {
      +tablaDe(tema) string
      +porTema(tema) array
      +existe(tema, id) bool
      +opcionesPorTema(tema) array
    }
    class Diccionario {
      +buscar(q, tabla) array
      +tablas() array
    }
    class Glosario {
      +todos() array
    }
    class Metodologia {
      +estructuraCsv() array
    }
    class Filtros {
      +f1(get) array
      +explorador(get) array
    }
    class Formato {
      +numero(v, dec) string
      +tasa(v, dec) string
    }
    class InicioControlador {
      +mostrar()
    }
    class ExploradorControlador {
      +mostrar()
      +exportar()
    }
    class MetodologiaControlador {
      +mostrar()
    }

    InicioControlador --> Filtros
    InicioControlador --> SerieNacional
    InicioControlador --> Entidad
    InicioControlador --> Indicador
    InicioControlador --> Vista
    ExploradorControlador --> Filtros
    ExploradorControlador --> CatalogoMetricas
    ExploradorControlador --> Indicador
    ExploradorControlador --> Entidad
    ExploradorControlador --> Vista
    MetodologiaControlador --> Diccionario
    MetodologiaControlador --> Glosario
    MetodologiaControlador --> Metodologia
    MetodologiaControlador --> Vista
    SerieNacional --> Conexion
    Entidad --> Conexion
    Indicador --> Conexion
    Metodologia --> Conexion
    CatalogoMetricas --> LectorCsv
    Diccionario --> LectorCsv
    Glosario --> LectorCsv
    Filtros ..> CatalogoMetricas
    Filtros ..> Entidad
```
