const Tablero = (() => {
  const tarjeta = (titulo, valor, clase) =>
    `<div class="col-6 col-md-3"><div class="card text-bg-${clase} h-100"><div class="card-body">
      <div class="small">${Util.escapeHtml(titulo)}</div>
      <div class="fs-2 fw-bold">${Util.escapeHtml(valor)}</div></div></div></div>`;

  async function cargar() {
    try {
      const { data: r } = await Api.resumen();
      const cargas = r.carga_tecnicos.map((t) =>
        `<li class="d-flex justify-content-between"><span>${Util.escapeHtml(t.nombre)}</span>` +
        `<strong>${Util.escapeHtml(t.carga)}/5</strong></li>`).join('');

      document.getElementById('tablero').innerHTML =
        tarjeta('Abiertos', r.por_estado['ABIERTO'], 'primary') +
        tarjeta('En curso', r.por_estado['EN CURSO'], 'info') +
        tarjeta('Cerrados', r.por_estado['CERRADO'], 'secondary') +
        tarjeta('Vencidos', r.vencidos, 'danger') +
        `<div class="col-12"><div class="card"><div class="card-body">
          <div class="small text-muted mb-1">Carga activa por técnico</div>
          <ul class="list-unstyled mb-0">${cargas}</ul></div></div></div>`;
    } catch (e) {
      Util.alerta(e.message);
    }
  }

  function init() {
    document.addEventListener('tickets:cambio', cargar);
    cargar();
  }

  return { init, cargar };
})();