@extends('layouts.app_correo')
@section('content')
<style>
.hide{
	display:none;
}
</style>
<script>
		var eltoken = "<?php echo csrf_token() ?>";
		var laurl= "{{ url('/') }}";
		var sinEnviosMsg = "Sin env&iacute;os";
		function checkReq2(){
			if (checkReq()){
				$("#envio-destino-direccion").val($("#envio-destino-calle").val());
				document.getElementById("formEnvioAgregar").submit();
			}
			
		}
		function checkReq(){
			var mensaje = "";
			if (myTrim($("#envio-origen-sucursal").val()) == "") mensaje += "Sucursal de imposici&oacute;n<br/>";
			if (myTrim($("#envio-destino-nombre").val()) == "") mensaje += "Apellido y Nombre<br/>";
			if (myTrim($("#envio-destino-provincia").val()) == "") mensaje += "Provincia de destino<br/>";

			if (document.getElementById("envio-destino-direccion-check").checked != true){
					if (myTrim($("#envio-destino-sucursal").val()) == "")
						mensaje += "Sucursal de destino<br/>";					
			} else {
				if (myTrim($("#envio-destino-localidad").val()) == "")
					mensaje += "Localidad<br/>";
				if (myTrim($("#envio-destino-calle").val()) == "")
					mensaje += "Calle<br/>";
				if (myTrim($("#envio-destino-altura").val()) == "")
					mensaje += "Altura<br/>";
				if (myTrim($("#envio-destino-cp").val()) == "")
					mensaje += "C&oacute;digo postal<br/>";
			}
			
			if (myTrim($("#envio-destino-telefono").val()) == "") mensaje += "Tel&eacute;fono<br/>";
			if (myTrim($("#tipo_producto").val()) == "") mensaje += "Tipo de producto<br/>";
			if (myTrim($("#envio-peso").val()) == "") mensaje += "Peso<br/>";
			if (myTrim($("#envio-largo").val()) == "") mensaje += "Largo<br/>";
			if (myTrim($("#envio-ancho").val()) == "") mensaje += "Ancho<br/>";
			if (myTrim($("#envio-espesor").val()) == "") mensaje += "Altura<br/>";
			if (myTrim($("#envio-valor").val()) == "") mensaje += "Valor declarado<br/>";
			
			if (validar_numero2($("#envio-peso").val()) == false)
			mensaje += "El peso debe ser num&eacute;rico<br/>";
		
			if (validar_numero2($("#envio-largo").val()) == false)
			mensaje += "El largo debe ser num&eacute;rico<br/>";
		
			if (validar_numero2($("#envio-ancho").val()) == false)
			mensaje += "El ancho debe ser num&eacute;rico<br/>";
		
			if (validar_numero2($("#envio-espesor").val()) == false)
			mensaje += "La altura debe ser num&eacute;rico<br/>";
		
			if (validar_numero2($("#envio-valor").val()) == false)
			mensaje += "El valor declarado debe ser num&eacute;rico<br/>";
				
			if (mensaje == ""){
				return true;
			} else {
					alert2("Por favor complete los campos:<br/>" + mensaje);
					return false;
			}
		}
		function setea(id){
			 var url= "{{ url('/') }}";
			 jQuery.ajax({
					type: "get",
					url: url+'/envio-pendiente/' + id,
					data:'_token = <?php echo csrf_token() ?>',
					success: function( result ) {				   
							 var mensaje = "";
							if (result == undefined || result.msg == undefined)
								mensaje = "Hubo un error, intentelo nuevamente.";
							else
								mensaje = result.msg;
							
							if (result.error == 1){
								alert2(mensaje);
							} else	{
									reload();
							}
						},
						error: function(XMLHttpRequest, textStatus, errorThrown){
							unloading();
							on_error_session(XMLHttpRequest, textStatus, errorThrown);
						},
						dataFilter: function (data, type) { return data; }
			});	
				
			
		}
	function seteoInicial(){
	
	}
	jQuery(document).ready(function(){
		$.ajaxSetup({
			headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}
		});
		seteoInicial();        
    });
</script>
<div class="envio">
    <div class="row">
		<div >
			<h1 class="page-header">Enviar Mi Paquete</h1>
		</div>
    </div>
	<div class="panel panel-default" >        
		<div class="panel-body">
			<!-- Display Validation Errors -->
			@include('common.errors')
			<!-- Nav tabs -->
			<div class="col-xs-12">
				<!-- Nav tabs -->
				<div id="exTab1" >	
						<ul class="nav nav-tabs nav-pills">
						  <li class="active nav-item col-xs-4"><a data-toggle="tab" href="#panel1" role="tab">Alta de Sub Usuario</a></li>
						  <li class="nav-item col-xs-3"><a data-toggle="tab" href="#panel2" role="tab">Sub Usuarios</a></li>
						</ul>	
				</div>
				<!-- Tab panels -->
				<div class="tab-content clearfix">     
					<div class="row">
						<div class="tab-content">
							<!--Panel 1-->
							<div id="panel1" class="tab-pane fade in active" role="tabpanel">					
								<div class="col-xs-10 ">
										<div class="form-group">
											<label for="envio" class="col-sm-3 control-label">Rol</label>
											<div class="col-sm-6">
												<select class="form-control" name="rol" id="rol"  class="form-control" required >
													<option value="" selected="selected">Seleccionar ...</option>
													@foreach ($roles as $rol)
													<option value="{{ $rol['ID'] }}">{{ $rol['DESCRIPCION'] }}</option>
													@endforeach
												</select>
											</div>
										</div>												
								</div>
							</div> 
							<!--/.Panel 1-->										
							<!--Panel 2-->
							<div id="panel2" class="tab-pane fade" role="tabpanel">																			
								<div class="color">
									<div class="col-xs-10">
										<div class="form-group">
												<label for="cp" class="col-sm-3 control-label" id="envio-destino-nombre-label" maxlength="40" >Razón Social / Nombre y Apellido</label>
												<div class="col-sm-6">
													<input type="text" name="destino_nombre" id="envio-destino-nombre" class="form-control" required>
												</div>
										</div>
									</div>
								<!-- FIN DESTINO -->
								</div>
							</div>
							<!--/.Panel 2-->
						</div>  
					</div>							
                </div>	
			</div>
		</div>
	</div>
</div>	
<?php echo $modals; ?>
@endsection


    