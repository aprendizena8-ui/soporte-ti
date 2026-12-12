<?php
$base = '{{baseUrl}}';
$h = [['key' => 'X-API-Key', 'value' => '{{apiKey}}'], ['key' => 'Content-Type', 'value' => 'application/json']];
$hSinKey = [['key' => 'Content-Type', 'value' => 'application/json']];

function req(string $nombre, string $metodo, string $ruta, array $headers, ?string $body = null): array {
    $r = [
        'method' => $metodo,
        'header' => $headers,
        'url' => ['raw' => '{{baseUrl}}' . $ruta],
    ];
    if ($body !== null) {
        $r['body'] = ['mode' => 'raw', 'raw' => $body];
    }
    return ['name' => $nombre, 'request' => $r];
}

$ok = json_encode(['usuario_codigo' => 'USR001', 'categoria_id' => 3, 'descripcion' => 'No hay conexion de red en toda la oficina', 'prioridad' => 'Alta', 'tecnico_id' => 1], JSON_UNESCAPED_UNICODE);
$corto = json_encode(['usuario_codigo' => 'USR001', 'categoria_id' => 1, 'descripcion' => 'corta', 'prioridad' => 'Urgente', 'tecnico_id' => 1]);
$inactivo = json_encode(['usuario_codigo' => 'USR010', 'categoria_id' => 1, 'descripcion' => 'Descripcion con mas de veinte caracteres', 'prioridad' => 'Media', 'tecnico_id' => 1]);

$items = [
    ['name' => 'Usuarios y catálogos', 'item' => [
        req('GET usuario (200)', 'GET', '/api/usuarios/USR001', $h),
        req('GET usuario inactivo (200, activo=false)', 'GET', '/api/usuarios/USR010', $h),
        req('GET usuario inexistente (404)', 'GET', '/api/usuarios/NOEXISTE', $h),
        req('GET técnicos (200)', 'GET', '/api/tecnicos', $h),
        req('GET categorías (200)', 'GET', '/api/categorias', $h),
        req('GET resumen (200)', 'GET', '/api/resumen', $h),
    ]],
    ['name' => 'Tickets', 'item' => [
        req('GET lista (200)', 'GET', '/api/tickets', $h),
        req('GET lista filtrada (200)', 'GET', '/api/tickets?estado=EN%20CURSO&prioridad=Alta&page=1&per_page=10', $h),
        req('GET lista filtro inválido (422)', 'GET', '/api/tickets?estado=XYZ&page=0', $h),
        req('GET detalle (200)', 'GET', '/api/tickets/TK-2026-000001', $h),
        req('GET detalle inexistente (404)', 'GET', '/api/tickets/TK-2026-999999', $h),
        req('POST crear (201)', 'POST', '/api/tickets', $h, $ok),
        req('POST validación (422)', 'POST', '/api/tickets', $h, $corto),
        req('POST usuario inactivo (422)', 'POST', '/api/tickets', $h, $inactivo),
        req('POST JSON roto (422)', 'POST', '/api/tickets', $h, '{malo'),
    ]],
    ['name' => 'Estados y reasignación', 'item' => [
        req('PATCH a EN CURSO (200)', 'PATCH', '/api/tickets/TK-2026-000024/estado', $h, '{"estado":"EN CURSO","observacion":"Iniciando"}'),
        req('PATCH ABIERTO a CERRADO (409)', 'PATCH', '/api/tickets/TK-2026-000018/estado', $h, '{"estado":"CERRADO","solucion":"Solucion de prueba"}'),
        req('PATCH cerrar sin solución (422)', 'PATCH', '/api/tickets/TK-2026-000024/estado', $h, '{"estado":"CERRADO"}'),
        req('PATCH cerrar con solución (200)', 'PATCH', '/api/tickets/TK-2026-000024/estado', $h, '{"estado":"CERRADO","solucion":"Se reinicio el equipo y quedo operativo"}'),
        req('PATCH reabrir cerrado (409)', 'PATCH', '/api/tickets/TK-2026-000001/estado', $h, '{"estado":"EN CURSO"}'),
        req('PATCH estado inválido (422)', 'PATCH', '/api/tickets/TK-2026-000024/estado', $h, '{"estado":"XYZ"}'),
        req('PATCH ticket inexistente (404)', 'PATCH', '/api/tickets/TK-2026-999999/estado', $h, '{"estado":"EN CURSO"}'),
        req('PATCH reasignar (200)', 'PATCH', '/api/tickets/TK-2026-000012/tecnico', $h, '{"tecnico_id":3}'),
        req('PATCH reasignar sin cupo (409)', 'PATCH', '/api/tickets/TK-2026-000012/tecnico', $h, '{"tecnico_id":2}'),
        req('PATCH reasignar técnico inactivo (422)', 'PATCH', '/api/tickets/TK-2026-000012/tecnico', $h, '{"tecnico_id":4}'),
        req('PATCH reasignar ticket cerrado (409)', 'PATCH', '/api/tickets/TK-2026-000001/tecnico', $h, '{"tecnico_id":3}'),
    ]],
    ['name' => 'Seguridad (API key)', 'item' => [
        req('GET sin API key (401)', 'GET', '/api/tickets', []),
        req('GET API key inválida (401)', 'GET', '/api/tickets', [['key' => 'X-API-Key', 'value' => 'mala']]),
        req('Ruta inexistente (404)', 'GET', '/api/nada', $h),
    ]],
];

$col = [
    'info' => ['name' => 'Soporte TI API', 'schema' => 'https://schema.getpostman.com/json/collection/v2.1.0/collection.json'],
    'variable' => [
        ['key' => 'baseUrl', 'value' => 'http://localhost:8000'],
        ['key' => 'apiKey', 'value' => 'cambia-esta-clave'],
    ],
    'item' => $items,
];
file_put_contents(__DIR__ . '/soporte-ti.postman_collection.json', json_encode($col, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
echo "OK\n";