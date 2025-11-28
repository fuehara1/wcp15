<table class="table table-striped envio-table">
	<thead> <th>Peso</th>
			<th>Largo</th>
			<th>Ancho</th>
			<th>Altura</th>
			<th>Origen</th>
			<th>Destino</th>
			@if ($formulario == "MIS_ENVIOS" || $formulario == "VALIDA_PREIMPOSICION")
			<th>Estado</th>
			@endif
			<th>Operaciones</th>
			<th id="thSelTodos" ><input id="chkSeleccionarTodos" type="checkbox" name="chk_envios_todos" onclick="selTodos(this);" />&nbsp;Sel. Todos</th>
	</thead>
	<tbody>
				 @foreach ($envios as $envio)
					<tr>
						<td class="table-text"><div>{{ $envio->peso }}</div></td>
						<td class="table-text"><div>{{ $envio->largo }}</div></td>
						<td class="table-text"><div>{{ $envio->ancho }}</div></td>
						<td class="table-text"><div>{{ $envio->altura }}</div></td>
						<td class="table-text"><div>{{ $envio->origen_provincia_nombre }} </div></td>
						<td class="table-text"><div>{{ $envio->destino_provincia_nombre }} - {{ $envio->destino_nombre  }}</div></td>
						
						@if ($formulario == "VALIDA_PREIMPOSICION")
						<td class="table-text"><div>{{ $envio->estadoWeb }}</div></td>
						@endif
					
						@if ($formulario == "MIS_ENVIOS")
						<td class="table-text"><div>{{ $envio->estado_descripcion }}</div></td>
						@endif
						<td>
						@if ($formulario == "CARGAR_ENVIO" || $formulario == "ENVIOS_MASIVOS")
						<button type="button" onclick="borrarSel({{ $envio->id }})" class="btn btn-danger" alt="Borrar" title="Borrar" >
							<i class="fa fa-btn fa-trash"></i>
						</button>
						<button type="button" onclick="archiva({{ $envio->id  }})" class="btn btn-success" alt="Archivar" title="Guardar" >
							<i class="fa fa-btn fa fa-cloud-upload"></i>
						</button>
						@endif
						@if ($formulario == "MIS_ENVIOS")
						<button type="button" onclick="borrarSel({{ $envio->id }})" class="btn btn-danger" alt="Borrar" title="Borrar" >
							<i class="fa fa-btn fa-trash"></i>
						</button>
						
							@if ($envio->id_estado == 1)
								<!-- segun id mostrar boton de archivar o activar-->		
								<button type="button" onclick="archiva({{ $envio->id  }})" class="btn btn-success" alt="Guardar" title="Guardar" >
									<i class="fa fa-btn fa fa-cloud-upload"></i>
								</button>
							@endif
								
							@if ($envio->id_estado == 2)
								<button type="button" onclick="activa({{ $envio->id  }})" class="btn btn-success" alt="Activar" title="Activar" >
									<i class="fa fa-btn fa fa-toggle-on"></i>
								</button>
							@endif
							
							@if ($envio->id_estado == 6)
								<button type="button" onclick="archiva({{ $envio->id  }})" class="btn btn-success" alt="Guardar" title="Guardar" >
									<i class="fa fa-btn fa fa-cloud-upload"></i>
								</button>
							@endif
						
						@endif
						@if ($formulario == "MIS_ENVIOS_GUARDADOS")
						<button type="button" onclick="borrarSel({{ $envio->id }})" class="btn btn-danger" alt="Borrar" title="Borrar" >
							<i class="fa fa-btn fa-trash"></i>
						</button>  
						<button type="button" onclick="activa({{ $envio->id  }})" class="btn btn-success" alt="Activar" title="Activar" >
							<i class="fa fa-btn fa fa fa-toggle-on"></i>
						</button>
						@endif
						@if ($formulario == "CANCELACIONES")
						<button type="button" onclick="cancelar({{ $envio->id }})" class="btn btn-danger" alt="Cancelar" title="Cancelar" >
							<i class="fa fa-btn fa fa-close"></i>
						</button>  
						@endif
						</td>
						<td><input type="checkbox" class="chkSelecTodosId" name="chk_envios" class="chkboxes" id="{{$envio->id}}" /></td>
					</tr>
				@endforeach
	</tbody>
</table>
