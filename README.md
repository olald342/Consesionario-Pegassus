# Consesionario-Pegassus

Catálogo de autos deportivos y coupés con consulta de inventario y precios. Proyecto de la asignatura Aplicaciones Web (E-APW-2), grupo 401.

## Vista previa

https://olald342.github.io/Consesionario-Pegassus/public/

## Dominio y entidades

| Entidad del curso | Equivalente en mi proyecto |
|---|---|
| Categoria | Categoría de vehículo (Coupé, Deportivo, etc.) |
| Producto | Auto / Vehículo |
| Cliente / Usuario | Comprador / Cliente |
| Pedido + DetallePedido | Cotización / Solicitud de compra + Detalle de vehículos |

## Estructura

    Consesionario-Pegassus/
    ├── datos/
    │   └── datos.json
    ├── docs/
    │   ├── capturas/
    │   ├── checklist-ux.md
    │   ├── laboratorio-de-fallas.md
    │   └── revision-codigo-limpio.md
    ├── public/
    │   ├── assets/css/estilos.css
    │   ├── agregar-producto.php
    │   ├── contacto.php
    │   ├── index.php
    │   ├── producto-detalle.php
    │   └── productos.php
    ├── src/
    │   ├── datos/RepositorioProductos.php
    │   ├── modelos/
    │   │   ├── Categoria.php
    │   │   └── Producto.php
    │   └── utilidades/vistas.php
    └── README.md

## Estado

Unidad II (front end) completa. Unidad III (back end en PHP con POO y consumo de JSON - U3S07) completa.

## Cómo ejecutarlo

Para levantar el servidor local desde la raíz del repositorio, ejecuta en la terminal:

```bash
php -d display_errors=1 -d error_reporting=E_ALL -S localhost:8000 -t public