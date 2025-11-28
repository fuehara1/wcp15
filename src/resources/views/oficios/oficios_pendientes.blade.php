<div class="row">
	<div class="col-lg-12">
		<a name="detalles"></a>
		<div class="panel panel-default">
			<div class="panel-body " id="divListado">
				<div class="dvEnvios" style="max-height: 375px; overflow: auto;">
					@if($cant_envios > 0)
						<table class="table table-hover mcr-table table-responsive">
							<thead class="cabeceratabla text-center align-middle">
								<th>
									<input type="checkbox" class="chkradios" name="check_padre"  id="check_padre" />
								</th>
								<th>Producto</th>
								<th>Cámara</th>
								<th>Nro. Expediente</th>
								<th>Año</th>
								<th>Cant. de gestiones</th>
								<th>Estado</th>
							</thead>
							@foreach ($envios as $envio)
								<tbody>
									<tr>
										<th class="table-text chkEnvios text-center" scope="row">
											<div class="*checkbox *checkbox-primary">
												<input type="checkbox" class="chkSelecTodosId *chkboxes" name="chk_envios" id="{{$envio->id}}" onclick="handleCheckState(this);" padre="check_padre" />
												
											</div>
										</th>
										<td class="table-text text-center"><div><i class="fa fa-file-o"></i></div></td>
										<td class="table-text text-center pendienteCamara"><div>{{ $envio->camara_oficio }}</div></td>
										<td class="table-text text-center pendienteCamara"><div>{{ $envio->expe_oficio }}</div></td>
										<td class="table-text text-center pendienteCamara"><div>{{ $envio->year_oficio }}</div></td>
										<td class="table-text text-center pendienteCamara"><div>{{ $envio->cantidad }}</div></td>
										<td class="table-text text-center pendienteCamara"><div>{{ ucfirst(strtolower($envio->comentario)) }}</div></td>
									</tr>
								</tbody>

							@endforeach	
						</table>
					 @else
					 	Sin Oficios cargados.	
					@endif
				</div>
				<div class="text-right" >
					<button id="btnDeleteAll" class="btn btn-correo-link-primary d-none" onclick="deleteOficios();">
						<i class="bi bi-trash"></i>
					</button>&nbsp;
				</div>
				<input type="hidden" id="cant_envios" value="{{ $cant_envios }}" />
			</div>
		</div>
		<div class="col-12 my-3 mb-5 d-flex justify-content-end">
			@if($cant_envios > 0)
				<form action="{{ url('checkout/') }}" method="GET" id="frmpedido">
					{{ csrf_field() }}
					{{ method_field('checkout') }}
					@permission('pedidos')
					<button type="button" onclick="enviarpedido()" class="btn btn-correo-primary"
							id="btnpedido">
						Cotizar
					</button>
					@endpermission
				</form>
			@endif
		</div>
	</div>
</div>

<style>
	input[type="checkbox"] {
		cursor: pointer;
	}
	i.fa.fa-file-o {
		cursor: initial;
	}
</style>