<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stockflow API Docs</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css">
    <style>
        :root {
            color-scheme: light;
            --bg: #f6f7fb;
            --panel: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --border: #e5e7eb;
            --accent: #0f766e;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, sans-serif;
            background: linear-gradient(180deg, #eef2ff 0%, var(--bg) 100%);
            color: var(--text);
        }

        .shell {
            min-height: 100vh;
            padding: 32px;
        }

        .hero {
            max-width: 1100px;
            margin: 0 auto 24px;
            padding: 28px 32px;
            border: 1px solid var(--border);
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.84);
            backdrop-filter: blur(14px);
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.08);
        }

        .eyebrow {
            margin: 0 0 10px;
            color: var(--accent);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: clamp(30px, 4vw, 48px);
            line-height: 1.05;
        }

        .lead {
            margin: 12px 0 0;
            max-width: 72ch;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.65;
        }

        .links {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 18px;
        }

        .links a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text);
            text-decoration: none;
            font-weight: 600;
        }

        .links a.primary {
            background: var(--accent);
            color: #fff;
            border-color: transparent;
        }

        .swagger-wrap {
            max-width: 1100px;
            margin: 0 auto;
            border: 1px solid var(--border);
            border-radius: 24px;
            overflow: hidden;
            background: var(--panel);
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.08);
        }

        #swagger-ui {
            padding: 12px 0 24px;
        }

        .swagger-ui .topbar {
            display: none;
        }
    </style>
</head>
<body>
    <main class="shell">
        <section class="hero">
            <p class="eyebrow">Swagger / API Docs</p>
            <h1>Stockflow API</h1>
            <p class="lead">
                Documentación externa de las rutas creadas por Laravel Breeze para autenticación,
                verificación de correo y recuperación de contraseña.
            </p>
            <div class="links">
                <a class="primary" href="{{ $openapiUrl }}" target="_blank" rel="noreferrer">Abrir OpenAPI YAML</a>
                <a href="/docs/openapi.yaml" target="_blank" rel="noreferrer">Ver especificación cruda</a>
            </div>
        </section>

        <section class="swagger-wrap">
            <div id="swagger-ui"></div>
        </section>
    </main>

    <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
    <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-standalone-preset.js"></script>
    <script>
        function getCookie(name) {
            const value = `; ${document.cookie}`;
            const parts = value.split(`; ${name}=`);

            if (parts.length === 2) {
                return parts.pop().split(';').shift();
            }

            return null;
        }

        window.onload = async function () {
            try {
                await fetch('/sanctum/csrf-cookie', {
                    method: 'GET',
                    credentials: 'include',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
            } catch (error) {
                console.warn('No fue posible inicializar CSRF cookie para Swagger.', error);
            }

            window.ui = SwaggerUIBundle({
                url: @json($openapiUrl),
                dom_id: '#swagger-ui',
                deepLinking: true,
                requestInterceptor: function (req) {
                    req.credentials = 'include';

                    const xsrfToken = getCookie('XSRF-TOKEN');

                    if (xsrfToken) {
                        req.headers['X-XSRF-TOKEN'] = decodeURIComponent(xsrfToken);
                        req.headers['X-Requested-With'] = 'XMLHttpRequest';
                    }

                    return req;
                },
                presets: [
                    SwaggerUIBundle.presets.apis,
                    SwaggerUIStandalonePreset,
                ],
                layout: 'BaseLayout',
            });
        };
    </script>
</body>
</html>
