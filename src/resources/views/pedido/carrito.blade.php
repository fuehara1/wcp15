@extends('layouts.app_correo')

@section('content')

<script>
	var templateurl = "envio";
	var eltoken = "<?php echo csrf_token() ?>";
	var laurl= "{{ url('/') }}";
	var sinEnviosMsg = "Sin env&iacute;os";

	jQuery(document).ready(function(){
		
			$.ajaxSetup({
				headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}
			});
			if ($("#cant_envios").val() == "0") {
				$(".divEnvios").html(sinEnviosMsg);
			}	else 	{
				var elem = document.getElementsByName("chk_envios");
				for (var i=0;i<elem.length;i++){
					elem[i].checked = false;
				}
			}
	});
</script>
<script src="{{ asset('js/envios.js') }}"></script>
    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Lista de paquetes a enviar </h1>
                </div>
                <!-- /.col-lg-12 -->
    </div>
	
    <!-- Bootstrap Boilerplate... -->
    <div class="row">
        <div class="col-lg-12">
            
					@if ($error != '')				
						<div class="error"><h3>{{ $error }}</h3></div>						
					@endif
					
					<!-- Current Envios -->
					@if ($cant_envios > 0)
						<div class="panel panel-default">
							<div class="panel-heading">
								Vas a enviar : <?php echo $cant_envios; ?>
							</div>

							<div class="panel-body">
							   
								<div class="table-responsive">
									<?php echo $tabla ?>
								</div>   

								<div class="text-right botonesSeleccion" >
											  <button class="btn btn-danger" onclick="borrarSel();" ><!--i class="fa fa-btn fa-trash"></i-->&nbsp;Borrar seleccionados</button>&nbsp;
											  <button class="btn btn-success" onclick="archivarSel();" ><!--i class="fa fa-btn fa fa-archive"></i-->&nbsp;Guardar seleccionados</button>
								</div>
								
								<input type="hidden" id="cant_envios" value="<?php echo $cant_envios; ?>" />
								   
							</div>
						</div>
						
						<form action="{{ url('checkout/') }}" method="GET">					
							{{ csrf_field() }}
							{{ method_field('checkout') }}
							<button type="submit" class="btn b80tn-success">
								<i class="fa fa-btn fa-cart"></i>Checkout
							</button>
							
							<button type="submit" class="btn btn-success">
								<i class="fa fa-btn fa-cart"></i>Cancelar
							</button>
						</form>
					@else
						<h2>No tienes pedidos para enviar</h2>		
					@endif
        </div>
       
    </div>
	<?php echo $modals; ?>
@endsection


    
