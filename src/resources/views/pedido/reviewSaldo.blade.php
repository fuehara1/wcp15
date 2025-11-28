@extends('layouts.app_correo')

@section('content')



<style>


#page-wrapper{
    margin: 0 auto;
    width: 90%;


}



</style>

<script>
var templateurl = "review";
var eltoken = "<?php echo csrf_token() ?>";
var laurl= "{{ url('/') }}";

</script>

<script src="{{ asset('js/envios.js') }}"></script>
    <div class="row">
                <div class="col-lg-12">
                   <h1 class="page-header"><!--span class="fa fa-truck fa-fw" style="font-size:2em;vertical-align:middle;color:#aaa"></span> Pedido de envío<br><span style="padding-left:110px;font-size:0.7em;color:#777"> revisión del pedido antes de confirmar el pago</span--></h1>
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
								<th>origen</th>
                                <th>destino</th>
                                <th>peso</th>
                                <th>largo</th>
                                <th>ancho</th>
                                <th>altura</th>


                            </thead>
                            <tbody>
                                @foreach ($envios as $envio)
                                    <tr>
										
										<td class="table-text"><div>{{ $envio->origen_provincia_nombre }} </div></td>
										<td class="table-text"><div>{{ $envio->destino_provincia_nombre }} - {{ $envio->destino_nombre  }}</div></td>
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
							@if ($medio_pago != null)
								<p>Medio de pago: {{ $medio_pago }}</p>
							@endif
                         </div>    
                    </div>
					
                </div>
            @endif
        </div>

		
		
		
		<form action="{{ url('saldo/form') }}" method="GET">
        {{ csrf_field() }}
        {{ method_field('CART') }}
        <!--button type="submit" class="btn btn-success">
            <i class="fa fa-btn fa-check-square-o"></i>Confirmar pago
        </button>

		<button type="submit" class="btn btn-success">
			<i class="fa fa-btn fa-ban" title="Cancela el proceso de pago"></i>Cancelar
		</button-->


						<div class="row" style="margin:0 auto; float:none; text-align:center;margin-bottom:60px;margin-top:60px;">
							<button type="button" class="btn btn-arrow-right btn-arrow-siguiente"  onclick="window.history.back()">
								Forma de pago
							</button>
							<button type="button" class="btn  btn-arrow-right btn-arrow-actual"  onclick="return false;">
								Revisando el pedido
							</button>
							<button type="submit" class="btn btn-arrow-right btn-arrow-siguiente"  >								
								Confirmar pago
							</button>			
							<button type="submit" class="btn btn-arrow-right btn-arrow-inactivo"  onclick="return false;" >							
								Pagar
							</button>			
						</div>


        </form>
	</diV>	
	
        <!-- form action="{{ url('paymentDecidir/') }}" method="GET">
        {{ csrf_field() }}
        {{ method_field('CART') }}
        <button type="submit" class="btn btn-success">
            <i class="fa fa-btn fa-cart"></i>Seguir Prueba
        </button>
		
		<button type="submit" class="btn btn-success">
			<i class="fa fa-btn fa-cart"></i>Cancelar
		</button>
        </form -->
@endsection


    
