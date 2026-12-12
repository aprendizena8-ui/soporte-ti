const Util = (() => {
  const MAPA = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };

  function escapeHtml(valor) {
    return String(valor ?? '').replace(/[&<>"']/g, (c) => MAPA[c]);
  }

  function formatFecha(iso) {
    if (!iso) return '';
    return new Date(iso).toLocaleString('es-CO', { dateStyle: 'short', timeStyle: 'short' });
  }

  function alerta(mensaje, tipo = 'danger') {
    const cont = document.getElementById('alertas');
    const div = document.createElement('div');
    div.className = 'alert alert-' + tipo + ' alert-dismissible fade show';
    div.setAttribute('role', 'alert');
    div.textContent = mensaje; // textContent: no interpreta HTML
    const cerrar = document.createElement('button');
    cerrar.type = 'button';
    cerrar.className = 'btn-close';
    cerrar.setAttribute('data-bs-dismiss', 'alert');
    div.appendChild(cerrar);
    cont.appendChild(div);
    setTimeout(() => div.remove(), 6000);
  }

  return { escapeHtml, formatFecha, alerta };
})();