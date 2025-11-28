@extends('mcr.menu_completo')
@section('contenido_pagina')
<script>
    @php
        $emarsys_info = App\Http\Controllers\ParametroController::getParametro('EMARSYS_INFO');
        $id_pedido = isset($envios[0]) ? $envios[0]->id_pedido : 0;
        $meliflex = App\Http\Controllers\ParametroController::getParametro('ROTULO_MELIFLEX');
        $meliflex = $meliflex ?: '';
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
    @if ($emarsys_info && $emarsys_info == 'SI')
        var nroMaterialSap = "";
        var precio = "";
        var array = [];
        var idPedido =  {{ $id_pedido }};
        var numero_oferta =  {{ ($id_pedido!= 0) ? App\Pedidos::find($id_pedido)->numero_oferta : 0 }};
        //console.log(numero_oferta)
        var logistica = 'pickup';
        var cambio_logistica = true;

        @foreach ($envios as $envio)
            nroMaterialSap = {{$envio->codigo_de_material_SAP}};
            precio =  {{$envio->precioUnitario}};
            array.push({"item": nroMaterialSap, "price":precio, "quantity": 1});

            var logistica_envio = '{{$envio->logistica}}';
            if(logistica_envio != 'pickup' && cambio_logistica){
                logistica = 'drop_off';
                cambio_logistica = false;
            }
        @endforeach

        ScarabQueue.push(['setEmail', '{{ auth()->user()->email }}']);
        ScarabQueue.push(['cart', []]);

        ScarabQueue.push(['purchase', {
            orderId: numero_oferta,
            items: [
            ...array
            ]
        }]);

        ScarabQueue.push(['tag', 'logistica', {'modo': logistica}]);
        ScarabQueue.push(['go']);
    @endif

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
                <h3 class="text-correo-semibold">Confirmación de pago</h3>
            </div>
        </div>
        
        <div class="col-12">
            <div class="row">
                <div class="col-lg-12">
                    <h6 class="mb-1 text-muted" style="font-size: 18px;">
                        {{ $tns == 'all' ? '¡Genial! Tu pago fue procesado correctamente.' : 'Recibimos tu pago correctamente.' }}
                    </h6>

                </div>
            </div>
            <div class="row my-3">
                <div class="col-md-12">
                    <h6 class="gilroy-medium text-muted mb-0">Ítems generados: {{count($envios)}}</h6>
                    <small class="text-muted mt-3">
                            Podrás revisar tus envíos pagados desde 
                            <a class="text-decoration-none btn-correo-link-primary px-0" href="{{ url('/serviciosPostalesPagados') }}">aquí</a>
                    <small>
                </div>
            </div>
            <div class="row my-3">
                <div class="col-lg-12">
                    <div class="dvEnvios" style="max-height: 375px; overflow: auto;">
                        <table class="table table-hover mcr-table table-responsive">
                            <thead class="text-center align-middle">
                                <th class="table-header" scope="col">Integración</th>
                                <th class="table-header" scope="col">N° Integración</th>
                                {{-- <th class="table-header" scope="col">origen</th> --}}
                                <th class="table-header" scope="col">Destino</th>
                                <th class="table-header" scope="col">Cantidad</th>
                            </thead>
                            <tbody>
                                @foreach ($envios as $envio)
                                    <tr>
                                        @if($envio->cli_grupo)
                                            <td class="table-text text-center"><div>{{ $envio->cli_grupo }} </div></td>
                                        @else
                                            <td class="table-text text-center"><div>MiCorreo </div></td>
                                        @endif
                                        @if($envio->idPedidoPaqueteCliente)
                                            <td class="table-text text-center"><div>{{ $envio->orderNumber }} </div></td>
                                        @else
                                            <td class="table-text text-center"><div>- </div></td>
                                        @endif
                                        {{-- <td class="table-text text-center"><div>{{ $envio->origen_calle }} </div></td> --}}
                                        <td class="table-text text-center"><div>{{ $envio->destino_nombre  }}</div></td>
                                        <td class="table-text text-center"><div>{{ $envio->cantidad }}</div></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    @if (session('remote_login') != null)
                    <div style="margin-top:10px;">
                        <a href="{{url('remoteLoginSIE')}}" class="btn btn-correo-primary">
                            Volver a SIE
                        </a> 
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@include('mcr.footer2')
@endsection
