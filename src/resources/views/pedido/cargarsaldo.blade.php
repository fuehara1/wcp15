@extends('layouts.app_correo')

@section('content')

<style>
#page-wrapper{
    margin: 0 auto;
    width: 90%;
}
</style>

<script>
	$( document ).ready(function() {
	 
		$('#carga_saldo').show();
	 
		$('#valor_diferencia').hide();
	 
		$("#tipo_saldo").change(function(){
			if ($(this).val()==''){
				$('#carga_saldo').fadeOut();
			} else {
				$('#carga_saldo').fadeIn();
			}
			switch($(this).val()){
				case 'favor' :
					$('#valor_diferencia').html('');
					$('#valorcargaTpl').prop('disabled',false);
					$('#valorcargaTpl').show();
					$('#valorcargaTpl').val('');
					$('#valorcargaTpl').focus();
					break;
				case 'faltante' :
				
					var v = '{{ $diferencia }}';
					
					v= v.replace('.',',');
					
					$('#valorcargaTpl').val(v);
					$('#valor_diferencia').show();
					$('#valor_diferencia').html(v);
					$('#valorcargaTpl').prop('disabled',true);
					$('#valorcargaTpl').hide();
					break;
				case 'total':
					var v = '{{ $total }}';
					v= v.replace('.',',');
					
					$('#valorcargaTpl').val(v);
					$('#valor_diferencia').show();
					$('#valor_diferencia').html(v);
					$('#valorcargaTpl').prop('disabled',true);
					$('#valorcargaTpl').hide();
					break;
			}
					
			/*	   if($(this).val() != 'favor'){
					   $('#carga_saldo').hide();
				   }else{
					   $('#carga_saldo').show();
				   }*/ 
				   
			});
	   
	   
		$('#valorcargaTpl').mask('999999,00');
	   
	   
		$('#cargaSaldo input').on('keypress',function(e){
				return e.which !== 13;  {{-- /****evita que el enter dispare el form de carga****/ --}}
		});
	   
	   
	});

	function iraCarga(){

		var monto = jQuery("#valorcargaTpl").val();
		jQuery("#valorcargaTpl").val( monto.replace(",",".") );
	
		$('#cargaSaldo').submit();
		
	}

	function validaMonto(){	

		if(jQuery("#medio").val() == "" ){
			alert2("Seleccionar tarjeta con la que realizarás el pago");
			return false;
		}
	
		var monto = jQuery("#valorcargaTpl").val();	
		monto = monto.replace(",",".");	
		
		if(monto.length > 9){
			alert2("El monto debe ser menor ");
		}
		
		
		if(validar_numero(monto)){
			monto = parseFloat(monto);
			if(monto > 0){			
					smonto = $('#valorcargaTpl').masked(monto.toString());	
					confirm2("¿Deseás cargar  <b>$" + smonto + "</b>?", "iraCarga();",undefined,{'lblTitle':'Confirmar monto a cargar', 'lblAceptar':'Sí','lblCancelar':'No'});
			}else{
				alert2("El monto debe ser mayor a 0 ");
			}
		}else{
		   alert2("El monto no es válido");
		}
  
	}
	
	function checkout( ){ 
		//location.href = "{{ url('checkout')}}";
		window.history.back();
	}
	
