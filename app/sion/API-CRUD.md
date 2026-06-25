# API CRUD de Catalogo

## Marcas

### Crear marca

- Metodo: `POST`
- Ruta: `/api/brands`
- Body requerido:

```json
{
  "name": "Sony",
  "reference": "SON-001"
}
```

- Respuesta exitosa: `201`

### Listar marcas

- Metodo: `GET`
- Ruta: `/api/brands`
- Query opcional: `per_page`
- Respuesta: `200`

### Ver marca

- Metodo: `GET`
- Ruta: `/api/brands/{id}`
- Respuesta: `200`

### Actualizar marca

- Metodo: `PUT/PATCH`
- Ruta: `/api/brands/{id}`
- Body requerido: igual a creacion
- Respuesta: `200`

### Eliminar marca

- Metodo: `DELETE`
- Ruta: `/api/brands/{id}`
- Respuesta exitosa: `204` (soft delete)
- Regla de negocio: si tiene productos, devuelve `422`.

### Restaurar marca

- Metodo: `POST`
- Ruta: `/api/brands/{id}/restore`
- Respuesta: `200`

## Productos

### Crear producto

- Metodo: `POST`
- Ruta: `/api/products`
- Body requerido:

```json
{
  "name": "iPhone 15",
  "unit_of_measure": "Unidad",
  "observations": "Equipo premium.",
  "brand_id": 1,
  "inventory_quantity": 10
}
```

- Respuesta exitosa: `201`

### Listar productos

- Metodo: `GET`
- Ruta: `/api/products`
- Query opcional: `per_page`
- Respuesta: `200`

### Ver producto

- Metodo: `GET`
- Ruta: `/api/products/{id}`
- Respuesta: `200`

### Actualizar producto

- Metodo: `PUT/PATCH`
- Ruta: `/api/products/{id}`
- Body requerido: igual a creacion
- Respuesta: `200`

### Eliminar producto

- Metodo: `DELETE`
- Ruta: `/api/products/{id}`
- Respuesta exitosa: `204` (soft delete)

### Restaurar producto

- Metodo: `POST`
- Ruta: `/api/products/{id}/restore`
- Respuesta: `200`

## Validaciones relevantes

### Marca

- `name`: requerido, string, max 150.
- `reference`: requerido, string, max 60, `alpha_dash`, unico.

### Producto

- `name`: requerido, string, max 180.
- `unit_of_measure`: requerido, valores permitidos `Unidad|Display|Caja`.
- `observations`: requerido, string.
- `brand_id`: requerido, entero, debe existir en `brands`.
- `inventory_quantity`: requerido, entero, minimo `0`.
