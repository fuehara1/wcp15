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
  width: 200px;
  margin: 0 auto;
  table-layout: fixed;
}

.table th, .table td {
  text-align: left;
  padding: 5px 10px;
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
                <h3 class="fw-semibol mt-3">Administrar CUIT</h3>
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
                <form id="form-oficio" action="{{ url('/admin/cuit') }}" role="form" method="POST">
                {{ csrf_field() }}
                <div class="d-flex flex-column align-items-center">
                  <div class="d-flex align-items-center">
                      <div class="form-group form-floating d-flex align-items-center">
                          <input type="number" id="cuit" name="cuit" data-bs-toggle="tooltipCla" class="form-control" placeholder="CUIT" style="width: 200px; margin-right: 10px;" required>
                          <label for="cuit" class="fs-correo-ne">CUIT</label>
                      </div>
                      <button type="submit" id="save-button" class="btn btn-correo-primary">Agregar CUIT</button>
                  </div>
              </div>
              </form>
                  <form id="form-borrar" action="{{ url('/admin/cuit/delete') }}" role="form" method="POST">
                    {{ csrf_field() }}
                    <div class="container d-flex justify-content-center" style="margin-top: 20px;">
                        <div class="table-responsive" style="width: 30%; max-height: 600px; overflow-y: auto;">
                            <table class="table table-hover mcr-table">
                                <thead class="text-center align-middle">
                                    <th class="table-header text-center" style="width: 70px;">CUIT</th>
                                    <th class="table-header" style="width: 3px;"></th>
                                </thead>
                                <tbody>
                                    @foreach($CUITS as $CUIT)
                                    <tr>
                                        <td class="table-text text-center">{{ $CUIT->CUIT }}</td>
                                        <td class="table-text text-center">
                                            <div class="row m-0">
                                                <input type="hidden" name="cuit" value="{{ $CUIT->CUIT }}">
                                                <button style="float:left;" type="button" class="btn btn-gris btn-xs delete-btn" alt="Borrar" title="Borrar">
                                                    <i class="fa fa-btn fa-trash" style="color:#BEBEBE; font-size:17px;"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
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
<script src="{{ asset('js/admin-cuit/admin-cuit.js') }}"></script>

<script>
  const deleteBtns = document.querySelectorAll('.delete-btn');

deleteBtns.forEach(btn => {
    btn.addEventListener('click', function() {
        const cuit = this.closest('tr').querySelector('input[name="cuit"]').value;

        $('#modal-content').addClass('modal-md');
        confirm2(
            "&iquest;Est&aacute;s seguro que deseas eliminar el CUIT " + cuit + "?",
            "borrarCuit('" + cuit + "')"
        );
        $('#modal-content').removeClass('modal-md');
    });
});

// Función que se ejecuta cuando el usuario confirma la acción
function borrarCuit(cuit) {
    $('#modal').modal('hide'); // Cerrar el modal
    $('#form-borrar').find('input[name="cuit"]').val(cuit); // Establecer el valor del CUIT en el formulario
    $('#form-borrar').submit(); // Enviar el formulario
}
</script>
@endsection