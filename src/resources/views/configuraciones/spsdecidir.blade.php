@extends('layouts.app_correo_inicio')

@section('content')

	
	<div class="row">
		<div >
			<h1 class="page-header">SPS Decidir</h1>
		</div>
    </div>
	

	<form action="{{ url('/') }}/admin/spsdecidir" method="POST" class="form-horizontal">
            {{ csrf_field() }}	

		<div class="panel panel-default">
			
            <div class="panel-heading">
                Parametros SPS Decidir
            </div>

            <div class="panel-body">
                <table class="table table-striped task-table">

                    <!-- Table Headings -->
                    <thead>
                        <th>Nombre Metodo</th>
						<th>Nro Comercio</th>
                        <th>Entorno(test o prod)</th>
						<th>public_key</th>
						<th>private_key</th>
						<th>url_sanbox</th>
						<th>&nbsp;</th>
                    </thead>

                    <!-- Table Body --> 
                    <tbody>
                            <tr>
                                <!-- Metod Name -->
                                <td class="table-text">
									<input type="text" name="nombre" id="nombre" class="form-control" size="15"  value="{{ isset($nombre) ? $nombre : null }}">
                                </td>							
                                <td class="table-text">
									<input type="text" name="numero_comercio" id="numero_comercio" class="form-control" size="10"  value="{{ isset($numero_comercio) ? $numero_comercio : null }}">
                                </td>
								<td class="table-text">
									<input type="text" name="entorno" id="entorno" class="form-control" size="65" style="width: 30%;" value="{{ isset($entorno) ? $entorno : null }}">
                                </td>
								<td class="table-text">
									<input type="text" name="public_key" id="public_key" class="form-control" size="75" style="width: 80%;" value="{{ isset($public_key) ? $public_key : null }}">
                                </td>
								<td class="table-text">
									<input type="text" name="private_key" id="private_key" class="form-control" size="75" style="width: 80%;" value="{{ isset($private_key) ? $private_key : null }}">
                                </td>	
								<td class="table-text">
									<input type="text" name="url_sanbox" id="url_sanbox" class="form-control" size="100" style="width: 70%;" value="{{ isset($url_sanbox) ? $url_sanbox : null }}">
                                </td>									
                                <td>
                                    <!-- TODO: Delete Button -->
                                </td>
                            </tr>
                    </tbody>
                </table>
            </div>
    
			<div class="panel-heading">
				Selección Medios de Pago SPS Decidir
			</div>

			<div class="panel-body">	
				<div class="form-group">
					<label for="tarjeta" class="col-sm-3 control-label">Seleccionar Medios de Pago Habilitados</label>
					<div class="col-sm-6">
						 <select multiple class="form-control" name="medio[]" id="medio" class="form-control" required style="width:250px;" size="6">
							@foreach ($medios as $medio)
									@if( $medio->activa == 1)  
										<option value="{{ $medio->id_medio }}"  SELECTED="SELECTED" >{{ $medio->nombre }}</option>
									@else 
										<option value="{{ $medio->id_medio }}"  >{{ $medio->nombre }}</option>
									@endif 
								   
							@endforeach
						</select>
					</div>
				</div> 
			</div>	

	    </div>


			<div class="col-sm-offset-3 col-sm-6">
				<button type="submit" class="btn btn-default" >
					<i class="fa fa-floppy-o"> </i> Guardar cambios
				</button>
			</div>
	</form>
	


@endsection