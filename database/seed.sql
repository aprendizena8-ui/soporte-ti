USE soporte_ti;
SET time_zone = '-05:00';

INSERT INTO categorias (nombre) VALUES ('Hardware'), ('Software'), ('Red'), ('Otro');

INSERT INTO usuarios (codigo, nombre, cargo, area, activo) VALUES
('USR001', 'Ana María Rojas',     'Analista contable',    'Contabilidad',   1),
('USR002', 'Carlos Pérez',        'Jefe de ventas',       'Comercial',      1),
('USR003', 'Luisa Fernanda Díaz', 'Asistente de RR.HH.',  'Talento Humano', 1),
('USR004', 'Jorge Ramírez',       'Coordinador logístico','Logística',      1),
('USR005', 'Marta Gómez',         'Secretaria',           'Gerencia',       1),
('USR006', 'Andrés Castillo',     'Ejecutivo comercial',  'Comercial',      1),
('USR007', 'Paula Herrera',       'Tesorera',             'Finanzas',       1),
('USR008', 'Diego Torres',        'Auxiliar de bodega',   'Logística',      1),
('USR009', 'Sofía Martínez',      'Analista de compras',  'Compras',        1),
('USR010', 'Ricardo Vargas',      'Contador',             'Contabilidad',   0),
('USR011', 'Natalia Suárez',      'Recepcionista',        'Administración', 1),
('USR012', 'Felipe Ortiz',        'Auditor interno',      'Auditoría',      1);

INSERT INTO tecnicos (nombre, activo) VALUES
('Camilo Duarte',   1),
('Valentina Mora',  1),
('Sebastián Rincón',1),
('Hernán Beltrán',  0);

INSERT INTO consecutivos_ticket (anio, ultimo) VALUES (YEAR(NOW()), 25);

-- ===== TICKETS =====
-- Numero: TK-<año actual>-<consecutivo>. Columnas: numero, usuario, categoria, tecnico, descripcion, prioridad, estado, solucion, creado_en, vence_en (provisional)

