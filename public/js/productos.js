/**
 * productos.js — CRUD con Fetch API.
 * Un solo endpoint (RUTA_PROCESAR); el switch decide la acción.
 */
const csrf = document.querySelector('meta[name="csrf-token"]').content;
const form = document.getElementById('formProducto');
const alerta = document.getElementById('alerta');
const campos = ['description', 'price', 'stock'];

/* ---------- Fetch centralizado ---------- */
async function enviar(datos) {
    const resp = await fetch(window.RUTA_PROCESAR, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf,
        },
        body: JSON.stringify(datos),
    });
    return resp.json(); // { success, message, errors, data }
}

/* ---------- Validación del cliente ---------- */
function validarCliente() {
    const errores = {};
    const d = form.description.value.trim();
    if (d.length < 3) errores.description = ['La descripción debe tener al menos 3 caracteres.'];
    if (form.price.value === '' || Number(form.price.value) < 0) errores.price = ['Ingrese un precio válido (>= 0).'];
    if (form.stock.value === '' || !Number.isInteger(Number(form.stock.value)) || Number(form.stock.value) < 0)
        errores.stock = ['Ingrese un stock entero (>= 0).'];
    return errores;
}

function mostrarErrores(errores) {
    campos.forEach(c => {
        const input = form[c];
        const msg = errores[c] ? errores[c][0] : '';
        input.classList.toggle('is-invalid', !!msg);
        input.nextElementSibling.textContent = msg;
    });
    const lista = Object.values(errores).flat();
    alerta.classList.toggle('d-none', lista.length === 0);
    alerta.innerHTML = lista.join('<br>');
}

/* ---------- Acción centralizada con switch ---------- */
async function ejecutarAccion(accion, datos = {}) {
    let resultado;
    switch (accion) {
        case 'guardar':
        case 'modificar': {
            const errores = validarCliente();
            if (Object.keys(errores).length) {
                mostrarErrores(errores);
                Swal.fire('Error', 'Revise los campos del formulario', 'error');
                return;
            }
            resultado = await enviar({ accion, ...datos });
            if (resultado.success) {
                Swal.fire('Éxito', resultado.message, 'success');
                limpiarFormulario();
                await ejecutarAccion('buscar', { termino: document.getElementById('buscador').value });
            } else {
                mostrarErrores(resultado.errors || {});
                Swal.fire('Error', resultado.message, 'error');
            }
            break;
        }
        case 'buscar':
            resultado = await enviar({ accion, termino: datos.termino || '' });
            if (resultado.success) pintarTabla(resultado.data);
            else Swal.fire('Error', resultado.message, 'error');
            break;

        case 'eliminar': {
            const conf = await Swal.fire({
                title: '¿Eliminar producto?', icon: 'warning',
                showCancelButton: true, confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar',
            });
            if (!conf.isConfirmed) return;
            resultado = await enviar({ accion, id: datos.id });
            Swal.fire(resultado.success ? 'Éxito' : 'Error', resultado.message, resultado.success ? 'success' : 'error');
            if (resultado.success) ejecutarAccion('buscar', { termino: document.getElementById('buscador').value });
            break;
        }
        default:
            console.error('Acción desconocida:', accion);
    }
}

/* ---------- Tabla ---------- */
function esc(t) { const d = document.createElement('div'); d.textContent = t; return d.innerHTML; }

function pintarTabla(productos) {
    const tbody = document.getElementById('tablaProductos');
    if (!productos.length) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center">Sin resultados</td></tr>';
        return;
    }
    tbody.innerHTML = productos.map(p => `
        <tr>
            <td>${p.id}</td>
            <td>${esc(p.description)}</td>
            <td>${Number(p.price).toFixed(2)}</td>
            <td>${p.stock}</td>
            <td>
                <button class="btn btn-sm btn-warning" onclick='editar(${JSON.stringify(p)})'>Editar</button>
                <button class="btn btn-sm btn-danger" onclick="ejecutarAccion('eliminar', {id: ${p.id}})">Eliminar</button>
            </td>
        </tr>`).join('');
}

/* ---------- Editar / limpiar ---------- */
function editar(p) {
    form.id.value = p.id;
    form.description.value = p.description;
    form.price.value = p.price;
    form.stock.value = p.stock;
    document.getElementById('tituloForm').textContent = 'Editar producto #' + p.id;
    document.getElementById('btnGuardar').textContent = 'Actualizar';
    document.getElementById('btnCancelar').classList.remove('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function limpiarFormulario() {
    form.reset();
    form.id.value = '';
    mostrarErrores({});
    document.getElementById('tituloForm').textContent = 'Crear producto';
    document.getElementById('btnGuardar').textContent = 'Guardar';
    document.getElementById('btnCancelar').classList.add('d-none');
}

/* ---------- Eventos ---------- */
form.addEventListener('submit', e => {
    e.preventDefault();
    const accion = form.id.value ? 'modificar' : 'guardar'; // decide guardar o modificar
    ejecutarAccion(accion, {
        id: form.id.value,
        description: form.description.value,
        price: form.price.value,
        stock: form.stock.value,
    });
});

document.getElementById('btnCancelar').addEventListener('click', limpiarFormulario);

let temporizador;
document.getElementById('buscador').addEventListener('input', e => {
    clearTimeout(temporizador);
    temporizador = setTimeout(() => ejecutarAccion('buscar', { termino: e.target.value.trim() }), 300);
});

ejecutarAccion('buscar'); // carga inicial
