-- ============================================================
--  MODELO FÍSICO DE BASE DE DATOS - SISTEMA DE RESTAURANT
--  Motor: Microsoft SQL Server
--  Generado: 2026-07-03
--  Sistema: Pollos Sabor - POS & Gestión de Restaurant
-- ============================================================

USE master;
GO

-- Crear la base de datos (ajusta el nombre si ya existe)
IF NOT EXISTS (SELECT name FROM sys.databases WHERE name = N''RestaurantDB'')
BEGIN
    CREATE DATABASE RestaurantDB
    COLLATE Modern_Spanish_CI_AS;
END
GO

USE RestaurantDB;
GO

-- ============================================================
--  SECCIÓN 1: TABLAS DE CONFIGURACIÓN Y CATÁLOGOS
-- ============================================================

-- Tabla: unidad_medida
CREATE TABLE unidad_medida (
    id_unidad   INT           IDENTITY(1,1) NOT NULL,
    nombre      NVARCHAR(50)  NOT NULL,
    CONSTRAINT PK_unidad_medida PRIMARY KEY (id_unidad),
    CONSTRAINT UQ_unidad_medida_nombre UNIQUE (nombre)
);
GO

-- Tabla: tipo_presentacion
CREATE TABLE tipo_presentacion (
    id_tipo     INT           IDENTITY(1,1) NOT NULL,
    nombre      NVARCHAR(80)  NOT NULL,
    CONSTRAINT PK_tipo_presentacion PRIMARY KEY (id_tipo),
    CONSTRAINT UQ_tipo_presentacion_nombre UNIQUE (nombre)
);
GO

-- Tabla: area_cocina
CREATE TABLE area_cocina (
    id_area     INT           IDENTITY(1,1) NOT NULL,
    nombre      NVARCHAR(80)  NOT NULL,
    CONSTRAINT PK_area_cocina PRIMARY KEY (id_area),
    CONSTRAINT UQ_area_cocina_nombre UNIQUE (nombre)
);
GO

-- Tabla: categoria
CREATE TABLE categoria (
    idcategoria     INT           IDENTITY(1,1) NOT NULL,
    descripcion     NVARCHAR(100) NOT NULL,
    CONSTRAINT PK_categoria PRIMARY KEY (idcategoria)
);
GO

-- Tabla: almacen
CREATE TABLE almacen (
    id_almacen  INT           IDENTITY(1,1) NOT NULL,
    nombre      NVARCHAR(100) NOT NULL,
    direccion   NVARCHAR(200) NULL,
    CONSTRAINT PK_almacen PRIMARY KEY (id_almacen)
);
GO

-- Tabla: perfiles
CREATE TABLE perfiles (
    idperfil    INT             IDENTITY(1,1) NOT NULL,
    nombre      NVARCHAR(100)   NOT NULL,
    permisos    NVARCHAR(MAX)   NULL,
    estado      BIT             NOT NULL DEFAULT 1,
    CONSTRAINT PK_perfiles PRIMARY KEY (idperfil)
);
GO

-- ============================================================
--  SECCIÓN 2: PERSONAS Y USUARIOS
-- ============================================================

-- Tabla: persona
CREATE TABLE persona (
    idpersona   INT           IDENTITY(1,1) NOT NULL,
    nombre      NVARCHAR(100) NOT NULL,
    paterno     NVARCHAR(100) NULL,
    materno     NVARCHAR(100) NULL,
    mail        NVARCHAR(150) NULL,
    telefono    NVARCHAR(20)  NULL,
    CONSTRAINT PK_persona PRIMARY KEY (idpersona)
);
GO

