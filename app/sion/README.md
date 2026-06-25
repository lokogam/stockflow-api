# Documentacion Tecnica Stockflow API

Esta carpeta concentra la documentacion externa del backend Laravel.

## Archivos de documentacion

- `openapi.yaml`: especificacion OpenAPI/Swagger.
- `IMPLEMENTACION.md`: resumen funcional de modelos, migraciones, servicios, requests, resources y controladores.
- `API-CRUD.md`: detalle de endpoints CRUD de marcas y productos.
- `PRUEBAS.md`: pruebas implementadas y escenarios cubiertos.

## Base URL

- Local: `http://localhost:8000`
- Produccion: `https://stockflow-api-production-b61f.up.railway.app`

## Swagger UI

- Vista web: `/docs`
- YAML crudo: `/docs/openapi.yaml`

## Notas importantes

- No se usa documentacion embebida en codigo (anotaciones PHP).
- Las reglas de negocio clave estan en la capa de servicios.
- La eliminacion de marcas con productos asociados esta bloqueada por logica de dominio.
