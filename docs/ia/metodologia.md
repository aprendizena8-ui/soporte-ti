# Metodología de Trabajo con IA

## 1. Herramienta y Configuración Utilizada
- **Plataforma:** Claude (interfaz web de chat)
- **Modelo y versión:** Claude Sonnet 5.5
- **Enfoque de trabajo:** Desarrollo colaborativo e iterativo (**50 % diseño, configuración, codificación y pruebas propias / 50 % apoyo técnico con IA**).

---

## 2. Distribución de Responsabilidades

### Aporte propio (Desarrollo, configuración e integración)
- **Análisis de requerimientos y reglas de negocio:** Definición del flujo de estados (`ABIERTO -> EN CURSO -> CERRADO`), límite máximo de 5 tickets activos por técnico, cálculo de tiempos de SLA por prioridad y auditoría completa de cambios en `ticket_historial`.
- **Configuración del entorno local:** Instalación y puesta en marcha de PHP 8.2 CLI, Composer, MariaDB 13.1 en Windows, carga de `schema.sql` y `seed.sql`, y gestión de variables sensibles en `.env` (excluido en `.gitignore`).
- **Control de versiones en Git:** Creación y gestión manual de todas las ramas (`feature/*` y `docs/*`), redacción de commits atómicos bajo *Conventional Commits* e integración controlada hacia `main` mediante `git merge --no-ff` sin eliminar historial.
- **Codificación directa y pruebas:** Implementación de módulos base, revisión de cada archivo generado, ejecución de pruebas HTTP con `curl.exe` y Postman, y verificación funcional en navegador.

### Apoyo recibido de la IA (Consultas, revisión y depuración)
- **Orientación de arquitectura:** Contraste de ideas para estructurar carpetas bajo PSR-4 sin framework y selección de MariaDB con PDO.
- **Aceleración y organización de código:** Generación de plantillas iniciales para clases repetitivas (repositorios, controladores, módulos JS y colección Postman) y reorganización de métodos dentro de archivos existentes como `TicketRepository.php`.
- **Revisión de patrones críticos:** Validación de consultas transaccionales con `SELECT ... FOR UPDATE` y generación de consecutivos anuales sin colisiones mediante `INSERT ... ON DUPLICATE KEY UPDATE`.
- **Depuración puntual:** Diagnóstico de errores específicos durante el desarrollo (como rutas `404` por orden de registro en `public/index.php`, funciones incompletas de paginación en `tickets.js` y simulación de errores para validar `logs/app.log`).

---

## 3. Ciclo de Trabajo Aplicado por Rama

1. **Planteamiento de la rama:** Se definía el objetivo de la rama (`feature/base-de-datos`, `feature/api-tickets`, `feature/ui-tabla-filtros`, etc.) y los archivos involucrados.
2. **Construcción e iteración:** Se escribía el código base o se solicitaba a la IA una propuesta estructural para luego adaptarla a las convenciones del proyecto.
3. **Verificación sintáctica y funcional:** Antes de cada commit se ejecutaba `php -l` para validar sintaxis, se levantaba el servidor embebido (`php -S localhost:8000 -t public public/index.php`) y se probaban los endpoints o vistas en navegador.
4. **Corrección mediante logs y consola:** Ante cualquier respuesta inesperada (`404`, `409`, `422` o `500`), se revisaban la salida de consola de Windows, las herramientas de desarrollo del navegador (DevTools) y el archivo `logs/app.log` para identificar la causa raíz antes de realizar el `merge --no-ff` hacia `main`.