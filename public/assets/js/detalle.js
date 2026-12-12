const Detalle = (() => {
  let modal = null;
  const el = (id) => document.getElementById(id);
  const esc = Util.escapeHtml;

  const SLA = {
    VENCIDO:    ['Vencido', 'bg-danger'],
    POR_VENCER: ['Por vencer', 'bg-warning text-dark'],
    EN_TIEMPO:  ['En tiempo', 'bg-success'],
  };

  function badgeSla(codigo) {
    const s = SLA[codigo];
    return s ? `<span class="badge ${s[1]}">${s[0]}</span>` : '';
  }

  function itemHistorial(h) {
    let texto;
    if (h.estado_anterior === null) {
      texto = 'Ticket creado' + (h.tecnico_nuevo ? ' · asignado a ' + esc(h.tecnico_nuevo) : '');
    } else if (h.estado_anterior === h.estado_nuevo && h.tecnico_anterior) {
      texto = 'Reasignado: ' + esc(h.tecnico_anterior) + ' → ' + esc(h.tecnico_nuevo);
    } else {
      texto = esc(h.estado_anterior) + ' → <strong>' + esc(h.estado_nuevo) + '</strong>';
    }
    return `<li class="list-group-item">
      <div class="d-flex justify-content-between">
        <span>${texto}</span>
        <small class="text-muted">${esc(Util.formatFecha(h.fecha))}</small>
      </div>
      ${h.observacion ? `<small class="text-muted">${esc(h.observacion)}</small>` : ''}
    </li>`;
  }

  function mostrar(d) {
    el('modal-detalle-contenido').innerHTML = `
      <div class="modal-header">
        <h5 class="modal-title">${esc(d.numero)}
          <span class="badge text-bg-secondary ms-2">${esc(d.estado)}</span>
          ${badgeSla(d.sla)}
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="det-errores"></div>
        <div class="row g-2 mb-3">
          <div class="col-md-6"><strong>Solicitante:</strong> ${esc(d.usuario)} (${esc(d.usuario_codigo)})</div>
          <div class="col-md-6"><strong>Cargo / área:</strong> ${esc(d.cargo)} · ${esc(d.area)}</div>
          <div class="col-md-4"><strong>Categoría:</strong> ${esc(d.categoria)}</div>
          <div class="col-md-4"><strong>Prioridad:</strong> ${esc(d.prioridad)}</div>
          <div class="col-md-4"><strong>Técnico:</strong> ${esc(d.tecnico)}</div>
          <div class="col-md-6"><strong>Creado:</strong> ${esc(Util.formatFecha(d.creado))}</div>
          <div class="col-md-6"><strong>Vence (SLA):</strong> ${esc(Util.formatFecha(d.vence))}</div>
          <div class="col-12"><strong>Descripción:</strong><br>${esc(d.descripcion)}</div>
          ${d.solucion ? `<div class="col-12"><strong>Solución:</strong><br>${esc(d.solucion)}</div>` : ''}
        </div>
        <h6>Historial</h6>
        <ul class="list-group mb-3">${d.historial.map(itemHistorial).join('')}</ul>
        <div id="det-acciones"></div>
      </div>`;
    if (window.DetalleAcciones) DetalleAcciones.render(d);
  }

  async function abrir(numero) {
    try {
      const { data } = await Api.ticket(numero);
      mostrar(data);
      modal = modal || new bootstrap.Modal(el('modal-detalle'));
      modal.show();
    } catch (e) {
      Util.alerta(e.message);
    }
  }

  function init() {
    document.addEventListener('ticket:abrir', (ev) => abrir(ev.detail));
  }

  return { init, mostrar };
})();