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

  function renderPaginacion(meta) { /* se completa en el commit 4 */ }

  function init() {
    el('tbody-tickets').addEventListener('click', (ev) => {
      const fila = ev.target.closest('tr[data-numero]');
      if (fila) document.dispatchEvent(new CustomEvent('ticket:abrir', { detail: fila.dataset.numero }));
    });
    document.addEventListener('tickets:cambio', cargar);
    cargar();
  }

  return { init, cargar, estado, el };
})();