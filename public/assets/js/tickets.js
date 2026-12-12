const Tickets = (() => {
  const estado = { page: 1, per_page: 10 };
  const el = (id) => document.getElementById(id);

  const SLA = {
    VENCIDO:    { texto: 'Vencido',    clase: 'bg-danger' },
    POR_VENCER: { texto: 'Por vencer', clase: 'bg-warning text-dark' },
    EN_TIEMPO:  { texto: 'En tiempo',  clase: 'bg-success' },
  };

  function badgeSla(codigo) {
    const s = SLA[codigo];
    return s ? `<span class="badge ${s.clase}">${s.texto}</span>` : '<span class="text-muted">—</span>';
  }

  function filtros() {
    return {
      estado: el('f-estado').value,
      prioridad: el('f-prioridad').value,
      tecnico: el('f-tecnico').value,
      q: el('f-q').value.trim(),
      page: estado.page,
      per_page: estado.per_page,
    };
  }

  function filaHtml(t) {
    const clase = t.sla === 'VENCIDO' ? 'sla-vencido' : (t.sla === 'POR_VENCER' ? 'sla-por-vencer' : '');
    return `<tr class="${clase}" data-numero="${Util.escapeHtml(t.numero)}">
      <td><strong>${Util.escapeHtml(t.numero)}</strong></td>
      <td>${Util.escapeHtml(t.usuario)}</td>
      <td>${Util.escapeHtml(t.categoria)}</td>
      <td>${Util.escapeHtml(t.prioridad)}</td>
      <td>${Util.escapeHtml(t.tecnico)}</td>
      <td>${Util.escapeHtml(t.estado)}</td>
      <td>${Util.escapeHtml(Util.formatFecha(t.creado))}</td>
      <td>${badgeSla(t.sla)}</td>
    </tr>`;
  }

  async function cargar() {
    try {
      const { data, meta } = await Api.tickets(filtros());
      el('tbody-tickets').innerHTML = data.length
        ? data.map(filaHtml).join('')
        : '<tr><td colspan="8" class="text-center text-muted py-4">No hay tickets con esos filtros</td></tr>';
      renderPaginacion(meta);
    } catch (e) {
      Util.alerta(e.message);
    }
  }

  function renderPaginacion(meta) {
    const totalPag = Math.max(1, Math.ceil(meta.total / meta.per_page));
    if (estado.page > totalPag) { estado.page = totalPag; cargar(); return; }

    const desde = meta.total === 0 ? 0 : (meta.page - 1) * meta.per_page + 1;
    const hasta = Math.min(meta.page * meta.per_page, meta.total);
    el('info-paginacion').textContent = `Mostrando ${desde}–${hasta} de ${meta.total} tickets`;

    const btn = (texto, pagina, deshabilitado, activo) =>
      `<button type="button" class="btn btn-sm ${activo ? 'btn-primary' : 'btn-outline-secondary'}"` +
      ` data-pagina="${pagina}"${deshabilitado ? ' disabled' : ''}>${texto}</button>`;

    let html = btn('«', meta.page - 1, meta.page <= 1, false);
    const ini = Math.max(1, meta.page - 2);
    const fin = Math.min(totalPag, meta.page + 2);
    for (let p = ini; p <= fin; p++) html += btn(p, p, false, p === meta.page);
    html += btn('»', meta.page + 1, meta.page >= totalPag, false);
    el('paginacion').innerHTML = html;
  }

  async function cargarTecnicosFiltro() {
    try {
      const { data } = await Api.tecnicos();
      el('f-tecnico').innerHTML = '<option value="">Todos los técnicos</option>' +
        data.map((t) => `<option value="${Util.escapeHtml(t.id)}">${Util.escapeHtml(t.nombre)}</option>`).join('');
    } catch (e) {
      Util.alerta(e.message);
    }
  }

  function aplicarFiltros() {
    estado.page = 1;
    cargar();
  }

  function init() {
    el('tbody-tickets').addEventListener('click', (ev) => {
      const fila = ev.target.closest('tr[data-numero]');
      if (fila) document.dispatchEvent(new CustomEvent('ticket:abrir', { detail: fila.dataset.numero }));
    });

    ['f-estado', 'f-prioridad', 'f-tecnico'].forEach((id) => el(id).addEventListener('change', aplicarFiltros));

    let timer = null;
    el('f-q').addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(aplicarFiltros, 350);
    });

    el('btn-limpiar').addEventListener('click', () => {
      ['f-estado', 'f-prioridad', 'f-tecnico', 'f-q'].forEach((id) => { el(id).value = ''; });
      aplicarFiltros();
    });

    el('form-filtros').addEventListener('submit', (ev) => ev.preventDefault());

    el('paginacion').addEventListener('click', (ev) => {
      const b = ev.target.closest('button[data-pagina]');
      if (!b || b.disabled) return;
      estado.page = parseInt(b.dataset.pagina, 10);
      cargar();
    });

    document.addEventListener('tickets:cambio', cargar);
    cargarTecnicosFiltro();
    cargar();
  }

  return { init, cargar, estado, el };
})();
