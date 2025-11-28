@extends('layouts.app_correo')
@section('content')
<style>
#chkSeleccionarTodos{display:none;}
.chkSelecTodosId{display:none;}
#thSelTodos{display:none;}
</style>
<script>
var sinEnviosMsg = "Sin env&iacute;os";
jQuery(document).ready(function(){
	$.ajaxSetup({
	headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}
	});
	if ($("#cant_envios").val() == "0") {
		$(".divEnvios").html(sinEnviosMsg);
	}
});
var templateurl = "cancelar-envios";
var eltoken = "<?php echo csrf_token() ?>";
var laurl= "{{ url('/') }}";
</script>
<script src="{{ asset('js/envios.js') }}"></script>
<div class="envio-masivo">
    <div class="row">
                <div>
                    <h1 class="page-header">Cancelaciones</h1>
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
