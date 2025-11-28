@extends('mcr.menu_completo')

@section('contenido_pagina')

<form method="POST" action="{{ route('login') }}">
{{ csrf_field() }}


<div id="inputs-container">
        @include('formAltaMasiva') <!-- Incluye el template del input -->
    </div>
    <div class="mb-3">
        <label for="cantidad-altas" class="form-label">Cantidad de altas:</label>
        <input type="number" id="cantidad-altas" name="cantidad_altas" class="form-control">
    </div>

    <button type="button" id="agregar-inputs" class="btn btn-primary">Agregar Altas</button>
    <button type="submit" class="btn btn-success">Guardar</button>
</form>

@if (Auth::check())
@include('mcr.footer2')
@else
@include('mcr.footer')
@endif
@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Función para guardar los valores actuales de los inputs
        function guardarValoresInputs() {
            let valoresInputs = [];
            document.querySelectorAll('#inputs-container input').forEach(input => {
                valoresInputs.push(input.value);
            });
            return valoresInputs;
        }

        // Función para agregar nuevos inputs dinámicamente
        function agregarInputsDinamicamente(cantidadAltas, valoresInputs) {
            let inputsContainer = document.getElementById('inputs-container');

            if (!isNaN(cantidadAltas)) {
                // Eliminar inputs existentes
                while (inputsContainer.firstChild) {
                    inputsContainer.removeChild(inputsContainer.firstChild);
                }

                // Agregar nuevos inputs según la cantidad especificada
                for (let i = 0; i < cantidadAltas; i++) {
                    let inputTemplate = document.createElement('div');
                    inputTemplate.innerHTML = `{!! addslashes(view('formAltaMasiva')->render()) !!}`;
                    inputsContainer.appendChild(inputTemplate.firstChild);
                }

                // Restaurar los valores de los inputs anteriores
                let inputs = document.querySelectorAll('#inputs-container input');
                inputs.forEach((input, index) => {
                    input.value = valoresInputs[index] || ''; // Asigna el valor anterior o vacío si no hay valor
                });
            }
        }

        // Agregar evento al botón "Agregar Inputs"
        document.getElementById('agregar-inputs').addEventListener('click', function () {
            // Guardar los valores actuales de los inputs
            let valoresInputs = guardarValoresInputs();

            // Obtener la cantidad de altas especificada
            let cantidadAltas = parseInt(document.getElementById('cantidad-altas').value);

            // Agregar nuevos inputs dinámicamente
            agregarInputsDinamicamente(cantidadAltas, valoresInputs);
        });


 
 
    });

</script>