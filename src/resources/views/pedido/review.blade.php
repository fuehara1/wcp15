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

function checkout( id ){ 
	$("#reviewFrm").attr('action', "{{ url('review/checkout')}}" );
	$("#reviewFrm").attr('method', "POST" );
	$('#reviewFrm').append('<input type="hidden" name="id_ped" value="'+id+'" />');
	$("#reviewFrm").submit();	
}

</script>

<script src="{{ asset('js/envios.js') }}"></script>
    <div class="row">
                <div class="col-lg-12">
                   <h1 class="page-header"><!-- span class="fa fa-truck fa-fw" style="font-size:2em;vertical-align:middle;color:#aaa"></span--> Revisar<br><span style="padding-left:110px;font-size:0.7em;color:#777"> revisión del pedido antes de confirmar el pago</span></h1>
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
                                <th>peso (gr)</th>
                                <th>largo (cm)</th>
                                <th>ancho (cm)</th>
                                <th>altura (cm)</th>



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
						 <div class="table-responsive">
							@if ($monto != null)
								<p>Monto Total: {{ $monto }}</p>
							@endif
                         </div>    
                    </div>
					
                </div>
            @endif
        </div>


		<form action="{{ url('spsdecidir/form') }}" method="POST" id="reviewFrm">
        {{ csrf_field() }}

        <!--button type="submit" class="btn btn-success">
            <i class="fa fa-btn fa-check-square-o"></i>Confirmar pago
        </button>

		<button type="submit" class="btn btn-success">
			<i class="fa fa-btn fa-ban" title="Cancela el proceso de pago"></i>Cancelar
		</button-->

<!--div class="row" style="margin:0 auto; float:none; text-align:left;background-image: url('/img/pasopaso_pago_linea1.svg');height: 50px;background-repeat: no-repeat;width: 460px;padding: 0;background-size: 460px;">

		<button type="button" onclick="enviarForm('checkout');" style="background-color: transparent;height: 23px;position: absolute;/*! top: 28px; */width: 23px;/*! left: 0px; *//*! float: left; */margin-top: 28px;border: none;/*cursor:not-allowed*/"></button>
	
		<button type="button" onclick="return false" style="background-color: transparent;height: 23px;position: absolute;/*! top: 28px; */width: 23px;/*! left: 0px; *//*! float: left; */margin-top: 28px;margin-left: 139px;border: none;cursor:not-allowed;"></button>
	

		<button type="button" onclick="enviarForm('confirmar')" style="background-color: transparent;height: 23px;position: absolute;/*! top: 28px; */width: 23px;/*! left: 0px; *//*! float: left; */margin-top: 28px;margin-left: 289px;border: none;"></button>
	
	
		<button type="button" style="background-color: transparent;height: 23px;position: absolute;/*! top: 28px; */width: 23px;/*! left: 0px; *//*! float: left; */margin-top: 28px;margin-left: 438px;border: none;cursor:not-allowed"></button>
		
		{{-- se mantiene el button submit hidden para que evalue el atributo required del tag <select> y se lo activa x evento click() --}}
		<button id=btnsubmit type=submit style="visibility:hidden;"></button>
	
					<img id="imgbolita" src="/img/pasopaso_pago_bola.svg" style="position:absolute; margin-left: 118px;margin-top: -1px;  transition:all 0.6s ease-in-out">

</div-->
<div class="col-lg-12" style="margin-bottom:60px;margin-top:60px;clear:both">	



	<div style="margin:0 auto; text-align:center;">
		<!--div class="row" style="margin:0 auto; float:none; text-align:left;background-image: url('/img/pasopaso_pago_linea1.svg');height: 29px;background-repeat: no-repeat;width: 314px;padding: 0;background-size: 314px;">
			<img id="imgbolita" src="/img/pasopaso_pago_bola.svg" style="position:absolute; margin-left: 136px;margin-top: -2px;  transition:all 0.6s ease-in-out">
		</div-->
		<div style="width:500px;margin:0 auto; text-align:left;">
			<!--button type="button" onclick="enviarForm('checkout');"  style="background-color: transparent;position: absolute; border: none;">Forma pago</button>
		
			<button type="button" onclick="return false" disabled="disabled" style="background-color: transparent;position: absolute;margin-left: 144px;border: none;">Revisar</button>
		

			<button type="button" onclick="enviarForm('confirmar')" style="background-color: transparent;position: absolute;margin-left: 299px;border: none;">Pagar</button-->
			<button type="button"  class="btn btn-arrow-right btn-arrow-siguiente" onclick="enviarForm('checkout');"  >Forma de pago</button>
		
			<button type="button" class="btn  btn-arrow-right btn-arrow-actual" >Revisar</button>
		

			<button type="button" onclick="enviarForm('confirmar');" class="btn btn-arrow-right btn-arrow-siguiente"  >Pagar</button>
		
			<!--button type="button" onclick="return false;" class="btn btn-arrow-right"  style="background-color:#254888; cursor:default ;color:#fff;">Confirmar</button-->

			
			{{-- se mantiene el button submit hidden para que evalue el atributo required del tag <select> y se lo activa x evento click() --}}
			<button id=btnsubmit type=submit style="visibility:hidden;"></button>
		</div>
	</div>
</div>
	<script>

	function revertirAnim(donde){
		switch (donde) {
			case "checkout":
				$('#imgbolita').css('padding-left','-22px');
				break;
			case "review":
				$('#imgbolita').css('padding-left','118px');
				break;
			case "confirmar":
				$('#imgbolita').css('padding-left','152px');
				break;
			case "pagar":
				$('#imgbolita').css('padding-left','415px');
				break;
		}
		
	}
	
	
	
	function enviarForm(donde){
		switch (donde) {
			case "checkout":
				$('#imgbolita').css('padding-left','-22px');
				setTimeout(function(){
					checkout({{ $envios[0]->id_pedido }});
				},900);
				break;
			case "review":
				$('#imgbolita').css('padding-left','118px');
				break;
			case "confirmar":
				$('#imgbolita').css('padding-left','150px');
				setTimeout(function(){
								$('#btnsubmit').click();
							},900);
				break;
			case "pagar":
				$('#imgbolita').css('padding-left','415px');
				break;
			
		}
	}
	</script>		


						<!--div class="row" style="margin:0 auto; float:none; text-align:center;margin-bottom:60px;margin-top:60px;">
							<button type="button" class="btn btn-arrow-right" style="background-color:#ffc72c;color:#000;" onclick="checkout({{ $envios[0]->id_pedido }});">
								Forma de pago
							</button>
							<button type="button" class="btn  btn-arrow-right" style="background-color:#ffc72c;color:#000;cursor:not-allowed;border-color:#003087; " onclick="return false;">
								Revisando el pedido
							</button>
							<button type="submit" class="btn btn-arrow-right btn-arrow-naranja"  >
								<div style="float:left;width:52px;"><div><i id="pot" class="fa fa-btn fa-shopping-cart fa-fw animar-icono-avanzar"></i></div></div>								
								Confirmar pago
							</button>			
							<button type="submit" class="btn btn-arrow-right" style="background-color:#E47703;color:#777;cursor: not-allowed;" onclick="return false;" >							
								Pagar
							</button>			
						</div-->


        </form>
	</diV>	
	<script>	
		activarLink('envio');
	</script>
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


    
