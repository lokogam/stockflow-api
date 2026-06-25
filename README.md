# Stockflow API - Catalogo de Marcas y Productos

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql)
![Sanctum](https://img.shields.io/badge/Auth-Sanctum-0EA5E9)
![OpenAPI](https://img.shields.io/badge/OpenAPI-3.1-85EA2D)

API REST construida con Laravel para la administracion de un catalogo de marcas y productos.

Incluye:
- Autenticacion con Breeze API + Sanctum
- CRUD completo para marcas y productos
- Soft delete y restauracion
- Validaciones por FormRequest
- Documentacion Swagger/OpenAPI externa
- Pruebas feature para reglas criticas

## Tabla de Contenidos

- [Arquitectura](#arquitectura)
- [Modelo de Datos](#modelo-de-datos)
- [Endpoints](#endpoints)
- [Reglas de Negocio](#reglas-de-negocio)
- [Instalacion](#instalacion)
- [Documentacion API](#documentacion-api)
- [Pruebas](#pruebas)
- [Estructura del Proyecto](#estructura-del-proyecto)

## Arquitectura

### Backend
- Framework: Laravel 12
- Lenguaje: PHP 8.2+
- Base de datos: MySQL
- Autenticacion: Laravel Sanctum (Breeze API)

### Capas implementadas
- Controllers: orquestan HTTP
- Requests: validan entrada
- Services: encapsulan logica de negocio
- Resources: normalizan salida JSON
- Models: relaciones Eloquent

## Modelo de Datos

```mermaid
erDiagram
	Brand ||--o{ Product : has

	Brand {
		int id PK
		string name
		string reference
		datetime deleted_at
		datetime created_at
		datetime updated_at
	}

	Product {
		int id PK
		string name
		enum unit_of_measure
		text observations
		int brand_id FK
		int inventory_quantity
		datetime deleted_at
		datetime created_at
		datetime updated_at
	}
```

## Endpoints

### Auth (Breeze API)

| Metodo | Endpoint | Descripcion |
|--------|----------|-------------|
| POST | `/register` | Registro |
| POST | `/login` | Inicio de sesion |
| POST | `/forgot-password` | Solicitar reset |
| POST | `/reset-password` | Confirmar reset |
| GET | `/verify-email/{id}/{hash}` | Verificar correo |
| POST | `/email/verification-notification` | Reenviar verificacion |
| POST | `/logout` | Cerrar sesion |

### Brands

| Metodo | Endpoint | Descripcion |
|--------|----------|-------------|
| GET | `/api/brands` | Listar marcas |
| POST | `/api/brands` | Crear marca |
| GET | `/api/brands/{id}` | Ver marca |
| PUT/PATCH | `/api/brands/{id}` | Actualizar marca |
| DELETE | `/api/brands/{id}` | Eliminar marca (soft delete) |
| POST | `/api/brands/{id}/restore` | Restaurar marca |

### Products

| Metodo | Endpoint | Descripcion |
|--------|----------|-------------|
| GET | `/api/products` | Listar productos |
| POST | `/api/products` | Crear producto |
| GET | `/api/products/{id}` | Ver producto |
| PUT/PATCH | `/api/products/{id}` | Actualizar producto |
| DELETE | `/api/products/{id}` | Eliminar producto (soft delete) |
| POST | `/api/products/{id}/restore` | Restaurar producto |

## Reglas de Negocio

- No se puede eliminar una marca que tenga productos asociados (`422`).
- Eliminaciones de marcas y productos son logicas (soft delete).
- Se permite restaurar registros eliminados logicamente.
- Errores API retornan JSON (incluyendo `401`, `403`, `404`, `405`, `419`, `422`).

## Instalacion

1. Instalar dependencias:

```bash
composer install
```

2. Copiar entorno:

```bash
cp .env.example .env
```

3. Configurar `.env` (DB y URLs):

```env
APP_URL=http://localhost:8000
FRONTEND_URL=http://localhost:3000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stockflow-api
DB_USERNAME=root
DB_PASSWORD=
```

4. Preparar aplicacion:

```bash
php artisan key:generate
php artisan migrate
php artisan db:seed
```

5. Levantar servidor:

```bash
php artisan serve
```

## Documentacion API

- Swagger UI: `http://localhost:8000/docs`
- OpenAPI YAML: `http://localhost:8000/docs/openapi.yaml`

Documentacion tecnica adicional:
- [app/sion/IMPLEMENTACION.md](app/sion/IMPLEMENTACION.md)
- [app/sion/API-CRUD.md](app/sion/API-CRUD.md)
- [app/sion/PRUEBAS.md](app/sion/PRUEBAS.md)

## Pruebas

Ejecutar todo:

```bash
php artisan test
```

Ejecutar solo pruebas API de catalogo:

```bash
php artisan test tests/Feature/Api/BrandCrudTest.php tests/Feature/Api/ProductCrudTest.php
```

## Estructura del Proyecto

```text
stockflow-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/
│   │   ├── Requests/Brand/
│   │   ├── Requests/Product/
│   │   └── Resources/
│   ├── Models/
│   ├── Services/
│   └── sion/                 # Documentacion externa
├── database/
│   ├── migrations/
│   └── seeders/
├── routes/
│   ├── api.php
│   └── web.php
└── tests/Feature/Api/
```
## 👨‍💻 Desarrollado por

- LinkedIn: [Duvan Gamboa](https://www.linkedin.com/in/duvan-gamboa-5193951b2/)  
- Email: [duvangamboa8@gmail.com](mailto:duvangamboa8@gmail.com)
- Web: [Duvan-Gamboa](https://lokogam.github.io/Duvan-Gamboa/)