-- Tabla: users
CREATE TABLE users (
    id                  BIGINT          IDENTITY(1,1) NOT NULL,
    name                NVARCHAR(255)   NOT NULL,
    email               NVARCHAR(255)   NOT NULL,
    password            NVARCHAR(255)   NOT NULL,
    rol                 NVARCHAR(50)    NOT NULL DEFAULT ''Empleado'',
    estado              BIT             NOT NULL DEFAULT 1,
    idpersona           INT             NULL,
    idperfil            INT             NULL,
    remember_token      NVARCHAR(100)   NULL,
    email_verified_at   DATETIME2       NULL,
    CONSTRAINT PK_users         PRIMARY KEY (id),
    CONSTRAINT UQ_users_email   UNIQUE (email),
    CONSTRAINT FK_users_persona FOREIGN KEY (idpersona)
        REFERENCES persona(idpersona) ON DELETE SET NULL,
    CONSTRAINT FK_users_perfil  FOREIGN KEY (idperfil)
        REFERENCES perfiles(idperfil) ON DELETE SET NULL,
    CONSTRAINT CHK_users_rol    CHECK (rol IN (''Admin'',''Cajero'',''Mesero'',''Cocinero'',''Empleado'',''Almacenero''))
);
GO

-- Tabla: cliente
CREATE TABLE cliente (
    idpersona       INT           NOT NULL,
    ci_nit          NVARCHAR(20)  NULL,
    celular         NVARCHAR(20)  NULL,
    direccion       NVARCHAR(200) NULL,
    puntos_lealtad  INT           NOT NULL DEFAULT 0,
    CONSTRAINT PK_cliente         PRIMARY KEY (idpersona),
    CONSTRAINT FK_cliente_persona FOREIGN KEY (idpersona)
        REFERENCES persona(idpersona) ON DELETE CASCADE
);
GO

-- ============================================================
--  SECCIÓN 3: PRODUCTOS, MENÚ Y ALMACÉN
-- ============================================================

-- Tabla: producto
CREATE TABLE producto (
    idproducto      INT             IDENTITY(1,1) NOT NULL,
    nombre          NVARCHAR(100)   NOT NULL,
    descripcion     NVARCHAR(300)   NULL,
    idcategoria     INT             NOT NULL,
    imagen          NVARCHAR(255)   NULL,
    es_de_almacen   BIT             NOT NULL DEFAULT 0,
    CONSTRAINT PK_producto           PRIMARY KEY (idproducto),
    CONSTRAINT FK_producto_categoria FOREIGN KEY (idcategoria)
        REFERENCES categoria(idcategoria)
);
GO

-- Tabla: presentacion
CREATE TABLE presentacion (
    id_presentacion INT             IDENTITY(1,1) NOT NULL,
    idproducto      INT             NOT NULL,
    id_tipo         INT             NOT NULL,
    precio_venta    DECIMAL(10,2)   NOT NULL,
    disponible      BIT             NOT NULL DEFAULT 1,
    id_area         INT             NULL,
    imagen          NVARCHAR(255)   NULL,
    CONSTRAINT PK_presentacion           PRIMARY KEY (id_presentacion),
    CONSTRAINT FK_presentacion_producto  FOREIGN KEY (idproducto)
        REFERENCES producto(idproducto) ON DELETE CASCADE,
    CONSTRAINT FK_presentacion_tipo      FOREIGN KEY (id_tipo)
        REFERENCES tipo_presentacion(id_tipo),
    CONSTRAINT FK_presentacion_area      FOREIGN KEY (id_area)
        REFERENCES area_cocina(id_area) ON DELETE SET NULL,
    CONSTRAINT CHK_presentacion_precio   CHECK (precio_venta >= 0)
);
GO

-- Tabla: insumos
CREATE TABLE insumos (
    id_insumo           INT             IDENTITY(1,1) NOT NULL,
    nombre              NVARCHAR(100)   NOT NULL,
    id_unidad           INT             NOT NULL,
    stock_minimo        DECIMAL(10,3)   NOT NULL DEFAULT 0,
    precio_costo_actual DECIMAL(10,2)   NOT NULL DEFAULT 0,
    CONSTRAINT PK_insumos        PRIMARY KEY (id_insumo),
    CONSTRAINT FK_insumos_unidad FOREIGN KEY (id_unidad)
        REFERENCES unidad_medida(id_unidad),
    CONSTRAINT CHK_insumos_stock CHECK (stock_minimo >= 0),
    CONSTRAINT CHK_insumos_costo CHECK (precio_costo_actual >= 0)
);
GO

