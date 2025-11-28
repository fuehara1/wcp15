<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}">
@section('styles')

@endsection

<style>
    
.form-floating label.test {
  transform: translateY(-50%);
}

.chkSelecTodosId,
.chkradios {
  height: 18px;
  width: 18px;
}

@media (min-width: 1200px) {
  .row.mx-0.mx-md-5 {
      margin-right: 9rem !important;
      margin-left: 9rem !important;
      margin-top: 1rem;
  }
}

.form-floating>.form-control,
.form-floating>.form-control-plaintext,
.form-floating>.form-select {
  height: 38px !important;
}

input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

input[type=number] {
  -moz-appearance: textfield;
}

.card {
  border-radius: 10px !important;
  border: 0 !important;
}

h4 {
  font-family: "Gilroy-SemiBold" !important;
}

.card-shadow {
  box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.175) !important;
}

.input-group-text {
  background-color: white !important;
  border: 0 !important;
}

.card.d-inline-flex.card-shadow {
  width: 216px;
}

.fade {
  opacity: 0;
  transition: opacity 0.3s ease-in-out;
}

.fade.show {
  opacity: 1;
}

.animated-inputs {
  opacity: 0;
  transition: opacity 0.5s ease-in-out;
  max-height: 0;
  overflow: hidden;
}

.animated-inputs.active {
  opacity: 1;
  max-height: 200px; /* ajusta según sea necesario */
}

input.form-control {
  height: 38px !important;
}

li.lista {
  border-bottom: 3px solid #FFCE00;
}

ul {
  border: 0;
}

.mi-boton {
  width: 100%;
  height: 100%;
  display: flex;
  border: none;
  text-align: left;
}

.mi-boton::after {
  min-width: 20px;
  content: "";
  margin-left: auto;
  display: inline-block;
  width: 1.25rem;
  height: 1.25rem;
  background-image: url('data:image/svg+xml,%3csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="%23212529"%3e%3cpath fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/%3e%3c/svg%3e');
  background-size: cover;
  transition: transform 0.2s ease-in-out;
}

.mi-boton:not(.collapsed)::after {
  background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23052c65'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
  transform: rotate(-180deg);
}

.col-3 {
  min-width: 240px;
  margin-bottom: 24px;
}

.titulo-item {
  max-width: 19rem;
}

.tab-pane.fade {
  max-width: 59rem;
}

.input-size {
  flex: none;
  width: 42px !important;
}
.alert {
  transition: opacity 0.6s ease-out;
}

.centered-container {
display: flex;
flex-direction: column;
align-items: center;
margin-bottom: 1rem;
}

.centered-form {
display: flex;
align-items: center;
justify-content: center;
margin-bottom: 0.5rem;
}

#usuarios-encontrados {
margin-top: 0.5rem;
}

.table {
  width: 100%;
  table-layout: fixed;
}
.table th, .table td {
  padding: 2px 5px; 
  vertical-align: middle;
}
.table th.id-column, .table td.id-column {
  width: 20px;
  text-align: left;
}
.table th.product-column, .table td.product-column {
  width: 100px;
  text-align: left;
}
.table th, .table td {
  width: 10px;
}
.table th:last-child, .table td:last-child {
  width: 180px;
}

