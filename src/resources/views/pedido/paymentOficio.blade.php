@extends('mcr.menu_completo')
@section('contenido_pagina')

    <script>
    dataLayer.push({'event':'envio_pedido'});

    $( document ).ready(function() {
        setTimeout(function() {
    		window.location.href = "{{ url('/dashboard') }}";
    	}, 1111115000); // kb-156 - antes 5000
    });
    </script>
<style>
    	td div{
		font-size: 14px;
		color: #49454f;
	}
</style>
<div class="container-fluid bg-correo-very-light-grey p-5 pt-4">
    <div class="row justify-content-center ">

        <div class="col-12 mx-5 ">
            <div>
                <h3 class="text-correo-semibold">Confirmación de pago</h3>
            </div>
        </div>

        <div class="col-12 ">
            <div class="row">
                <div class="col-lg-12">
                    <h6 class="mb-1 text-muted" style="font-size: 18px;">
                        ¡Genial! Tu pago fue procesado correctamente.
                    </h6>
                </div>
            </div>
            <div class="row my-3">
                <div class="col-md-12">
                    {{-- <h6 class="gilroy-medium text-muted mb-0">Ítems generados: {{count($envios)}}</h6> --}}
                    <small class="text-muted mt-3">
                        Recordá ingresar a la sección "mis comprobantes" para descargar el comprobante de pago en formato PDF
                    <small>
                </div>
            </div>
            <div class="row my-3">
                <div class="col-lg-12">
                    <div class="panel-heading">
                        Envios Actuales
                    </div>
                    <div class="dvEnvios" style="max-height: 375px; overflow: auto;">
                        <table class="table table-hover mcr-table table-responsive">
                            <thead>
                                <th class="text-correo-semibold table-text text-center">Cámara</th>
                                <th class="text-correo-semibold table-text text-center">N° de expediente</th>
                                <th class="text-correo-semibold table-text text-center">Año</th>
								<th class="text-correo-semibold table-text text-center">Cant. de gestiones</th>
                                <th class="text-correo-semibold table-text text-center">Precio unitario</th>
                            </thead>
                            <tbody>
                                @foreach ($envios as $envio)
                                    <tr>                                        
                                        <td class="table-text text-center"><div>{{ $envio->camara_oficio }} </div></td>
                                        <td class="table-text text-center"><div>{{ $envio->expe_oficio }}</div></td>
                                        <td class="table-text text-center"><div>{{ $envio->year_oficio }}</div></td>
										<td class="table-text text-center"><div>{{ (int)$envio->cantidad }}</div></td>
                                        <td class="table-text text-center"><div>${{ number_format((float)$envio->precioUnitario, 2, ',', '.')}}</td>  												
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
                            <a href="{{ url('/dashboard') }}" class="btn btn-correo-tertiary pb-0">
                                Inicio
                            </a>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>  
@endsection