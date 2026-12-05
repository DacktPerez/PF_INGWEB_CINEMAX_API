'use strict';
const el = id => document.getElementById(id);
const editor = el('editor');
let editando = null;
let pagina = 1;
async function api(path, method = 'GET', data, version) {
    const headers = {};
    if (method !== 'GET') {
        headers['X-Requested-With'] = 'XMLHttpRequest';
        headers['X-CSRF-Token'] = document.querySelector('meta[name="csrf-token"]').content;
        headers['Content-Type'] = 'application/json';
        if (version !== undefined) headers['If-Match'] = '"' + version + '"';
    }
    const res = await fetch('api/v1/peliculas' + path, {method, headers, body: JSON.stringify(data)});
    if (res.status === 204) return;
    const body = await res.json();
    if (res.status === 401) location.assign('login.php');
    if (!res.ok) {
        if (res.status === 403 && method !== 'GET') {
            const auth = await fetch('api/v1/peliculas?estado=todos&limite=1');
            if (auth.status === 401) location.assign('login.php');
        }
        const detalles = Object.entries(body.error.details || {}).map(([k,v]) => k + ': ' + v);
        throw Error([body.error.message, ...detalles].join(' '));
    }
    return body;
}
function ejecutar(fn) {
    return async event => {
        event?.preventDefault();
        el('mensaje').textContent = '';
        try { await fn(); } catch (e) { el('mensaje').textContent = e.message; }
    };
}
function nuevo() {
    editando = null;
    editor.reset();
    el('subtitulo').textContent = 'Nuevo título';
}
async function cargar() {
    const params = new URLSearchParams(new FormData(el('busqueda')));
    params.set('pagina', pagina);
    const {data,meta} = await api('?' + params);
    el('lista').replaceChildren();
    for (const item of data) {
        const li = document.createElement('li');
        li.append(item.titulo + ' (' + item.anio + ') · ' + item.estado + ' ');
        const editar = document.createElement('button');
        editar.textContent = 'Editar';
        editar.onclick = ejecutar(async () => {
            const {data:d} = await api('/' + item.id);
            for (const input of editor.elements) if (input.name) input.value = d[input.name] ?? '';
            editando = d;
            el('subtitulo').textContent = 'Editar ' + d.titulo;
        });
        li.append(editar);
        if (item.estado === 'activo') {
            const baja = document.createElement('button');
            baja.textContent = 'Desactivar';
            baja.onclick = ejecutar(async () => {
                await api('/' + item.id, 'DELETE');
                if (editando?.id === item.id) nuevo();
                await cargar();
            });
            li.append(' ', baja);
        }
        el('lista').append(li);
    }
    el('pagina').textContent = meta.total ? pagina + ' / ' + meta.total_paginas : 'Sin resultados';
    el('anterior').disabled = pagina <= 1;
    el('siguiente').disabled = pagina >= meta.total_paginas;
}
editor.onsubmit = ejecutar(async () => {
    const d = Object.fromEntries(new FormData(editor));
    d.anio = Number(d.anio);
    d.duracion = Number(d.duracion);
    d.video_url ||= null;
    await api(editando ? '/' + editando.id : '', editando ? 'PUT' : 'POST', d, editando?.version);
    nuevo();
    await cargar();
    el('mensaje').textContent = 'Cambios guardados.';
});
el('nuevo').onclick = nuevo;
el('busqueda').onsubmit = ejecutar(async () => { pagina = 1; await cargar(); });
el('anterior').onclick = ejecutar(async () => { pagina--; await cargar(); });
el('siguiente').onclick = ejecutar(async () => { pagina++; await cargar(); });
ejecutar(cargar)();