-- Tabla: insumo_almacen (N:M)
CREATE TABLE insumo_almacen (
    id_insumo       INT             NOT NULL,
    id_almacen      INT             NOT NULL,
    stock_actual    DECIMAL(10,3)   NOT NULL DEFAULT 0,
    CONSTRAINT PK_insumo_almacen     PRIMARY KEY (id_insumo, id_almacen),
    CONSTRAINT FK_insumo_almacen_ins FOREIGN KEY (id_insumo)
        REFERENCES insumos(id_insumo) ON DELETE CASCADE,
    CONSTRAINT FK_insumo_almacen_alm FOREIGN KEY (id_almacen)
        REFERENCES almacen(id_almacen) ON DELETE CASCADE,
    CONSTRAINT CHK_insumo_stock      CHECK (stock_actual >= 0)
);
GO

-- Tabla: receta (N:M - presentacion x insumo)
CREATE TABLE receta (
    id_presentacion     INT             NOT NULL,
    id_insumo           INT             NOT NULL,
    cantidad_requerida  DECIMAL(10,3)   NOT NULL,
    CONSTRAINT PK_receta               PRIMARY KEY (id_presentacion, id_insumo),
    CONSTRAINT FK_receta_presentacion  FOREIGN KEY (id_presentacion)
        REFERENCES presentacion(id_presentacion) ON DELETE CASCADE,
    CONSTRAINT FK_receta_insumo        FOREIGN KEY (id_insumo)
        REFERENCES insumos(id_insumo),
    CONSTRAINT CHK_receta_cantidad     CHECK (cantidad_requerida > 0)
);
GO

-- Tabla: producto_almacen
CREATE TABLE producto_almacen (
    idproducto      INT             NOT NULL,
    id_almacen      INT             NOT NULL,
    stock           DECIMAL(10,3)   NOT NULL DEFAULT 0,
    CONSTRAINT PK_producto_almacen      PRIMARY KEY (idproducto, id_almacen),
    CONSTRAINT FK_prod_almacen_prod     FOREIGN KEY (idproducto)
        REFERENCES producto(idproducto) ON DELETE CASCADE,
    CONSTRAINT FK_prod_almacen_alm      FOREIGN KEY (id_almacen)
        REFERENCES almacen(id_almacen) ON DELETE CASCADE,
    CONSTRAINT CHK_prod_almacen_stock   CHECK (stock >= 0)
);
GO

-- Tabla: menu
CREATE TABLE menu (
    idmenu          INT             IDENTITY(1,1) NOT NULL,
    nombre_menu     NVARCHAR(100)   NOT NULL,
    fecha           DATE            NOT NULL,
    activo          BIT             NOT NULL DEFAULT 1,
    CONSTRAINT PK_menu PRIMARY KEY (idmenu)
);
GO

-- Tabla: lista_menu (N:M)
CREATE TABLE lista_menu (
    idmenu              INT             NOT NULL,
    id_presentacion     INT             NOT NULL,
    stock_diario        INT             NOT NULL DEFAULT 0,
    precio_oferta       DECIMAL(10,2)   NULL,
    CONSTRAINT PK_lista_menu              PRIMARY KEY (idmenu, id_presentacion),
    CONSTRAINT FK_lista_menu_menu         FOREIGN KEY (idmenu)
        REFERENCES menu(idmenu) ON DELETE CASCADE,
    CONSTRAINT FK_lista_menu_presentacion FOREIGN KEY (id_presentacion)
        REFERENCES presentacion(id_presentacion),
    CONSTRAINT CHK_lista_menu_stock       CHECK (stock_diario >= 0),
    CONSTRAINT CHK_lista_menu_precio      CHECK (precio_oferta IS NULL OR precio_oferta >= 0)
);
GO

-- ============================================================
--  SECCIÓN 4: OPERACIONES DEL RESTAURANTE
-- ============================================================

-- Tabla: mesa
CREATE TABLE mesa (
    idmesa          INT             IDENTITY(1,1) NOT NULL,
    descripcion     NVARCHAR(100)   NOT NULL,
    capacidad       INT             NOT NULL DEFAULT 4,
    ubicacion       NVARCHAR(100)   NULL,
    estado_mesa     NVARCHAR(20)    NOT NULL DEFAULT ''Libre'',
    CONSTRAINT PK_mesa         PRIMARY KEY (idmesa),
    CONSTRAINT CHK_mesa_estado CHECK (estado_mesa IN (''Libre'',''Ocupada'',''Reservada'',''Fuera de servicio'')),
    CONSTRAINT CHK_mesa_cap    CHECK (capacidad > 0)
);
GO

