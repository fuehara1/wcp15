@extends('layouts.app_correo')

@section('content')

<script>
var templateurl = "review";
var eltoken = "<?php echo csrf_token() ?>";
var laurl= "{{ url('/') }}";


function inicialPost(){
	document.forms["frmPostInicialDecidir"].submit();

}

</script>

<script src="{{ asset('js/envios.js') }}"></script>
    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Review</h1>
                </div>
                <!-- /.col-lg-12 -->
    </div>

    <!-- Bootstrap Boilerplate... -->
    <div class="row">
        <div class="col-lg-12">
            
   
            <!-- Current Envios -->
            @if (count($envios) > 0)
                <div class="panel panel-default">
                    <div class="panel-heading">
                        Envios Actuales
                    </div>

                    <div class="panel-body">
                        <div class="table-responsive">
                        <table class="table table-striped envio-table">
                            <thead>
                                <th>peso</th>
                                <th>largo</th>
                                <th>ancho</th>
                                <th>altura</th>


                            </thead>
                            <tbody>
                                @foreach ($envios as $envio)
                                    <tr>
                                        <td class="table-text"><div>{{ $envio->peso }}</div></td>
                                        <td class="table-text"><div>{{ $envio->largo }}</div></td>
                                        <td class="table-text"><div>{{ $envio->ancho }}</div></td>
                                        <td class="table-text"><div>{{ $envio->altura }}</div></td>
                 
                                     
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                         </div>    
                    </div>
					
					 <div class="panel-body">
                        <div class="table-responsive">
							<p>Forma de pago: {{ $forma }}</p>
							<p>Medio de pago: {{ $medio_pago }}</p>
                         </div>    
                    </div>
					
                </div>
            @endif
        </div>
		
		

		
		<form action='{{ $url_decidir }}' method='POST' name='frmPostInicialDecidir' id='frmPostInicialDecidir'>
		<input type='hidden' name='NROCOMERCIO' value="{{ $NROCOMERCIO }}">
		<input type='hidden' name='NROOPERACION' value="{{ $NROOPERACION }}">
		<input type='hidden' name='MONTO' value="{{ $MONTO }}">
		<input type='hidden' name='CUOTAS' value="{{ $CUOTAS }}">
		<input type='hidden' name='URLDINAMICA' value= "{{ $URLDINAMICA }}">
		<input type='hidden' name='MEDIODEPAGO' value="{{ $MEDIODEPAGO}}" >
		<input type='hidden' name='EMAILCLIENTE' value="{{ $EMAILCLIENTE }}">
		<input type='hidden' name='PARAMSITIO' value="{{ $PARAMSITIO }}"> 
		</form>
		
		<button type="button" onclick="inicialPost();" class="btn btn-success" alt="inicialPost" title="inicialPost" >
			<!--i class="fa fa-btn fa-cart"></i-->Pago
		</button>  
		
		
        <form action="{{ url('payment/') }}" method="GET">
        {{ csrf_field() }}
        {{ method_field('CART') }}
        <button type="submit" class="btn btn-success">
            <i class="fa fa-btn fa-cart"></i>Seguir Prueba
        </button>
		
		<button type="submit" class="btn btn-success">
			<!--i class="fa fa-btn fa-cart"></i-->Cancelar
		</button>
        </form>
    </div>
@endsection


    
