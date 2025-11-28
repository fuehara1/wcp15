@extends('layouts.app_correo')

@section('content')

<script>
dataLayer.push({'event':'envio_pedido'});

$( document ).ready(function() {
    setTimeout(function() {
		window.location.href = "{{ url('/dashboard') }}";
	}, 1111115000); // kb-156 - antes 5000
});
</script>
    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header"><!--span class="fa fa-truck fa-fw" style="font-size:2em;vertical-align:middle;color:#aaa"></span--> ¡Éxito!</h1>
                </div>
                <!-- /.col-lg-12 -->
    </div>
    <!-- Bootstrap Boilerplate... -->
    <div class="row">
        <div class="col-lg-12">        
            <h2>Pago procesado correctamente<h2>
			<h4><div><br><br>Recordá ingresar a la sección "mis comprobantes" para descargar el comprobante de pago en formato PDF</a></div></h4>
        <!-- Current Envios -->
          </div>
	
        <div class="col-lg-12">
            <!-- Current Envios -->
            @if (count($envios) > 0)
                <div class="panel panel-default">

                    <div class="panel-body">
                        <div class="table-responsive">
                        <table class="table table-striped envio-table">
                            <thead>
                                <th>N° de expediente / Referente</th>
                                <th>Precio unitario</th>
                            </thead>
                            <tbody>
                                @foreach ($envios as $envio)
                                    <tr>										
										<td class="table-text"><div>{{ $envio->expe_telegrama }}</div></td>
                                        <td class="table-text"><div>{{ $envio->precioUnitario }}</div></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                         </div>    
                    </div>					
                </div>
            @endif
			
			
        </div>
    </div>
    <div style="margin-top:10px;">
        <form action="{{ url('/dashboard') }}" method="GET">
        
			<a href="{{ url('/dashboard') }}" class="btn btn-success">
				<!--i class="fa fa-btn fa-tachometer"></i--> Inicio
			</a>
			
			<a href="{{ url('/telegramas') }}" class="btn btn-success">
				<!--i class="fa fa-btn fa-tachometer"></i--> Nuevo Pago
			</a>
        </form>
    </div>
	<br/>
	<br/>
	<br/>
	<br/>
@endsection


    