-- Tabla: turnocaja
CREATE TABLE turnocaja (
    idturno                 INT             IDENTITY(1,1) NOT NULL,
    idpersona_cajero        INT             NOT NULL,
    fecha_apertura          DATETIME2       NOT NULL DEFAULT GETDATE(),
    fecha_cierre            DATETIME2       NULL,
    monto_base              DECIMAL(10,2)   NOT NULL DEFAULT 0,
    monto_cierre_real       DECIMAL(10,2)   NULL,
    monto_cierre_sistema    DECIMAL(10,2)   NULL,
    diferencia              DECIMAL(10,2)   NULL,
    observaciones           NVARCHAR(500)   NULL,
    estado                  NVARCHAR(20)    NOT NULL DEFAULT ''Abierto'',
    CONSTRAINT PK_turnocaja         PRIMARY KEY (idturno),
    CONSTRAINT FK_turnocaja_cajero  FOREIGN KEY (idpersona_cajero)
        REFERENCES persona(idpersona),
    CONSTRAINT CHK_turnocaja_estado CHECK (estado IN (''Abierto'',''Cerrado'')),
    CONSTRAINT CHK_turnocaja_base   CHECK (monto_base >= 0)
);
GO

-- Tabla: ordenatencion
CREATE TABLE ordenatencion (
    idorden                 INT             IDENTITY(1,1) NOT NULL,
    fecha_hora_apertura     DATETIME2       NOT NULL DEFAULT GETDATE(),
    fecha_hora_cierre       DATETIME2       NULL,
    estado                  NVARCHAR(20)    NOT NULL DEFAULT ''Abierta'',
    montototal              DECIMAL(10,2)   NOT NULL DEFAULT 0,
    idpersona_usuario       INT             NULL,
    idpersona_cliente       INT             NULL,
    idmesa                  INT             NULL,
    nro_comensales          INT             NOT NULL DEFAULT 1,
    tipo_orden              NVARCHAR(20)    NOT NULL DEFAULT ''Mesa'',
    CONSTRAINT PK_ordenatencion          PRIMARY KEY (idorden),
    CONSTRAINT FK_ordenatencion_usuario  FOREIGN KEY (idpersona_usuario)
        REFERENCES persona(idpersona) ON DELETE SET NULL,
    CONSTRAINT FK_ordenatencion_cliente  FOREIGN KEY (idpersona_cliente)
        REFERENCES persona(idpersona),
    CONSTRAINT FK_ordenatencion_mesa     FOREIGN KEY (idmesa)
        REFERENCES mesa(idmesa) ON DELETE SET NULL,
    CONSTRAINT CHK_orden_estado          CHECK (estado IN (''Abierta'',''En proceso'',''Lista'',''Cerrada'',''Anulada'')),
    CONSTRAINT CHK_orden_tipo            CHECK (tipo_orden IN (''Mesa'',''Para llevar'',''Delivery'')),
    CONSTRAINT CHK_orden_total           CHECK (montototal >= 0),
    CONSTRAINT CHK_orden_comensales      CHECK (nro_comensales > 0)
);
GO

