# Pruebas Implementadas

## Suite feature de catalogo

Archivos:

- `tests/Feature/Api/BrandCrudTest.php`
- `tests/Feature/Api/ProductCrudTest.php`

## Escenarios cubiertos

### Marcas

- Creacion de marca (`201`).
- Bloqueo de eliminacion de marca con productos asociados (`422`).
- Eliminacion de marca despues de eliminar sus productos (`204`, soft delete).
- Restauracion de marca eliminada (`200`).

### Productos

- Creacion de producto (`201`).
- Eliminacion de producto (`204`, soft delete).
- Restauracion de producto eliminado (`200`).

## Regla de negocio validada

- El sistema protege integridad del catalogo impidiendo eliminar marcas referenciadas.

## Comandos utiles

Ejecutar pruebas de catalogo:

```bash
php artisan test tests/Feature/Api/BrandCrudTest.php tests/Feature/Api/ProductCrudTest.php
```

Ejecutar toda la suite:

```bash
php artisan test
```

Ejecutar seeders:

```bash
php artisan db:seed
```
