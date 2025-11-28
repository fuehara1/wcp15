@extends('layouts.app_correo')
@section('content')
<script>
var sinEnviosMsg = "Sin r&oacute;tulos";
jQuery(document).ready(function(){
	$.ajaxSetup({
		headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}
	});
	$("#tipo").val("");
});
function getFilas(valor){
	
	if (valor == "" || valor == "R")
	$(".trRotulos").show();
		else
	$(".trRotulos").hide();
	
	if (valor == "" || valor == "C")
	$(".trFacturas").show();
		else
	$(".trFacturas").hide();

}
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
			<h1 class="page-header">Listado de r&oacute;tulos y comprobantes</h1>
		</div>
    </div>
	<form id="formRotulo" target="_blank" method="post" action="{{ url('/') }}/getrotulo" >
	{{ csrf_field() }}												
	<input type="hidden" name="id" id="idRotulo" value="" />
	</form>
    <div class="row">
         <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        R&oacute;tulos y comprobantes
                    </div>
                    <div class="panel-body">
						<div class="row row-div dvsep" id="row_1"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
							<div class="form-group">
								<label class="col-sm-2 control-label">Seleccione un tipo</label>   
								<div class="col-sm-4">
									 <select class="form-control" name="tipo" id="tipo" onchange="getFilas(this.value);" >
										<option value="" selected="selected">Cualquier documento ...</option>
										<option value="R" >R&oacute;tulos</option>
										<option value="C" >Comprobante</option>
									</select>
								</div>
							</div>
						<br/>
                        <div class="table-responsive divEnvios">
							<?php echo $tabla_rotulos_facturas; ?>
						</div>
                    </div>
                </div>
        </div>
    </div>
</div>
<?php echo $modals; ?>
@endsection