INSERT INTO tickets (numero, usuario_id, categoria_id, tecnico_id, descripcion, prioridad, estado, solucion, creado_en, vence_en) VALUES
-- CERRADOS (1-11)
(CONCAT('TK-',YEAR(NOW()),'-000001'), 1, 1, 1, 'El monitor del puesto no enciende desde ayer en la mañana', 'Media', 'CERRADO', 'Se reemplazó el cable HDMI defectuoso', DATE_SUB(NOW(), INTERVAL 24000 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000002'), 2, 2, 2, 'No abre el sistema de facturación, muestra error de licencia', 'Alta', 'CERRADO', 'Se reactivó la licencia en el servidor', DATE_SUB(NOW(), INTERVAL 22800 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000003'), 3, 3, 3, 'Sin conexión a internet en el área de Talento Humano', 'Alta', 'CERRADO', 'Se reinició el switch del piso 2', DATE_SUB(NOW(), INTERVAL 21000 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000004'), 4, 1, 4, 'La impresora de logística atasca el papel constantemente', 'Baja', 'CERRADO', 'Se limpió el rodillo y se cambió el tóner', DATE_SUB(NOW(), INTERVAL 19200 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000005'), 5, 2, 1, 'Necesito instalar el paquete de Office en mi equipo nuevo', 'Baja', 'CERRADO', 'Se instaló Office y se activó la licencia', DATE_SUB(NOW(), INTERVAL 18000 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000006'), 6, 4, 2, 'Solicito acceso a la carpeta compartida del área comercial', 'Media', 'CERRADO', 'Se otorgaron permisos de lectura y escritura', DATE_SUB(NOW(), INTERVAL 15600 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000007'), 7, 3, 3, 'El Wi-Fi de la sala de juntas se cae cada pocos minutos', 'Media', 'CERRADO', 'Se cambió el canal del access point', DATE_SUB(NOW(), INTERVAL 14400 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000008'), 8, 1, 4, 'El teclado derrama líquido y varias teclas no responden', 'Baja', 'CERRADO', 'Se entregó un teclado de reemplazo', DATE_SUB(NOW(), INTERVAL 12000 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000009'), 9, 2, 2, 'El correo corporativo no sincroniza en el celular', 'Media', 'CERRADO', 'Se reconfiguró la cuenta en el dispositivo', DATE_SUB(NOW(), INTERVAL 10200 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000010'), 11, 3, 3, 'No hay acceso a la VPN desde la casa del usuario', 'Alta', 'CERRADO', 'Se restableció el certificado de la VPN', DATE_SUB(NOW(), INTERVAL 8400 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000011'), 12, 4, 1, 'Solicito préstamo de un proyector para una capacitación', 'Baja', 'CERRADO', 'Se prestó el proyector y se devolvió', DATE_SUB(NOW(), INTERVAL 7200 MINUTE), NOW()),
-- ACTIVOS (12-25)
(CONCAT('TK-',YEAR(NOW()),'-000012'), 1, 2, 1, 'El programa contable se cierra solo al generar reportes', 'Baja', 'EN CURSO', NULL, DATE_SUB(NOW(), INTERVAL 5760 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000013'), 3, 1, 2, 'El mouse inalámbrico se desconecta con frecuencia', 'Baja', 'ABIERTO', NULL, DATE_SUB(NOW(), INTERVAL 3480 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000014'), 4, 3, 3, 'Lentitud extrema en la red de la bodega principal', 'Media', 'EN CURSO', NULL, DATE_SUB(NOW(), INTERVAL 2400 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000015'), 5, 2, 2, 'Actualizar el antivirus de los equipos de gerencia', 'Media', 'ABIERTO', NULL, DATE_SUB(NOW(), INTERVAL 1800 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000016'), 2, 3, 1, 'Caída total de la red en el área comercial', 'Alta', 'EN CURSO', NULL, DATE_SUB(NOW(), INTERVAL 1500 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000017'), 6, 2, 2, 'Error al exportar la cotización a PDF en el CRM', 'Media', 'EN CURSO', NULL, DATE_SUB(NOW(), INTERVAL 1140 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000018'), 7, 1, 3, 'El computador de tesorería no inicia, pantalla negra', 'Alta', 'ABIERTO', NULL, DATE_SUB(NOW(), INTERVAL 600 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000019'), 8, 4, 3, 'Solicito cambio de contraseña del usuario de dominio', 'Baja', 'EN CURSO', NULL, DATE_SUB(NOW(), INTERVAL 480 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000020'), 9, 2, 1, 'No puedo abrir los archivos de Excel compartidos', 'Media', 'ABIERTO', NULL, DATE_SUB(NOW(), INTERVAL 300 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000021'), 11, 3, 1, 'El servidor de archivos no responde a varios usuarios', 'Alta', 'EN CURSO', NULL, DATE_SUB(NOW(), INTERVAL 210 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000022'), 12, 4, 3, 'Solicito configurar firma institucional en el correo', 'Baja', 'ABIERTO', NULL, DATE_SUB(NOW(), INTERVAL 120 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000023'), 1, 1, 2, 'La impresora del piso 3 no reconoce los cartuchos', 'Media', 'EN CURSO', NULL, DATE_SUB(NOW(), INTERVAL 90 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000024'), 2, 2, 2, 'El sistema de ventas no permite guardar pedidos nuevos', 'Alta', 'ABIERTO', NULL, DATE_SUB(NOW(), INTERVAL 60 MINUTE), NOW()),
(CONCAT('TK-',YEAR(NOW()),'-000025'), 4, 3, 1, 'Sin señal de red en el puesto de despachos', 'Alta', 'EN CURSO', NULL, DATE_SUB(NOW(), INTERVAL 20 MINUTE), NOW());

-- Fecha límite según SLA de cada prioridad (Alta 4h, Media 24h, Baja 72h)
UPDATE tickets
SET vence_en = DATE_ADD(creado_en, INTERVAL
      CASE prioridad WHEN 'Alta' THEN 4 WHEN 'Media' THEN 24 ELSE 72 END HOUR);

-- Los cerrados se cerraron 3 horas después de crearse
UPDATE tickets SET cerrado_en = DATE_ADD(creado_en, INTERVAL 3 HOUR) WHERE estado = 'CERRADO';

-- ===== HISTORIAL =====
-- 1) Creación de todos los tickets
INSERT INTO ticket_historial (ticket_id, estado_anterior, estado_nuevo, tecnico_anterior_id, tecnico_nuevo_id, observacion, creado_en)
SELECT id, NULL, 'ABIERTO', NULL, tecnico_id, 'Ticket creado', creado_en FROM tickets;

-- 2) Pasaron a EN CURSO (los EN CURSO y los CERRADOS)
INSERT INTO ticket_historial (ticket_id, estado_anterior, estado_nuevo, observacion, creado_en)
SELECT id, 'ABIERTO', 'EN CURSO', 'El técnico inició la atención', DATE_ADD(creado_en, INTERVAL 20 MINUTE)
FROM tickets WHERE estado IN ('EN CURSO', 'CERRADO');

-- 3) Cierre de los CERRADOS
INSERT INTO ticket_historial (ticket_id, estado_anterior, estado_nuevo, observacion, creado_en)
SELECT id, 'EN CURSO', 'CERRADO', solucion, cerrado_en FROM tickets WHERE estado = 'CERRADO';