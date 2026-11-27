@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card mb-4">
        <div class="card-header" id="tituloForm">Crear producto</div>
        <div class="card-body">

            {{-- Alert de Bootstrap para errores del formulario --}}
            <div id="alerta" class="alert alert-danger d-none" role="alert"></div>

            <form id="formProducto" novalidate>
                <input type="hidden" id="id" name="id">

                <div class="mb-3">
                    <label for="description" class="form-label">Descripción</label>
                    <input type="text" class="form-control" id="description" name="description" placeholder="Descripción">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Precio</label>
                    <input type="number" step="0.01" class="form-control" id="price" name="price" placeholder="Precio">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="mb-3">
                    <label for="stock" class="form-label">Stock</label>
                    <input type="number" class="form-control" id="stock" name="stock" placeholder="Stock">
                    <div class="invalid-feedback"></div>
                </div>

                <button type="submit" class="btn btn-primary" id="btnGuardar">Guardar</button>
                <button type="button" class="btn btn-secondary d-none" id="btnCancelar">Cancelar edición</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Listado de productos</span>
            <input type="text" id="buscador" class="form-control w-50" placeholder="Buscar por descripción o ID...">
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr><th>ID</th><th>Descripción</th><th>Precio</th><th>Stock</th><th>Acciones</th></tr>
                </thead>
                <tbody id="tablaProductos"></tbody>
            </table>
        </div>
    </div>
</div>

{{-- SweetAlert2 + lógica JS --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    window.RUTA_PROCESAR = "{{ route('productos.procesar') }}";
</script>
<script src="{{ asset('js/productos.js') }}"></script>
@endsection
