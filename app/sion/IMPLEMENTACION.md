# Implementacion Backend

## Dominio implementado

Se implemento el dominio de catalogo con dos entidades principales:

- Marca (`Brand`)
- Producto (`Product`)

Relaciones:

- Una marca tiene muchos productos (`Brand hasMany Product`).
- Un producto pertenece a una marca (`Product belongsTo Brand`).

## Modelo de datos

### Tabla `brands`

- `id`
- `name` (string, obligatorio)
- `reference` (string unico, obligatorio)
- `created_at`, `updated_at`
- `deleted_at` (soft delete)

### Tabla `products`

- `id`
- `name` (string, obligatorio)
- `unit_of_measure` (`Unidad|Display|Caja`)
- `observations` (texto, obligatorio)
- `brand_id` (FK a `brands`)
- `inventory_quantity` (entero >= 0)
- `created_at`, `updated_at`
- `deleted_at` (soft delete)

## Estructura por capas

### Modelos

- `app/Models/Brand.php`
- `app/Models/Product.php`

Responsabilidades:

- Definir atributos asignables.
- Definir relaciones Eloquent.

### Requests (validacion)

- `app/Http/Requests/Brand/StoreBrandRequest.php`
- `app/Http/Requests/Brand/UpdateBrandRequest.php`
- `app/Http/Requests/Product/StoreProductRequest.php`
- `app/Http/Requests/Product/UpdateProductRequest.php`

Responsabilidades:

- Validar tipos de campo.
- Asegurar obligatoriedad de campos.
- Restringir formatos y unicidad.

### Resources (salida API)

- `app/Http/Resources/BrandResource.php`
- `app/Http/Resources/ProductResource.php`

Responsabilidades:

- Estandarizar respuesta JSON.
- Exponer solo campos de contrato.

### Servicios (logica de negocio)

- `app/Services/BrandService.php`
- `app/Services/ProductService.php`

Responsabilidades:

- Encapsular logica de dominio.
- Centralizar CRUD y reglas de negocio.

Regla clave implementada:

- No se permite eliminar una marca que aun tenga productos asociados.
- Eliminacion logica (soft delete) para marcas y productos.
- Restauracion de marcas y productos eliminados logicamente.

### Controladores API

- `app/Http/Controllers/Api/BrandController.php`
- `app/Http/Controllers/Api/ProductController.php`

Responsabilidades:

- Orquestar request -> servicio -> resource.
- Devolver codigos HTTP correctos (`201`, `204`, `422`).

## Seeders

- `database/seeders/BrandSeeder.php`
- `database/seeders/ProductSeeder.php`

Objetivo:

- Poblar base con marcas y productos iniciales para pruebas y desarrollo.

## Rutas

Registradas en `routes/api.php` como `apiResource`:

- `brands`
- `products`
- `POST /api/brands/{id}/restore`
- `POST /api/products/{id}/restore`

## Convenciones aplicadas

- Validaciones por FormRequest.
- Respuestas por JsonResource.
- Logica de dominio fuera del controlador.
- Pruebas feature para comportamiento critico.
