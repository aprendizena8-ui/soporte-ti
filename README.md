# Soporte TI - Gestión de tickets

SPA + API REST para registrar, asignar y hacer seguimiento a tickets de soporte.

## Tecnologías
- PHP 8.2 sin framework (PDO, Composer solo para autoload)
- MariaDB / MySQL
- JavaScript (fetch) y Bootstrap 5 por CDN

## Requisitos
PHP 8.1+ con `pdo_mysql`, Composer, MariaDB/MySQL.

## Instalación
```bash
composer install
cp .env.example .env        # en Windows: copy .env.example .env
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql
php -d display_errors=0 -S localhost:8000 -t public public/index.php
```
Abrir http://localhost:8000

## Configuración (`.env`)
`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, `API_KEY`, `APP_TIMEZONE`.

## API
Todas las rutas exigen el header `X-API-Key`; sin él responden 401. Errores con formato único
`{"error":{"code","message","fields"}}`.

| Método | Ruta | Respuestas |
|---|---|---|
| GET | /api/tickets?estado=&prioridad=&tecnico=&q=&page=&per_page= | 200, 422 |
| GET | /api/tickets/{numero} | 200, 404 |
| POST | /api/tickets | 201, 409, 422 |
| PATCH | /api/tickets/{numero}/estado | 200, 404, 409, 422 |
| PATCH | /api/tickets/{numero}/tecnico | 200, 404, 409, 422 |
| GET | /api/usuarios/{codigo} | 200, 404 |
| GET | /api/tecnicos | 200 |
| GET | /api/categorias | 200 |
| GET | /api/resumen | 200 |

Ejemplos:
```bash
curl -H "X-API-Key: cambia-esta-clave" "http://localhost:8000/api/tickets?estado=ABIERTO"
curl -X POST http://localhost:8000/api/tickets -H "X-API-Key: cambia-esta-clave" \
  -H "Content-Type: application/json" \
  -d '{"usuario_codigo":"USR001","categoria_id":3,"descripcion":"No hay red en la oficina","prioridad":"Alta","tecnico_id":1}'
curl -X PATCH http://localhost:8000/api/tickets/TK-2026-000024/estado -H "X-API-Key: cambia-esta-clave" \
  -H "Content-Type: application/json" -d '{"estado":"EN CURSO","observacion":"Iniciando"}'
curl -X PATCH http://localhost:8000/api/tickets/TK-2026-000012/tecnico -H "X-API-Key: cambia-esta-clave" \
  -H "Content-Type: application/json" -d '{"tecnico_id":3}'
```
Colección Postman: `docs/postman/soporte-ti.postman_collection.json`.

## Decisiones técnicas
- **Consecutivo seguro:** tabla `consecutivos_ticket` con `INSERT ... ON DUPLICATE KEY UPDATE` dentro de una transacción.
- **Atomicidad:** estado/técnico e historial se guardan en una sola transacción con `FOR UPDATE`.
- **Limitación conocida:** la API key se inyecta en la página; en producción se usaría login y sesión.

## Estrategia de ramas
`main` solo recibe código estable mediante `merge --no-ff`. Cada funcionalidad va en su rama
(`feature/*`, `fix/*`, `docs/*`). Las ramas no se eliminan ni se reescribe el historial.

## Convención de commits
Conventional Commits: `feat:`, `fix:`, `docs:`, `refactor:`, `test:`, `chore:`.
