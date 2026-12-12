# Registro de Prompts Utilizados

Herramienta: **Claude (Anthropic)**  
Modelo y versión: **Claude Sonnet 5.5**  
Modo de uso: **Chat web (trabajo colaborativo e iterativo: 50 % desarrollo, configuración y pruebas propias / 50 % apoyo con IA en estructura, organización de código y depuración)**

A continuación se registran los prompts reales y representativos utilizados a lo largo de las distintas ramas del proyecto **Soporte TI**, desde la idea inicial hasta las pruebas finales y la documentación:

---

## Fase 1: Idea inicial, arquitectura y base de datos
1. **Estructura de carpetas y separación de capas:**
   > "Tengo que hacer un sistema de gestión de tickets de Soporte TI en PHP 8.2 sin usar frameworks (solo Composer para PSR-4) con una API REST y una interfaz web SPA. Ayúdame a darme una idea de la estructura de carpetas para separar bien controladores, servicios, repositorios y vistas."
2. **Elección del motor de base de datos:**
   > "Para este sistema de tickets necesito manejar estados, fechas de vencimiento SLA, historial de cambios y consecutivos por año. ¿Qué base de datos relacional es mejor utilizar en Windows con PHP 8.2 y cómo configuro la conexión con PDO para que use consultas preparadas y lance excepciones?"
3. **Diseño de tablas y restricciones (`schema.sql`):**
   > "Ayúdame a revisar mi esquema SQL en MariaDB para las tablas `usuarios`, `categorias`, `tecnicos`, `tickets`, `ticket_historial` y `consecutivos_ticket`. Quiero asegurar claves foráneas, índices para filtrar rápido por estado/prioridad y una tabla aparte para llevar el consecutivo por año sin duplicados."
4. **Datos de prueba realistas (`seed.sql`):**
   > "Necesito llenar la base con datos de prueba para demostrar todos los escenarios en la interfaz: usuarios activos e inactivos, 3 técnicos activos (dos con el límite máximo de 5 tickets abiertos/en curso y uno con cupo disponible) y 25 tickets variados que incluyan casos en tiempo, por vencer y con SLA vencido."

---

## Fase 2: Núcleo HTTP, seguridad y manejo de errores
5. **Enrutador y validación de API Key:**
   > "Ayúdame a estructurar un `Router.php` sencillo en PHP 8.2 que soporte rutas dinámicas como `/api/tickets/{numero}` para GET, POST y PATCH, y un middleware `ApiKeyMiddleware.php` que bloquee con `401` cualquier petición que no traiga el header `X-API-Key` válido."
6. **Manejo centralizado de excepciones y logs:**
   > "Quiero que cualquier error en mi API devuelva siempre el mismo formato JSON `{"error":{"code","message","fields"}}` sin mostrar rutas de archivos ni trazas de PHP al usuario, pero guardando el detalle técnico en `logs/app.log`. ¿Cómo organizo `ErrorHandler.php` y las excepciones de dominio?"

---

## Fase 3: Endpoints, reglas de negocio y organización de código
7. **Consulta de usuarios y disponibilidad de técnicos:**
   > "Ayúdame a armar `UsuarioRepository` y `TecnicoRepository` para los endpoints `GET /api/usuarios/{codigo}` y `GET /api/tecnicos`, calculando cuántos tickets activos (`ABIERTO` o `EN CURSO`) tiene cada técnico y devolviendo `disponible: true/false` según el límite de 5."
8. **Creación atómica de tickets y cálculo de SLA:**
   > "Organiza la lógica de `TicketService.php` para crear un ticket dentro de una transacción PDO: validar que el usuario y el técnico existan y estén activos, verificar que el técnico no supere los 5 tickets activos, generar el número `TK-YYYY-000001` con `INSERT ... ON DUPLICATE KEY UPDATE`, calcular `vence_en` según la prioridad y registrar el primer evento en `ticket_historial`."
9. **Organización y ampliación de `TicketRepository.php`:**
   > "Ayúdame a organizar este código de `TicketRepository.php` y agregarle los métodos que faltan para el tablero (`conteoPorEstado` y `contarVencidos`) sin dañar las consultas de listado paginado ni el bloqueo con `SELECT ... FOR UPDATE` que ya tengo."
10. **Reglas de transición de estados y reasignación:**
    > "¿Cómo valido en `TicketService` que un ticket solo pase de `ABIERTO` a `EN CURSO` y de `EN CURSO` a `CERRADO` (exigiendo solución obligatoria de mínimo 10 caracteres al cerrar), devolviendo `409 Conflict` si intentan saltarse un estado o modificar un ticket ya cerrado?"

---

## Fase 4: Interfaz web (SPA) y correcciones en JavaScript
11. **Estructura modular del frontend sin frameworks JS:**
    > "Quiero mantener el frontend ordenado sin mezclar todo el JavaScript en un solo archivo. ¿Cómo divido `api.js`, `tickets.js`, `detalle.js`, `acciones.js` y `tablero.js` usando `fetch` con el header `X-API-Key` y escapando textos para evitar XSS?"
12. **Corregir paginación y eventos en `tickets.js`:**
    > "Corrige este archivo `tickets.js`: ya me carga la tabla con los filtros y colores de SLA, pero me falta completar la función `renderPaginacion` para mostrar el texto 'Mostrando X–Y de N' y que funcionen los botones de página siguiente y anterior."
13. **Modal de detalle, historial y acciones:**
    > "Ayúdame a estructurar `detalle.js` y `acciones.js` para que al hacer clic en una fila se abra el modal con el historial cronológico del ticket, deshabilite en el selector a los técnicos que ya tienen 5/5 tickets (`sin cupo`) y refresque la tabla y los indicadores del tablero sin recargar la página."

---

## Fase 5: Depuración de errores, pruebas y documentación
14. **Depuración de error `404` al registrar nueva ruta:**
    > "Agregué el endpoint `GET /api/resumen` con su servicio y controlador, pero al probarlo con `curl` me sigue devolviendo `404 Ruta no encontrada`. ¿Qué puede estar mal en `public/index.php`?"
15. **Generación de errores controlados para probar `logs/app.log` y códigos HTTP:**
    > "Ayúdame a generar casos de prueba con errores intencionales (JSON malformado, campos inválidos `422`, transición de `ABIERTO` a `CERRADO` `409`, reasignación a técnico lleno `409`, petición sin `X-API-Key` `401` y fallo de conexión en `.env` `500`) para probar que el proyecto responda bien y registre los errores en `logs/app.log`."
16. **Colección Postman y documentación técnica:**
    > "Ayúdame a armar la colección de Postman (`docs/postman/soporte-ti.postman_collection.json`) con variables `{{baseUrl}}` y `{{apiKey}}` que incluya tanto los casos exitosos como todos los casos de error para probar la API rápidamente."