-- Tabla: detalle_orden
CREATE TABLE detalle_orden (
    iddetalle               INT             IDENTITY(1,1) NOT NULL,
    idorden                 INT             NOT NULL,
    id_presentacion         INT             NULL,
    idmenu                  INT             NULL,
    cantidad                INT             NOT NULL DEFAULT 1,
    precio_unitario_cobrado DECIMAL(10,2)   NOT NULL,
    subtotal                DECIMAL(10,2)   NOT NULL,
    estado_item             NVARCHAR(20)    NOT NULL DEFAULT ''Pendiente'',
    observaciones           NVARCHAR(300)   NULL,
    CONSTRAINT PK_detalle_orden              PRIMARY KEY (iddetalle),
    CONSTRAINT FK_detalle_orden_orden        FOREIGN KEY (idorden)
        REFERENCES ordenatencion(idorden) ON DELETE CASCADE,
    CONSTRAINT FK_detalle_orden_presentacion FOREIGN KEY (id_presentacion)
        REFERENCES presentacion(id_presentacion),
    CONSTRAINT FK_detalle_orden_menu         FOREIGN KEY (idmenu)
        REFERENCES menu(idmenu) ON DELETE SET NULL,
    CONSTRAINT CHK_detalle_cantidad          CHECK (cantidad > 0),
    CONSTRAINT CHK_detalle_precio            CHECK (precio_unitario_cobrado >= 0),
    CONSTRAINT CHK_detalle_subtotal          CHECK (subtotal >= 0),
    CONSTRAINT CHK_detalle_estado            CHECK (estado_item IN (''Pendiente'',''En preparacion'',''Listo'',''Entregado'',''Cancelado''))
);
GO

-- ============================================================
--  SECCIÓN 5: COCINA (SISTEMA DE COMANDAS)
-- ============================================================

-- Tabla: comanda
CREATE TABLE comanda (
    idcomanda       INT             IDENTITY(1,1) NOT NULL,
    idorden         INT             NOT NULL,
    area_cocina     INT             NULL,
    hora_entrada    DATETIME2       NOT NULL DEFAULT GETDATE(),
    hora_listo      DATETIME2       NULL,
    hora_entregado  DATETIME2       NULL,
    estado          NVARCHAR(20)    NOT NULL DEFAULT ''Pendiente'',
    prioridad       NVARCHAR(10)    NOT NULL DEFAULT ''Normal'',
    observaciones   NVARCHAR(500)   NULL,
    CONSTRAINT PK_comanda            PRIMARY KEY (idcomanda),
    CONSTRAINT FK_comanda_orden      FOREIGN KEY (idorden)
        REFERENCES ordenatencion(idorden) ON DELETE CASCADE,
    CONSTRAINT FK_comanda_area       FOREIGN KEY (area_cocina)
        REFERENCES area_cocina(id_area) ON DELETE SET NULL,
    CONSTRAINT CHK_comanda_estado    CHECK (estado IN (''Pendiente'',''En preparacion'',''Listo'',''Entregado'',''Cancelado'')),
    CONSTRAINT CHK_comanda_prioridad CHECK (prioridad IN (''Normal'',''Alta'',''Urgente''))
);
GO

-- Tabla: item_comanda
CREATE TABLE item_comanda (
    iditemcomanda   INT             IDENTITY(1,1) NOT NULL,
    idcomanda       INT             NOT NULL,
    iddetalle       INT             NOT NULL,
    cantidad        INT             NOT NULL DEFAULT 1,
    estado          NVARCHAR(20)    NOT NULL DEFAULT ''Pendiente'',
    observaciones   NVARCHAR(300)   NULL,
    hora_inicio     DATETIME2       NULL,
    hora_listo      DATETIME2       NULL,
    CONSTRAINT PK_item_comanda         PRIMARY KEY (iditemcomanda),
    CONSTRAINT FK_item_comanda_comanda FOREIGN KEY (idcomanda)
        REFERENCES comanda(idcomanda) ON DELETE CASCADE,
    CONSTRAINT FK_item_comanda_detalle FOREIGN KEY (iddetalle)
        REFERENCES detalle_orden(iddetalle),
    CONSTRAINT CHK_item_cant           CHECK (cantidad > 0),
    CONSTRAINT CHK_item_estado         CHECK (estado IN (''Pendiente'',''En preparacion'',''Listo'',''Cancelado''))
);
GO

-- ============================================================
--  SECCIÓN 6: CAJA Y FACTURACIÓN
-- ============================================================

