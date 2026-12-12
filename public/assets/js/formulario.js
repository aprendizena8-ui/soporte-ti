const Formulario = (() => {
  let modal, usuarioValido = false, timer = null;

  const el = (id) => document.getElementById(id);

  function render() {
    el('modal-ticket-contenido').innerHTML = `
      <div class="modal-header">
        <h5 class="modal-title">Nuevo ticket</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="form-errores"></div>
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Código del usuario</label>
            <input id="t-codigo" class="form-control" maxlength="20" autocomplete="off">
            <div id="err-usuario_codigo" class="invalid-feedback"></div>
          </div>
          <div class="col-md-8">
            <label class="form-label">Solicitante</label>
            <div id="t-usuario-info" class="form-control-plaintext text-muted">Escriba el código para buscar</div>
          </div>
          <div class="col-md-6">
            <label class="form-label">Categoría</label>
            <select id="t-categoria" class="form-select"><option value="">Seleccione…</option></select>
            <div id="err-categoria_id" class="invalid-feedback"></div>
          </div>
          <div class="col-md-6">
            <label class="form-label">Prioridad</label>
            <select id="t-prioridad" class="form-select">
              <option value="">Seleccione…</option>
              <option>Alta</option><option>Media</option><option>Baja</option>
            </select>
            <div id="err-prioridad" class="invalid-feedback"></div>
          </div>
          <div class="col-12">
            <label class="form-label">Descripción <small class="text-muted">(20 a 1000 caracteres)</small></label>
            <textarea id="t-descripcion" class="form-control" rows="4" maxlength="1000"></textarea>
            <div id="err-descripcion" class="invalid-feedback"></div>
            <small id="t-contador" class="text-muted">0 / 1000</small>
          </div>
          <div class="col-12">
            <label class="form-label">Técnico asignado</label>
            <select id="t-tecnico" class="form-select"></select>
            <div id="err-tecnico_id" class="invalid-feedback"></div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" id="t-guardar" class="btn btn-primary" disabled>Registrar</button>
      </div>`;

    el('t-codigo').addEventListener('input', onCodigo);
    el('t-descripcion').addEventListener('input', () => {
      el('t-contador').textContent = el('t-descripcion').value.length + ' / 1000';
    });
    el('t-guardar').addEventListener('click', guardar);
  }

  function onCodigo() {
    clearTimeout(timer);
    usuarioValido = false;
    el('t-guardar').disabled = true;
    const info = el('t-usuario-info');
    const codigo = el('t-codigo').value.trim();
    if (codigo === '') {
      info.className = 'form-control-plaintext text-muted';
      info.textContent = 'Escriba el código para buscar';
      return;
    }
    timer = setTimeout(async () => {
      try {
        const { data: u } = await Api.usuario(codigo);
        if (!u.activo) {
          info.className = 'form-control-plaintext text-danger';
          info.textContent = 'El usuario está inactivo y no puede registrar tickets';
          return;
        }
        info.className = 'form-control-plaintext text-success';
        info.innerHTML = '<strong>' + Util.escapeHtml(u.nombre) + '</strong> · ' +
          Util.escapeHtml(u.cargo) + ' · ' + Util.escapeHtml(u.area);
        usuarioValido = true;
        el('t-guardar').disabled = false;
      } catch (e) {
        info.className = 'form-control-plaintext text-danger';
        info.textContent = e.status === 404 ? 'El usuario no existe' : e.message;
      }
    }, 400);
  }

  function limpiarErrores() {
    el('form-errores').innerHTML = '';
    document.querySelectorAll('#modal-ticket .is-invalid').forEach((n) => n.classList.remove('is-invalid'));
    document.querySelectorAll('#modal-ticket .invalid-feedback').forEach((n) => { n.textContent = ''; });
  }

  async function guardar() {
    limpiarErrores();
    if (!usuarioValido) return;

    const cat = el('t-categoria').value;
    const tec = el('t-tecnico').value;
    const datos = {
      usuario_codigo: el('t-codigo').value.trim(),
      categoria_id:   cat === '' ? null : parseInt(cat, 10),
      descripcion:    el('t-descripcion').value,
      prioridad:      el('t-prioridad').value,
      tecnico_id:     tec === '' ? null : parseInt(tec, 10),
    };

    const btn = el('t-guardar');
    btn.disabled = true;
    try {
      const { data } = await Api.crearTicket(datos);
      modal.hide();
      Util.alerta('Ticket ' + data.numero + ' registrado', 'success');
      document.dispatchEvent(new CustomEvent('tickets:cambio'));
    } catch (e) {
      const campos = {
        usuario_codigo: 't-codigo', categoria_id: 't-categoria', prioridad: 't-prioridad',
        descripcion: 't-descripcion', tecnico_id: 't-tecnico',
      };
      let mostrados = 0;
      Object.entries(e.fields || {}).forEach(([campo, msg]) => {
        const input = campos[campo] && el(campos[campo]);
        const fb = el('err-' + campo);
        if (input && fb) {
          input.classList.add('is-invalid');
          fb.textContent = msg;
          mostrados++;
        }
      });
      if (mostrados === 0) {
        el('form-errores').innerHTML = '<div class="alert alert-danger">' + Util.escapeHtml(e.message) + '</div>';
      }
      btn.disabled = false;
    }
  }

  async function abrir() {
    render();
    usuarioValido = false;
    modal = modal || new bootstrap.Modal(el('modal-ticket'));
    modal.show();

    try {
      const { data: cats } = await Api.categorias();
      el('t-categoria').innerHTML = '<option value="">Seleccione…</option>' +
        cats.map((c) => `<option value="${Util.escapeHtml(c.id)}">${Util.escapeHtml(c.nombre)}</option>`).join('');
    } catch (e) {
      Util.alerta(e.message);
    }

    try {
      const { data: tecs } = await Api.tecnicos();
      const sugerido = tecs.find((t) => t.disponible);
      el('t-tecnico').innerHTML = tecs.map((t) => {
        const lleno = !t.disponible;
        const etiqueta = `${t.nombre} · ${t.carga}/${t.max_carga} tickets activos` +
          (lleno ? ' (sin cupo)' : (sugerido && t.id === sugerido.id ? ' · sugerido' : ''));
        return `<option value="${Util.escapeHtml(t.id)}"${lleno ? ' disabled' : ''}` +
          `${sugerido && t.id === sugerido.id ? ' selected' : ''}>${Util.escapeHtml(etiqueta)}</option>`;
      }).join('');
    } catch (e) {
      Util.alerta(e.message);
    }
  }

  function init() {
    el('btn-nuevo').addEventListener('click', abrir);
  }

  return { init, el, cerrar: () => modal && modal.hide() };
})();