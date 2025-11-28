@extends('layouts.app_correo')
@section('content')
<script>
    jQuery(document).ready(function(){
		$(".alert-success").hide();
		$(".alert-danger").hide();
		if ("<?php echo $ERROR; ?>" == "1"){
			$(".alert-danger").show();
		}
		if ("<?php echo $ERROR; ?>" == "0"){
			$(".alert-success").show();
			$(".alert-success").html($(".alert-success").html()+"<br/>Redireccionando...");
			setTimeout("window.location.href='envio-masivo';",1000);
		}
		
	});  
</script>
	<div class="row">
		<div><h1 class="page-header">Importar archivo</h1></div>
		<div class="panel panel-default">
			<div class="panel-heading">
				Formulario de importaci&oacute;n:
			</div>              
			<div class="panel-body">
					<div class="alert alert-success" role="alert">
						<?php echo $MSG; ?>
					</div>
					<div class="alert alert-danger" role="alert">
						<?php echo $MSG; ?>
					</div>
				<form style="border: 4px solid #a1a1a1;margin-top: 15px;padding: 20px;" action="{{ URL::to('importExcel') }}" class="form-horizontal" method="post" enctype="multipart/form-data">
					<input type="file" name="import_file" />
					{{ csrf_field() }}
					<br/>
					<button class="btn btn-success">Cargar Excel</button>
				</form>
				<br/>
				<div class='dv-comment' >
				Aclaraci&oacute;n para la carga masiva:<br/>
				<?php echo $aclaracion_sobre_carga; ?>
				</div>
			</div>
		</div>
	</div>	
@endsection