-- Tabla: pago
CREATE TABLE pago (
    idpago              INT             IDENTITY(1,1) NOT NULL,
    idorden             INT             NOT NULL,
    monto_pagado        DECIMAL(10,2)   NOT NULL,
    metodo_pago         NVARCHAR(30)    NOT NULL DEFAULT ''Efectivo'',
    fecha_pago          DATETIME2       NOT NULL DEFAULT GETDATE(),
    nro_transaccion     NVARCHAR(100)   NULL,
    idturno             INT             NULL,
    CONSTRAINT PK_pago         PRIMARY KEY (idpago),
    CONSTRAINT FK_pago_orden   FOREIGN KEY (idorden)
        REFERENCES ordenatencion(idorden),
    CONSTRAINT FK_pago_turno   FOREIGN KEY (idturno)
        REFERENCES turnocaja(idturno) ON DELETE SET NULL,
    CONSTRAINT CHK_pago_monto  CHECK (monto_pagado > 0),
    CONSTRAINT CHK_pago_metodo CHECK (metodo_pago IN (''Efectivo'',''Tarjeta'',''QR'',''Transferencia''))
);
GO

-- Tabla: factura
CREATE TABLE factura (
    idfactura               INT             IDENTITY(1,1) NOT NULL,
    idorden                 INT             NOT NULL,
    idturno                 INT             NULL,
    nro_factura             NVARCHAR(20)    NULL,
    nro_autorizacion        NVARCHAR(50)    NULL,
    fecha_emision           DATETIME2       NOT NULL DEFAULT GETDATE(),
    fecha_limite_emision    DATE            NULL,
    ci_nit_comprador        NVARCHAR(20)    NOT NULL DEFAULT ''0'',
    razon_social            NVARCHAR(200)   NOT NULL DEFAULT ''S/N'',
    monto_total             DECIMAL(10,2)   NOT NULL,
    descuento               DECIMAL(10,2)   NOT NULL DEFAULT 0,
    monto_base_cf           DECIMAL(10,2)   NULL,
    ice                     DECIMAL(10,2)   NULL,
    iehd                    DECIMAL(10,2)   NULL,
    ipj                     DECIMAL(10,2)   NULL,
    estado                  NVARCHAR(20)    NOT NULL DEFAULT ''Emitida'',
    motivo_anulacion        NVARCHAR(300)   NULL,
    idpersona_cajero        INT             NULL,
    CONSTRAINT PK_factura            PRIMARY KEY (idfactura),
    CONSTRAINT FK_factura_orden      FOREIGN KEY (idorden)
        REFERENCES ordenatencion(idorden),
    CONSTRAINT FK_factura_turno      FOREIGN KEY (idturno)
        REFERENCES turnocaja(idturno) ON DELETE SET NULL,
    CONSTRAINT FK_factura_cajero     FOREIGN KEY (idpersona_cajero)
        REFERENCES persona(idpersona) ON DELETE SET NULL,
    CONSTRAINT CHK_factura_total     CHECK (monto_total >= 0),
    CONSTRAINT CHK_factura_descuento CHECK (descuento >= 0),
    CONSTRAINT CHK_factura_estado    CHECK (estado IN (''Emitida'',''Anulada'',''Pendiente''))
);
GO

-- Tabla: egreso_caja
CREATE TABLE egreso_caja (
    idegresocaja        INT             IDENTITY(1,1) NOT NULL,
    fecha_hora          DATETIME2       NOT NULL DEFAULT GETDATE(),
    monto               DECIMAL(10,2)   NOT NULL,
    concepto            NVARCHAR(300)   NOT NULL,
    idpersona_usuario   INT             NULL,
    comprobante_nro     NVARCHAR(50)    NULL,
    idturno             INT             NOT NULL,
    CONSTRAINT PK_egreso_caja    PRIMARY KEY (idegresocaja),
    CONSTRAINT FK_egreso_usuario FOREIGN KEY (idpersona_usuario)
        REFERENCES persona(idpersona) ON DELETE SET NULL,
    CONSTRAINT FK_egreso_turno   FOREIGN KEY (idturno)
        REFERENCES turnocaja(idturno),
    CONSTRAINT CHK_egreso_monto  CHECK (monto > 0)
);
GO

-- ============================================================
--  SECCIÓN 7: AUDITORÍA
-- ============================================================

