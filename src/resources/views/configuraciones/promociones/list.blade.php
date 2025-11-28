<div class="row">
	<div class="col-lg-12">
		<a name="detalles"></a>
		<div class="panel panel-default">
			<div class="panel-body " id="divListado">
				<div class="dvEnvios" style="max-height: 375px; overflow: auto;">
					@if($cant_promociones > 0)
						<table class="table table-hover mcr-table table-responsive">
							<thead class="cabeceratabla text-center align-middle">
								<th>Título</th>
								<th>Nombre Archivo</th>
								<th>Fecha desde</th>
								<th>Fecha hasta</th>
								<th>Habilitado</th>
								<th>Acciones</th>
							</thead>
							@foreach ($promociones as $promocion)
								<tbody>
									<tr>
										<td class="table-text text-center">{{ $promocion->titulo }}</td>
										<td class="table-text text-center">{{ $promocion->archivo }}</td>
										<td class="table-text text-center">{{ $promocion->desde }}</td>
										<td class="table-text text-center">{{ $promocion->hasta }}</td>
										<td class="table-text text-center">{{ $promocion->habilitado }}</td>
										<td class="table-text text-center">
											<form action="{{ route('promociones.destroy', $promocion->id) }}" method="POST">
												{{ csrf_field() }}
												{{ method_field('DELETE') }}
												<button type="submit" class="btn btn-correo-link-primary">
                                  					<i class="bi bi-trash"></i>
                              					</button>
                              				</form>
										</td>
									</tr>
								</tbody>

							@endforeach	
						</table>
					 @else
					 	Sin Promociones cargadas.	
					@endif
				</div>
				<input type="hidden" id="cant_envios" value="{{ $cant_promociones }}" />
			</div>
		</div>
	</div>
</div>