.custom-checkbox input[type="checkbox"] {
            opacity: 0;
            position: absolute;
        }

        /* Contenedor para el checkbox personalizado */
        .custom-checkbox {
            display: inline-block;
            position: relative;
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        /* Estilo del cuadrado del checkbox */
        .custom-checkbox span {
            display: inline-block;
            width: 100%;
            height: 100%;
            border: 2px solid #ccc;
            border-radius: 4px;
            background-color: white;
            position: relative;
        }

        /* Estilos cuando el checkbox está marcado */
        .custom-checkbox input[type="checkbox"]:checked + span {
            background-color: red;
            border-color: red;
        }

        /* Mostrar la X cuando el checkbox está marcado */
        .custom-checkbox input[type="checkbox"]:checked + span::after {
            content: 'X';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 16px;
            color: white;
        }
        </style>

@extends('mcr.menu_completo')
@section('contenido_pagina')
<div class="container-fluid bg-correo-very-light-grey px-5">
    <div class="row justify-content-center">
        <div class="col-xs-12 px-2">
            <div>
                <h3 class="fw-semibol mt-3">Administrar Franquicias</h3>
            </div>
        </div>
    </div>
    <div class="row mt-2 mb-5 mx-0 px-0">
        <div class="container">
			<!-- Mostrar mensajes de éxito -->
			@if(session('success'))
			<div class="alert alert-success">
				{{ session('success') }}
			</div>
			@endif

			<!-- Mostrar mensajes de error -->
			@if(session('error'))
			<div class="alert alert-danger">
				{{ session('error') }}
			</div>
			@endif
            <div class="card-body">
                <div class="position-relative">
                    <form id="form-oficio" action="{{ url('/admin/franquicias') }}" role="form" method="POST">
						{{ csrf_field() }}
						<!-- Campo oculto para almacenar el ID del usuario -->
						<input type="hidden" name="usuario" id="usuario-id" value="">
						
						<!-- Campo de búsqueda de usuario -->
                        <div class="d-flex flex-column align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="form-group form-floating d-flex align-items-center">
                                    <input type="text" id="search" name="search" data-bs-toggle="tooltipCla" class="form-control" placeholder="N° Cliente" style="width: 200px; margin-right: 10px;" required>
                                    <label for="search" class="fs-correo-ne">N° Cliente</label>
                                </div>
                                <button type="button" id="search-button" class="btn btn-correo-primary">Buscar</button>
                            </div>
                            <!-- Mostrar los detalles del usuario encontrado -->
                            <div id="usuarios-encontrados" class="mt-3"></div>
                        </div>
                                                                                           
						<!-- Botón de Guardar -->
						<div class="d-flex justify-content-end mt-3">
							<button type="submit" id="save-button" class="btn btn-correo-primary" style="height: 44px; width: 124px; padding: 0;" disabled>
								Guardar
							</button>
						</div>
						<div class="col-xs-12 px-2">
							<div>
								<span class=" gilroy-medium">Servicios a excluir para el franquiciado</span>
							</div>
						</div>
						<!-- Tabla de franquicias -->
						<table class="table table-striped envio-table">
                            <thead class="">
                                <tr>
                                    <th>
                                      <label class="custom-checkbox">
                                        <input type="checkbox" id="select-all" class="chkradios" style="margin-bottom: 5px;" disabled>
                                        <span class="custom-checkbox"></span>
                                      </label>
                                    </th>
                                    <th class="id-column">ID</th>
                                    <th class="product-column">Producto</th>
                                    <th>Material SAP</th>
                                </tr>
                            </thead>
                            <tbody id="franquicias-table-body">
                                @foreach($franquicias as $franquicia)
                                    <tr>
                                        <td class="table-text">
                                        <label class="custom-checkbox">
                                            <input type="checkbox" class="chkradios" name="franquicias[]" value="{{ $franquicia->id }}" disabled>
                                            <span class="custom-checkbox"></span>
                                        </label>

                                          </td>
                                        <td class="table-text id-column">{{ $franquicia->id }}</td>
                                        <td class="table-text product-column">{{ $franquicia->Producto }}</td>
                                        <td class="table-text">{{ $franquicia->mat_sap }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
					</form>					
                </div>
            </div>
        </div>
    </div>

    @include('common.errors')
    @include('common.success')
    @include('common.warning')
</div>

@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
@include('mcr.footer2')
@include('chatbot')

@endsection

@section('js')

<script type="text/javascript" src="{{ asset('js/jquery.mask.js') }}"></script>

<script>
    const buscarUsuariosUrl = "{{ url('/admin/buscar-usuarios') }}";
</script>
<script src="{{ asset('js/admin-franquicias/admin-franquicias.js') }}"></script>
	
@endsection