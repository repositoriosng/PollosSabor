# Esquema de la base de datos

A continuación un resumen de las tablas principales y un diagrama ER en Mermaid.

## Tablas principales (campos clave)

- persona
  - PK: idpersona
  - nombre, paterno, materno, mail, telefono

- users
  - PK: id
  - FK: idpersona -> persona.idpersona
  - name, email, password, rol, estado

- categoria
  - PK: idcategoria
  - descripcion

- producto
  - PK: idproducto
  - FK: idcategoria -> categoria.idcategoria
  - nombre, descripcion, imagen

- tipo_presentacion
  - PK: id_tipo
  - nombre

- area_cocina
  - PK: id_area
  - nombre

- presentacion
  - PK: id_presentacion
  - FK: idproducto -> producto.idproducto
  - FK: id_tipo -> tipo_presentacion.id_tipo
  - FK: id_area -> area_cocina.id_area
  - precio_venta, disponible, imagen

- menu
  - PK: idmenu
  - nombre_menu, fecha, activo

- lista_menu (pivot)
  - idmenu (FK) -> menu.idmenu
  - id_presentacion (FK) -> presentacion.id_presentacion
  - stock_diario, precio_oferta

- unidad_medida
  - PK: id_unidad
  - nombre

- insumos
  - PK: id_insumo
  - FK: id_unidad -> unidad_medida.id_unidad
  - nombre, stock_minimo, precio_costo_actual

- almacen
  - PK: id_almacen
  - nombre, ubicacion (según modelo/migración)

- insumo_almacen (pivot)
  - id_insumo -> insumos.id_insumo
  - id_almacen -> almacen.id_almacen
  - stock_actual (pivot)

- ordenatencion
  - PK: idorden
  - FK: idmesa -> mesa.idmesa
  - idpersona_usuario, idpersona_cliente, fecha_hora_apertura, fecha_hora_cierre, estado, montototal

- detalle_orden
  - PK: iddetalle
  - FK: idorden -> ordenatencion.idorden
  - FK: id_presentacion -> presentacion.id_presentacion
  - cantidad, precio_unitario_cobrado, subtotal, observaciones

- comanda
  - PK: idcomanda
  - FK: idorden -> ordenatencion.idorden
  - area_cocina, hora_entrada, hora_listo, estado, prioridad, observaciones

- item_comanda
  - PK: iditemcomanda
  - FK: idcomanda -> comanda.idcomanda
  - FK: iddetalle -> presentacion.id_presentacion
  - cantidad, estado, observaciones

- mesa
  - PK: idmesa
  - descripcion, capacidad, ubicacion, estado_mesa

## Diagrama ER (Mermaid)

```mermaid
erDiagram
    PERSONA {
        int idpersona PK
        string nombre
    }
    USERS {
        int id PK
        int idpersona FK
        string email
    }
    CATEGORIA {
        int idcategoria PK
        string descripcion
    }
    PRODUCTO {
        int idproducto PK
        int idcategoria FK
        string nombre
    }
    TIPO_PRESENTACION {
        int id_tipo PK
        string nombre
    }
    AREA_COCINA {
        int id_area PK
        string nombre
    }
    PRESENTACION {
        int id_presentacion PK
        int idproducto FK
        int id_tipo FK
        int id_area FK
        decimal precio_venta
    }
    MENU {
        int idmenu PK
        string nombre_menu
    }
    LISTA_MENU {
        int idmenu FK
        int id_presentacion FK
        int stock_diario
    }
    UNIDAD_MEDIDA {
        int id_unidad PK
        string nombre
    }
    INSUMOS {
        int id_insumo PK
        int id_unidad FK
        string nombre
    }
    ALMACEN {
        int id_almacen PK
        string nombre
    }
    INSUMO_ALMACEN {
        int id_insumo FK
        int id_almacen FK
        int stock_actual
    }
    ORDENATENCION {
        int idorden PK
        int idmesa FK
    }
    DETALLE_ORDEN {
        int iddetalle PK
        int idorden FK
        int id_presentacion FK
        int cantidad
    }
    COMANDA {
        int idcomanda PK
        int idorden FK
    }
    ITEM_COMANDA {
        int iditemcomanda PK
        int idcomanda FK
        int iddetalle FK
    }
    MESA {
        int idmesa PK
        string descripcion
    }

    PERSONA ||--|| USERS : "tiene"
    CATEGORIA ||--o{ PRODUCTO : "tiene"
    PRODUCTO ||--o{ PRESENTACION : "tiene"
    TIPO_PRESENTACION ||--o{ PRESENTACION : "catalogo"
    AREA_COCINA ||--o{ PRESENTACION : "asignada"
    PRESENTACION ||--o{ LISTA_MENU : "incluye"
    MENU ||--o{ LISTA_MENU : "compuesto"
    UNIDAD_MEDIDA ||--o{ INSUMOS : "usa"
    INSUMOS }|--|{ ALMACEN : "stock en"
    ORDENATENCION ||--o{ DETALLE_ORDEN : "tiene"
    PRESENTACION ||--o{ DETALLE_ORDEN : "referencia"
    ORDENATENCION ||--o{ COMANDA : "genera"
    COMANDA ||--o{ ITEM_COMANDA : "tiene"
    PRESENTACION ||--o{ ITEM_COMANDA : "referencia"
    MESA ||--o{ ORDENATENCION : "ocupada_por"

```

---

Si querés, puedo:

- exportar este diagrama como SVG/PNG, o
- generar un HTML con el diagrama embebido para abrir localmente, o
- intentar conectarme a la base de datos en tu entorno para leer las tablas reales en vez de usar migraciones/modelos.

Dime cuál prefieres. 