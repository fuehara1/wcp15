@extends('layouts.app_correo')
@section('content')
<style>
.hide{
	display:none;
}
</style>
<script></script>
<script src="{{ asset('js/envios.js') }}"></script>
<div class="envio">
    <div class="row">
                <div >
                    <h1 class="page-header">Consulta de Env&iacute;os3</h1>
                </div>
    </div>   
	<div class="panel panel-default">                        
		<div class="panel-body">
		Filtros de la consulta
		</div>
	</div>
    <!-- Bootstrap Boilerplate... -->
    <div class="row">
         <div class="col-lg-12">
            <!-- Current Envios -->
                <div class="panel panel-default">
                    <div class="panel-heading">
                        Envios Actuales
                    </div>

                    <div class="panel-body">
						<div class="table-responsive">
						<?php echo $tabla ?>
						</div>   

						<div class="text-right botonesSeleccion" >
									  <button class="btn btn-danger" onclick="borrarSel();" ><i class="fa fa-btn fa-trash"></i>&nbsp;Borrar seleccionados</button>&nbsp;
									  <button class="btn btn-success" onclick="archivarSel();" ><i class="fa fa-btn fa fa-cloud-upload"></i>&nbsp;Guardar seleccionados</button>
						</div>
						<input type="hidden" id="cant_envios" value="<?php echo $cant_envios; ?>" />
						 
                    </div>
                </div>			
        </div>
    </div>
 </div>	
<?php echo $modals; ?>
@endsection


    
