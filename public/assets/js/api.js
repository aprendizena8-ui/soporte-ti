const Api = (() => {
  async function request(method, path, body) {
    const opts = {
      method,
      headers: { 'X-API-Key': window.APP_CONFIG.apiKey, 'Accept': 'application/json' },
    };
    if (body !== undefined) {
      opts.headers['Content-Type'] = 'application/json';
      opts.body = JSON.stringify(body);
    }

    let res;
    try {
      res = await fetch(path, opts);
    } catch (e) {
      throw { status: 0, code: 'RED', message: 'No se pudo conectar con el servidor', fields: {} };
    }

    let data = null;
    try { data = await res.json(); } catch (e) { /* cuerpo vacío o no JSON */ }

    if (!res.ok) {
      const err = (data && data.error) || {};
      throw {
        status: res.status,
        code: err.code || 'ERROR',
        message: err.message || 'Error inesperado',
        fields: err.fields || {},
      };
    }
    return data;
  }

  const qs = (params) => {
    const p = new URLSearchParams();
    Object.entries(params).forEach(([k, v]) => { if (v !== '' && v != null) p.set(k, v); });
    const s = p.toString();
    return s ? '?' + s : '';
  };

  return {
    categorias:   ()              => request('GET', '/api/categorias'),
    tecnicos:     ()              => request('GET', '/api/tecnicos'),
    usuario:      (codigo)        => request('GET', '/api/usuarios/' + encodeURIComponent(codigo)),
    tickets:      (filtros)       => request('GET', '/api/tickets' + qs(filtros)),
    ticket:       (numero)        => request('GET', '/api/tickets/' + encodeURIComponent(numero)),
    crearTicket:  (datos)         => request('POST', '/api/tickets', datos),
    cambiarEstado:(numero, datos) => request('PATCH', '/api/tickets/' + encodeURIComponent(numero) + '/estado', datos),
    reasignar:    (numero, datos) => request('PATCH', '/api/tickets/' + encodeURIComponent(numero) + '/tecnico', datos),
    resumen:      ()              => request('GET', '/api/resumen'),
  };
})();