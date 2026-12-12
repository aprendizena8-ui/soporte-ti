const DetalleAcciones = (() => {
  const el = (id) => document.getElementById(id);
  const esc = Util.escapeHtml;

  function mostrarError(e) {
    const campos = Object.values(e.fields || {});
    const extra = campos.length ? ': ' + campos.join(' · ') : '';
    el('det-errores').innerHTML =
      '<div class="alert alert-danger">' + esc(e.message + extra) + '</div>';
  }

  async function aplicar(promesa, mensaje) {
    el('det-errores').innerHTML = '';
    try {
      const { data } = await promesa;
      Detalle.mostrar(data);
      Util.alerta(mensaje, 'success');
      document.dispatchEvent(new CustomEvent('tickets:cambio'));
    } catch (e) {
      mostrarError(e);
    }
  }

  async function render(d) {
    const cont = el('det-acciones');
    if (d.estado === 'CERRADO') {
      cont.innerHTML = '<div class="alert alert-secondary mb-0">Ticket cerrado: no admite más cambios.</div>';
      return;
    }

    const siguiente = d.estado === 'ABIERTO' ? 'EN CURSO' : 'CERRADO';
    const cierra = siguiente === 'CERRADO';

    cont.innerHTML = `
      <hr>
      <div class="row g-3">
        <div class="col-md-6">
          <h6>Cambiar estado → ${esc(siguiente)}</h6>
          ${cierra ? `<textarea id="d-solucion" class="form-control mb-2" rows="3" maxlength="1000"
              placeholder="Solución aplicada (obligatoria, mínimo 10 caracteres)"></textarea>` : ''}
          <input id="d-obs" class="form-control mb-2" maxlength="500" placeholder="Observación (opcional)">
          <button id="d-avanzar" type="button" class="btn btn-primary">
            ${cierra ? 'Cerrar ticket' : 'Pasar a EN CURSO'}</button>
        </div>
        <div class="col-md-6">
          <h6>Reasignar técnico</h6>
          <select id="d-tecnico" class="form-select mb-2"><option value="">Cargando…</option></select>
          <input id="d-obs-tec" class="form-control mb-2" maxlength="500" placeholder="Motivo (opcional)">
          <button id="d-reasignar" type="button" class="btn btn-outline-primary">Reasignar</button>
        </div>
      </div>`;

    el('d-avanzar').addEventListener('click', () => {
      const cuerpo = { estado: siguiente };
      const obs = el('d-obs').value.trim();
      if (obs) cuerpo.observacion = obs;
      if (cierra) cuerpo.solucion = el('d-solucion').value;
      aplicar(Api.cambiarEstado(d.numero, cuerpo), 'Estado actualizado a ' + siguiente);
    });

    el('d-reasignar').addEventListener('click', () => {
      const id = el('d-tecnico').value;
      if (id === '') { mostrarError({ message: 'Seleccione un técnico', fields: {} }); return; }
      const cuerpo = { tecnico_id: parseInt(id, 10) };
      const obs = el('d-obs-tec').value.trim();
      if (obs) cuerpo.observacion = obs;
      aplicar(Api.reasignar(d.numero, cuerpo), 'Ticket reasignado');
    });

    try {
      const { data: tecs } = await Api.tecnicos();
      el('d-tecnico').innerHTML = '<option value="">Seleccione…</option>' + tecs.map((t) => {
        const actual = t.nombre === d.tecnico;
        const sufijo = actual ? ' (actual)' : (!t.disponible ? ' (sin cupo)' : '');
        return `<option value="${esc(t.id)}"${actual || !t.disponible ? ' disabled' : ''}>` +
          `${esc(t.nombre + ' · ' + t.carga + '/' + t.max_carga + sufijo)}</option>`;
      }).join('');
    } catch (e) {
      mostrarError(e);
    }
  }

  return { render };
})();