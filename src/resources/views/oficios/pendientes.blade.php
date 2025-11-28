@extends('layouts.app_correo')
@section('content')
<script>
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
var templateurl = "pendientes";
var eltoken = "<?php echo csrf_token() ?>";
var laurl= "{{ url('/') }}";
</script>

<script src="{{ asset('js/envios.js') }}"></script>

<div class="envio-masivo">
    <div class="row">
                <div>
                    <h1 class="page-header">Mis env&iacute;os guardados</h1>
                </div>
    </div>
    <!-- Bootstrap Boilerplate... -->
    <div class="row">
         <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        Mis env&iacute;os guardados
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive divEnvios">
						<?php echo $tabla_envios; ?>
						</div>						
						<div class="text-right botonesSeleccion" >
							<button class="btn btn-danger" onclick="borrarSel();" ><i class="fa fa-btn fa-trash"></i>&nbsp;Borrar seleccionados</button>&nbsp;
							<button class="btn btn-success" onclick="activarSel();" ><i class="fa fa-btn fa fa-cloud-upload"></i>&nbsp;Activar seleccionados</button>
						</div>
						<input type="hidden" id="cant_envios" value="<?php echo $cant_envios; ?>" />
                    </div>
                </div>
       		<form action="{{ url('cart/') }}" method="GET">
				{{ csrf_field() }}
				{{ method_field('CART') }}
				<button type="submit" class="btn btn-success">
					<i class="fa fa-btn fa-cart"></i>Ir al pedido
				</button>
			</form>			
        </div>
    </div>
 </div>
 <?php echo $modals; ?>
@endsection
