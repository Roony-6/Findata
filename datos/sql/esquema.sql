-- ============================================================
-- esquema.sql — FinData (corte CNBV 202603)
-- Crea las 5 tablas del modelo relacional (sección 7 del diseño).
-- Motor InnoDB, codificación utf8mb4. Se puede reejecutar: primero borra
-- las tablas (en el orden correcto) y luego las vuelve a crear.
-- Lo usa: phpMyAdmin, la terminal (mysql) o instalar.php.
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS infraestructura_estatal;
DROP TABLE IF EXISTS captacion_estatal;
DROP TABLE IF EXISTS credito_estatal;
DROP TABLE IF EXISTS serie_historica_nacional;
DROP TABLE IF EXISTS entidad_federativa;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- Tabla base: catálogo de entidades federativas (32 estados).
-- Reúne las 8 columnas que se repiten en los 3 CSV estatales.
-- ------------------------------------------------------------
CREATE TABLE entidad_federativa (
    clave_estado              TINYINT UNSIGNED  NOT NULL,
    region                    VARCHAR(30)       NOT NULL,
    estado                    VARCHAR(40)       NOT NULL,
    num_municipios            SMALLINT UNSIGNED NOT NULL,
    poblacion_total           INT UNSIGNED      NOT NULL,
    poblacion_adulta          INT UNSIGNED      NOT NULL,
    poblacion_adulta_mujeres  INT UNSIGNED      NOT NULL,
    poblacion_adulta_hombres  INT UNSIGNED      NOT NULL,
    PRIMARY KEY (clave_estado),
    CONSTRAINT chk_clave_estado CHECK (clave_estado BETWEEN 1 AND 32)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Serie histórica nacional (62 trimestres, 20104T a 20261T).
-- Mide totales del país; NO se relaciona con los estados.
-- Las métricas admiten NULL: la CNBV no reportaba algunas al inicio.
-- ------------------------------------------------------------
CREATE TABLE serie_historica_nacional (
    clave_periodo           CHAR(6)           NOT NULL,
    anio                    SMALLINT UNSIGNED NOT NULL,
    trimestre               CHAR(2)           NOT NULL,
    sucursales              INT UNSIGNED      NULL,
    cajeros                 INT UNSIGNED      NULL,
    tpv                     INT UNSIGNED      NULL,
    establecimientos_tpv    INT UNSIGNED      NULL,
    corresponsales_unicos   INT UNSIGNED      NULL,
    cuentas_celular         INT UNSIGNED      NULL,
    trx_cajeros             INT UNSIGNED      NULL,
    trx_tpv                 INT UNSIGNED      NULL,
    capt_banca_ahorro       INT UNSIGNED      NULL,
    capt_banca_plazo        INT UNSIGNED      NULL,
    capt_banca_total        INT UNSIGNED      NULL,
    cred_banca_personal     INT UNSIGNED      NULL,
    cred_banca_nomina       INT UNSIGNED      NULL,
    cred_banca_hipotecario  INT UNSIGNED      NULL,
    cred_banca_total        INT UNSIGNED      NULL,
    PRIMARY KEY (clave_periodo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Infraestructura estatal (32 filas, 18 métricas, sin nulos).
-- clave_estado es PK y FK hacia entidad_federativa.
-- ------------------------------------------------------------
CREATE TABLE infraestructura_estatal (
    clave_estado             TINYINT UNSIGNED NOT NULL,
    ts_corresponsales        INT UNSIGNED NOT NULL,
    ts_sucursales            INT UNSIGNED NOT NULL,
    ts_cajeros               INT UNSIGNED NOT NULL,
    ts_tpv                   INT UNSIGNED NOT NULL,
    ts_establecimientos_tpv  INT UNSIGNED NOT NULL,
    ts_cuentas_trx_celular   INT UNSIGNED NOT NULL,
    ts_trx_cajeros           INT UNSIGNED NOT NULL,
    ts_trx_tpv               INT UNSIGNED NOT NULL,
    bm_sucursales            INT UNSIGNED NOT NULL,
    bm_cajeros               INT UNSIGNED NOT NULL,
    bm_tpv                   INT UNSIGNED NOT NULL,
    bm_establecimientos_tpv  INT UNSIGNED NOT NULL,
    bm_cuentas_trx_celular   INT UNSIGNED NOT NULL,
    bm_trx_cajeros           INT UNSIGNED NOT NULL,
    bm_trx_tpv               INT UNSIGNED NOT NULL,
    bd_sucursales            INT UNSIGNED NOT NULL,
    bd_cajeros               INT UNSIGNED NOT NULL,
    bd_tpv                   INT UNSIGNED NOT NULL,
    PRIMARY KEY (clave_estado),
    CONSTRAINT fk_infra_entidad FOREIGN KEY (clave_estado)
        REFERENCES entidad_federativa (clave_estado)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Captación estatal (32 filas, 18 métricas, sin nulos).
-- ------------------------------------------------------------
CREATE TABLE captacion_estatal (
    clave_estado          TINYINT UNSIGNED NOT NULL,
    ts_banca_ahorro       INT UNSIGNED NOT NULL,
    ts_banca_plazo        INT UNSIGNED NOT NULL,
    ts_banca_trx_n1       INT UNSIGNED NOT NULL,
    ts_banca_trx_n2       INT UNSIGNED NOT NULL,
    ts_banca_trx_n3       INT UNSIGNED NOT NULL,
    ts_banca_trx_n4       INT UNSIGNED NOT NULL,
    eacp_ahorro           INT UNSIGNED NOT NULL,
    eacp_plazo            INT UNSIGNED NOT NULL,
    eacp_vista            INT UNSIGNED NOT NULL,
    eacp_tarjetas_debito  INT UNSIGNED NOT NULL,
    total_cuentas         INT UNSIGNED NOT NULL,
    bm_ahorro             INT UNSIGNED NOT NULL,
    bm_plazo              INT UNSIGNED NOT NULL,
    bm_trx_n1             INT UNSIGNED NOT NULL,
    bm_trx_n2             INT UNSIGNED NOT NULL,
    bm_trx_n3             INT UNSIGNED NOT NULL,
    bm_trx_n4             INT UNSIGNED NOT NULL,
    bm_tarjetas_debito    INT UNSIGNED NOT NULL,
    PRIMARY KEY (clave_estado),
    CONSTRAINT fk_capt_entidad FOREIGN KEY (clave_estado)
        REFERENCES entidad_federativa (clave_estado)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Crédito estatal (32 filas, 18 métricas, sin nulos).
-- ------------------------------------------------------------
CREATE TABLE credito_estatal (
    clave_estado              TINYINT UNSIGNED NOT NULL,
    ts_banca_tarjetas_credito INT UNSIGNED NOT NULL,
    ts_banca_personal         INT UNSIGNED NOT NULL,
    ts_banca_nomina           INT UNSIGNED NOT NULL,
    ts_banca_abcd             INT UNSIGNED NOT NULL,
    ts_banca_grupal           INT UNSIGNED NOT NULL,
    ts_banca_hipotecario      INT UNSIGNED NOT NULL,
    ts_banca_automotriz       INT UNSIGNED NOT NULL,
    eacp_tarjetas_credito     INT UNSIGNED NOT NULL,
    eacp_consumo              INT UNSIGNED NOT NULL,
    eacp_vivienda             INT UNSIGNED NOT NULL,
    eacp_comercial            INT UNSIGNED NOT NULL,
    total_creditos            INT UNSIGNED NOT NULL,
    bm_tarjetas_credito       INT UNSIGNED NOT NULL,
    bm_personal               INT UNSIGNED NOT NULL,
    bm_nomina                 INT UNSIGNED NOT NULL,
    bm_abcd                   INT UNSIGNED NOT NULL,
    bm_grupal                 INT UNSIGNED NOT NULL,
    bm_hipotecario            INT UNSIGNED NOT NULL,
    PRIMARY KEY (clave_estado),
    CONSTRAINT fk_cred_entidad FOREIGN KEY (clave_estado)
        REFERENCES entidad_federativa (clave_estado)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
