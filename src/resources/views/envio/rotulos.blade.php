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
	}
});
var templateurl = "rotulos";
var eltoken = "<?php echo csrf_token() ?>";
var laurl= "{{ url('/') }}";
function getRotuloId(elid){
	$("#idRotulo").val(elid);
	document.getElementById("formRotulo").submit();
}
</script>
<script src="{{ asset('js/envios.js') }}"></script>
<div class="mis-envios">
    <div class="row">
		<div>
			<h1 class="page-header">R&oacute;tulos</h1>
		</div>
    </div>
	<form id="formRotulo" target="_blank" method="post" action="{{ url('/') }}/getrotulo" >
	{{ csrf_field() }}												
	<input type="hidden" name="id" id="idRotulo" value="" />
	</form>
    <!-- Bootstrap Boilerplate... -->
    <div class="row">
         <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        R&oacute;tulos de los env&iacute;os
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive divEnvios">
						<?php echo $tabla_envios; ?>
						</div>
						<input type="hidden" id="cant_envios" value="<?php echo $cant_envios; ?>" />
                    </div>
                </div>		
        </div>
    </div>
</div>
<?php echo $modals; ?>
@endsection
