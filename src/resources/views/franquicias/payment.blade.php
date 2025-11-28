@extends('mcr.menu_completo')
@section('contenido_pagina')
<script>
    @php
        $emarsys_info = App\Http\Controllers\ParametroController::getParametro('EMARSYS_INFO');
        $id_pedido = isset($envios[0]) ? $envios[0]->id_pedido : 0;
    @endphp
    const handleCheckboxChange = () => {
        const checkboxes = document.querySelectorAll('input[type="checkbox"]');
        const alMenosUnoMarcado = Array.from(checkboxes).some(checkbox => checkbox.checked);

        if (alMenosUnoMarcado) {
            $('#btn_armar_rotulos').attr('disabled',false);
        }else{
            $('#btn_armar_rotulos').attr('disabled',true);
        }
    };
    document.addEventListener('change', function(event) {
        // Verifica si el cambio ocurrió en un checkbox
        if (event.target.type === 'checkbox') {
        handleCheckboxChange();
        }
    });

    dataLayer.push({'event':'envio_pedido'});

    $( document ).ready(function() {
        setTimeout(function() {
    		window.location.href = "{{ url('/message-home') }}";
    	}, 1111115000);
        const checkboxes = document.querySelectorAll('input[type="checkbox"]');
        const alMenosUnoMarcado = Array.from(checkboxes).some(checkbox => checkbox.checked);

        if (alMenosUnoMarcado) {
            $('#btn_armar_rotulos').attr('disabled',false);
        }else{
            $('#btn_armar_rotulos').attr('disabled',true);
        }
    });

    function armar_rotulos(){
	var idsenv = obtenerIds();
	var laurl= "{{ url('/') }}";
	var url_retorno = "{{ route('getPdf') }}";

	var token="<?php echo csrf_token() ?>";

	if (idsenv == ""){
		alert2("Debe seleccionar al menos un env&iacute;o para poder continuar");
	} else 	{

		var data = {
              ids:idsenv,
              _token:token
            };   

        alert2("Mientras procesamos tus rótulos, podés seguir operando con normalidad.");

        //console.log(data);
        //return;
        var windowReference = window.open();
		window.jQuery.ajax({
		type: "POST",
		url: laurl + '/generarRotulos',
		data: data,
		dataType: 'text',
		success: function(result){
			windowReference.location = url_retorno;
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			unloading();
			on_error_session(XMLHttpRequest, textStatus, errorThrown);
		},
		dataFilter: function (data, type) { return data; }
		});
	}
}


</script>

<?php
    $tns = 'unknow';

    if(!isset($envios) || (isset($envios) && count($envios) == 0) ) {
        $tns = 'none';
    }

    if(isset($envios)){
       $cantidad_tns = 0;
        foreach ($envios as $envio) {
            if($envio->tn != null && $envio->tn != ''){
                $cantidad_tns++;
            }
        }

        if($cantidad_tns > 0){
            if ($cantidad_tns == count($envios)) {
                $tns = 'all';    
            } else {
                $tns = 'some';
            }
        } 
    }
?>
<div class="container-fluid bg-correo-very-light-grey p-5 pt-4">
    <div class="row justify-content-center ">
        <div class="col-12 mx-5 ">
            <div>
                @if (isset($noCotiza) && $noCotiza)
                    <h3 class="text-correo-semibold">Confirmación de generación de sellos</h3>  
                @else
                    <h3 class="text-correo-semibold">Confirmación de pago</h3>
                @endif
            </div>
        </div>
        
        <div class="col-12">
            <div class="row">
                <div class="col-lg-12">
                    <h6 class="mb-1 text-muted" style="font-size: 18px;">
                        @if($tns == 'all')
                                @if (isset($noCotiza) && $noCotiza)
                                    ¡Genial! Tus sellos fueron generados correctamente.
                                @else
                                    ¡Genial! Tu pago fue procesado correctamente.
                                @endif
                        @else
                                @if (isset($noCotiza) && $noCotiza)
                                    Recibimos tus sellos correctamente.
                                @else
                                    Recibimos tu pago correctamente.
                                @endif
                            
                        @endif
                    </h6>

                    {{-- @if ($tns == 'all')
                        <h4 class="my-3">{{ 'El pedido de tus envíos se procesó con éxito.' }}</h4> --}}

                    {{-- <div>
                        Recordá que podés operár con tus envíos <a class="" href="{{ url('/listadooperaciones') }}">desde aquí</a>
                    </div> --}}
                </div>
            </div>
            <div class="row my-3">
                <div class="col-md-12">
                    <h6 class="gilroy-medium text-muted mb-0">Ítems generados: {{count($envios)}}</h6>
                    <small class="text-muted mt-3">
                            @if ($tns == 'all')
                                @if (isset($noCotiza) && $noCotiza)
                                    Imprimí los sellos digitales que generaste 
                                @else
                                    Imprimí los sellos digitales que pagaste 
                                @endif
                            @elseif($tns == 'none')
                            {{ 'Estamos procesando tus rótulos, en breve podrás descargarlos desde ' }}
                            @else
                                {{ 'Aún estamos procesando algunos de tus rótulos, en breve podrás descargarlos desde' }}
                            @endif
                            <a class="text-decoration-none btn-correo-link-primary px-0" href="{{ url('/franquicias/pagados') }}">aquí</a>
                    <small>
                </div>
            </div>
            <div class="row my-3">
                <div class="col-lg-12">
                    <div class="dvEnvios" style="max-height: 375px; overflow: auto;">
                        <table class="table table-hover mcr-table table-responsive">
                            <thead class="text-center align-middle">
                                <th class="table-header" scope="col">Servicio</th>
                                <th class="table-header" scope="col">Detalle</th>
                                <th class="table-header" scope="col">Total</th>
                                <th class="table-header" scope="col">T&T</th>
                            </thead>
                            <tbody>
                                @foreach ($envios as $envio)
                                    <tr>
                                        <td class="table-text text-center"><div>{{ $envio->Producto }}</div></td>
                                        <td class="table-text text-center"><div>{{ $envio->Desc_Servicio }}</div></td>
                                        <td class="table-text text-center">
                                        <?php
											$precioUnitario = $envio->precioUnitario;

											// Asegurarse de que sea una cadena y limpiar posibles caracteres no deseados
											$precioUnitario = preg_replace('/[^0-9.,]/', '', $precioUnitario);

											// Reemplazar comas con puntos si hay más de una coma
											if (substr_count($precioUnitario, ',') > 1) {
												$precioUnitario = str_replace(',', '', $precioUnitario);
											} else {
												$precioUnitario = str_replace(',', '.', $precioUnitario);
											}

											// Convertir a número flotante (opcional)
											$precioUnitarioFloat = (float)$precioUnitario;

											// Formatear la cadena como dinero
											$precioUnitarioFormateado = '$' . number_format($precioUnitarioFloat, 2, ',', '.');
 											?>
                                            <div>{{ $precioUnitarioFormateado }}</div>
                                        </td>
                                        <td class="table-text text-center"><div>{{ $envio->tn }}</div></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div style="margin-top:10px;">
                        <form action="{{ url('/dashboard') }}" method="GET">
                            <a href="{{ url('/dashboard') }}" class="btn btn-correo-tertiary">
                                Inicio
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('mcr.footer2')
@endsection
