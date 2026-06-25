# Swagger / API Docs

Documentación externa de las rutas de autenticación creadas por Laravel Breeze en este proyecto.

## Acceso

Archivo principal: [openapi.yaml](app/sion/openapi.yaml)

## Alcance

Esta carpeta contiene únicamente documentación externa, sin anotaciones dentro del código.

## Endpoints documentados

- `POST /register`
- `POST /login`
- `POST /forgot-password`
- `POST /reset-password`
- `GET /verify-email/{id}/{hash}`
- `POST /email/verification-notification`
- `POST /logout`
- `GET /api/user`

## Base URL

- API local: `http://localhost:8000`
- Frontend local: `http://localhost:3000`

## Notas de autenticación

- Los endpoints de sesión usan cookies de Laravel/Sanctum.
- Las rutas protegidas requieren sesión válida y, si aplica, encabezado `X-XSRF-TOKEN`.
- La verificación de correo redirige al frontend configurado en `FRONTEND_URL`.