</script>
	<div class="panel-body">
		<div class="row">
					<div class="col-lg-12" >
						<h1 class="page-header" onmouseover="$('#ayudatitulo').stop().fadeIn();" onmouseout="$('#ayudatitulo').stop().fadeOut()"><!--i class="glyphicon glyphicon-piggy-bank" style="font-size:1.5em;vertical-align:middle;color:#aaa"></i--> Cargá en tu Saldo</h1>
							<div style="font-size: 0.8em;color: #999; margin-top: -30px;margin-bottom: 30px;"><span id="ayudatitulo" style="display:none">(<i>tu saldo</i> es el crédito en pesos ($) que tenés en nuestro sistema para realizar los pagos de tus envío)</span>&nbsp;&nbsp;</div>
					</div>
					<!-- /.col-lg-12 -->
		</div>
		@if ($mensaje)
			<div class="row">
				<div class="col-lg-6 alert alert-info">
					{{$mensaje}}
				</div>
			</div>
		@endif
		
		@include('common.errors')

			@if (session('status'))
			<div class="alert alert-success">
				{{ session('status') }}
			</div>
			@endif
			@if (session('warning'))
				<div class="alert alert-warning">
					{{ session('warning') }}
				</div>
			@endif
			
		<!-- Bootstrap Boilerplate... -->
		<form action="{{ url('/spsdecidir/form') }}" id="cargaSaldo" method="POST" >
			{{ csrf_field() }}

			<div class="row">
				<label for="saldo" class="col-sm-3 control-label v-alineacion" style="margin-top:20px;">Alternativas de carga de saldo 
					@if ($monto != null )
						<br><span style="font-size:0.8em;color:#999;">(Recargar diferencia o total de la operación del envío)</span>
					@endif	
				</label>
				<div class="col-sm-8 v-alineacion">
					<div class="col-sm-6">
						<select name="tipo_saldo" id="tipo_saldo" class="form-control" required>
							@if ($monto != null)
								<!--option value="total">Cargar total de la compra</option>
								<option value="faltante">Cargar faltante en saldo para el Total de la compra</option-->
								<option value="total">Cargar valor igual al total de la compra</option>
								<option value="faltante">Cargar diferencia en el saldo para cubrir el total de la compra</option>
								<option value="favor" selected="selected" >Cargar saldo a favor</option>
							@else
								<option value="favor" selected="selected" >Cargar saldo a favor</option>
							@endif
						</select >
					</div>
				</div>
			</div>
			<div class="row"  id="carga_saldo" >
				<label for="saldo" class="col-sm-3 control-label v-alineacion" style="margin-top:20px;">Valor en pesos ($) de la carga (Ej. 200,50)</label>
					<div class="col-sm-8 v-alineacion">
						<div class="col-sm-6">
						<input id="valorcargaTpl" value="" type="input" name="carga_saldo"  class="form-control" maxlength="14"> 
						<label id="valor_diferencia"> </label> 
						</div>
					</div>
			</div>
			<!-- div class="row">		
				<div class="medio-decidir" >	
					<label for="tarjeta" class="col-sm-3 control-label v-alineacion" style="margin-top:20px;">Medios de Pago</label>
					<div class="col-sm-8 v-alineacion">
						<div class="col-sm-6">
							 <select multiple class="form-control" name="medio" id="medio" class="form-control" required style="__swidth:250px;" size="6">
								@foreach ($medios as $medio)
										<option value="{{ $medio->id_medio }}"   
												@if ($medio->logo)
													style="background-image: url('{{ $medio->logo }}');background-size: 28px;background-position: bottom right;background-repeat: no-repeat;border-bottom: 1px solid #eee;"
												@endif
												>{{ $medio->nombre }}</option>			   
								@endforeach
							</select>
						</div>
					</div>		
				</div>	
			</div -->
			<div class="row">
				<div class="medio-saldo " style="margin-top:15px,">	
					<label for="tarjeta" class="col-sm-3 control-label " style="margin-top:20px;">Tu saldo actual es: </label>
					<div class="col-sm-8 ">
						<div class="col-sm-4">
							SALDO: $<span style="font-weight:bold;">{{ $saldo }}.-</span>
						</div>
					</div>	
					<div class="col-sm-4">
						@if ($monto != null)
							<div class="col-lg-12 v-alineacion">
									Monto del pedido: $<span style="font-weight:bold;">{{ $monto }}.-</span>
							</div>	
						@endif
					</DIV>
				</div>	
			<!-- /.col-lg-12 -->
		
				<div class="col-lg-12" style="margin-top: 20px;">		
					@if ($monto)
						<!--button type="button"  class="btn btn-success" style="font-size:0.8em;" onclick="inicialPost();"  alt="inicialPost" title="inicialPost" title="Carga el valor ingresado en tu saldo pero no realiza el pago del/los pedido/s pendiente/s">
							<svg class="icono_svg" style="font-size:1.3em;vertical-align:middle;color:#aaa"><use xlink:href="#icono-chanchito-moneda"></use></svg> Sólo cargar saldo
						</button--> 	
					@endif	
				</div>
				

				<div class="row" style="margin:0 auto; float:none; text-align:center;margin-bottom:60px;margin-top:60px;">

					  <div id="divbtnscargar">

						<button type="button" class="btn btn-arrow-left2" style="background-color:#D9D9D9;color:#393939;" onclick="checkout()">
							Atrás
						</button>
						
						<button type="button" class="btn btn-arrow-right2 btn-arrow-naranja2" style="background-color:#6AA842;padding-left:20px"  onclick= "validaMonto();" >
							Pagar
						</button>	
						<!--button type="button" class="btn btn-arrow-right" style="background-color:#254888 ;color:#fff;cursor:default" onclick="return false;">							
							Pagar
						</button-->			
					  </div>
					  
				</div >
			</div>	
		</form>
			
			
			
	
			
	</div>
	

	<?php echo $modal; ?>
@endsection


    
