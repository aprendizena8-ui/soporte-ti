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