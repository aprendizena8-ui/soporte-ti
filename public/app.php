<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Config\Config;

Config::load(dirname(__DIR__) . '/.env');
$config = ['apiKey' => (string) Config::get('API_KEY', '')];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Soporte TI - Tickets</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/assets/css/app.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container-fluid">
      <span class="navbar-brand mb-0 h1">Soporte TI · Tickets</span>
      <button id="btn-nuevo" class="btn btn-primary" type="button">Nuevo ticket</button>
    </div>
  </nav>

  <main class="container-fluid">
    <div id="alertas"></div>

    <!-- Tablero resumen -->
    <section id="tablero" class="row g-3 mb-4"></section>

    <!-- Filtros -->
    <section class="card card-body mb-3">
      <form id="form-filtros" class="row g-2">
        <div class="col-md-2">
          <select id="f-estado" class="form-select">
            <option value="">Todos los estados</option>
            <option>ABIERTO</option>
            <option>EN CURSO</option>
            <option>CERRADO</option>
          </select>
        </div>
        <div class="col-md-2">
          <select id="f-prioridad" class="form-select">
            <option value="">Todas las prioridades</option>
            <option>Alta</option>
            <option>Media</option>
            <option>Baja</option>
          </select>
        </div>
        <div class="col-md-3"><select id="f-tecnico" class="form-select"><option value="">Todos los técnicos</option></select></div>
        <div class="col-md-3"><input id="f-q" class="form-control" type="search" placeholder="Número o nombre de usuario"></div>
        <div class="col-md-2 d-grid"><button class="btn btn-outline-secondary" type="button" id="btn-limpiar">Limpiar</button></div>
      </form>
    </section>

    <!-- Tabla -->
    <section class="card">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Número</th><th>Usuario</th><th>Categoría</th><th>Prioridad</th>
              <th>Técnico</th><th>Estado</th><th>Creado</th><th>SLA</th>
            </tr>
          </thead>
          <tbody id="tbody-tickets"></tbody>
        </table>
      </div>
      <div class="card-footer d-flex justify-content-between align-items-center">
        <small id="info-paginacion" class="text-muted"></small>
        <div id="paginacion" class="btn-group"></div>
      </div>
    </section>
  </main>

  <!-- Modal: nuevo ticket (se llena en la rama ui-registro-ticket) -->
  <div class="modal fade" id="modal-ticket" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content" id="modal-ticket-contenido"></div></div></div>

  <!-- Modal: detalle (se llena en la rama ui-detalle-estados) -->
  <div class="modal fade" id="modal-detalle" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content" id="modal-detalle-contenido"></div></div></div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>window.APP_CONFIG = <?= json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
  <script src="/assets/js/api.js"></script>
  <script src="/assets/js/util.js"></script>
  <script src="/assets/js/formulario.js"></script>
  <script>Formulario.init();</script>
  <script src="/assets/js/tickets.js"></script>
  <script>Tickets.init();</script>
  <script src="/assets/js/tablero.js"></script>
  <script>Tablero.init();</script>
  <script src="/assets/js/detalle.js"></script>
  <script>Detalle.init();</script>
  <script src="/assets/js/acciones.js"></script>
  <!-- Los scripts propios se agregan aquí, uno por commit -->
</body>
</html>