-- Tabla: bitacora
CREATE TABLE bitacora (
    idbitacora          BIGINT          IDENTITY(1,1) NOT NULL,
    idpersona_usuario   INT             NULL,
    fecha_hora          DATETIME2       NOT NULL DEFAULT GETDATE(),
    tabla_afectada      NVARCHAR(100)   NOT NULL,
    accion              NVARCHAR(20)    NOT NULL,
    descripcion_cambio  NVARCHAR(MAX)   NULL,
    CONSTRAINT PK_bitacora         PRIMARY KEY (idbitacora),
    CONSTRAINT FK_bitacora_persona FOREIGN KEY (idpersona_usuario)
        REFERENCES persona(idpersona) ON DELETE SET NULL,
    CONSTRAINT CHK_bitacora_accion CHECK (accion IN (''INSERT'',''UPDATE'',''DELETE'',''LOGIN'',''LOGOUT'',''VIEW''))
);
GO

-- ============================================================
--  SECCIÓN 8: ÍNDICES DE OPTIMIZACIÓN
-- ============================================================

CREATE INDEX IX_producto_categoria         ON producto(idcategoria);
CREATE INDEX IX_presentacion_producto      ON presentacion(idproducto);
CREATE INDEX IX_presentacion_tipo          ON presentacion(id_tipo);
CREATE INDEX IX_presentacion_area          ON presentacion(id_area);
CREATE INDEX IX_ordenatencion_estado       ON ordenatencion(estado);
CREATE INDEX IX_ordenatencion_mesa         ON ordenatencion(idmesa);
CREATE INDEX IX_ordenatencion_fecha        ON ordenatencion(fecha_hora_apertura);
CREATE INDEX IX_detalle_orden_orden        ON detalle_orden(idorden);
CREATE INDEX IX_detalle_orden_presentacion ON detalle_orden(id_presentacion);
CREATE INDEX IX_comanda_orden              ON comanda(idorden);
CREATE INDEX IX_comanda_estado             ON comanda(estado);
CREATE INDEX IX_item_comanda_comanda       ON item_comanda(idcomanda);
CREATE INDEX IX_pago_orden                 ON pago(idorden);
CREATE INDEX IX_pago_turno                 ON pago(idturno);
CREATE INDEX IX_factura_orden              ON factura(idorden);
CREATE INDEX IX_turnocaja_cajero           ON turnocaja(idpersona_cajero);
CREATE INDEX IX_turnocaja_estado           ON turnocaja(estado);
CREATE INDEX IX_users_persona              ON users(idpersona);
CREATE INDEX IX_users_perfil               ON users(idperfil);
CREATE INDEX IX_bitacora_fecha             ON bitacora(fecha_hora);
CREATE INDEX IX_bitacora_persona           ON bitacora(idpersona_usuario);
GO

-- ============================================================
--  SECCIÓN 9: DATOS INICIALES (SEED)
-- ============================================================

INSERT INTO unidad_medida (nombre) VALUES
    (N''Kilogramo''),(N''Gramo''),(N''Litro''),(N''Mililitro''),(N''Unidad''),(N''Porcion'');
GO

INSERT INTO tipo_presentacion (nombre) VALUES
    (N''1/4 Porcion''),(N''1/2 Porcion''),(N''Porcion entera''),(N''Familiar''),(N''Personal''),(N''Extra'');
GO

INSERT INTO area_cocina (nombre) VALUES
    (N''Parrilla''),(N''Cocina fria''),(N''Bebidas''),(N''Postres''),(N''Despacho'');
GO

INSERT INTO categoria (descripcion) VALUES
    (N''Pollos y asados''),(N''Guarniciones''),(N''Bebidas''),(N''Postres''),(N''Entradas'');
GO

INSERT INTO almacen (nombre, direccion) VALUES
    (N''Almacen Principal'', N''Local principal - area trasera'');
GO

INSERT INTO perfiles (nombre, permisos, estado) VALUES
    (N''Administrador'', N''["*"]'', 1),
    (N''Cajero'', N''["caja.ver","caja.cobrar","factura.emitir","orden.ver"]'', 1),
    (N''Mesero'', N''["orden.crear","orden.ver","mesa.ver"]'', 1),
    (N''Cocinero'', N''["cocina.ver","cocina.actualizar"]'', 1);
GO

PRINT N'✅ Base de datos RestaurantDB creada exitosamente.';
PRINT N'   Tablas: 22 | Indices: 21 | Datos seed: Incluidos';
GO
