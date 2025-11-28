<style>

.btn{
	margin-bottom:2px;
}
</style>

<table class="table table-striped envio-table">
	<thead class="cabeceratabla"> 
			<th id="thSelTodos" class="clsthSelTodos" >				
				<div class="checkbox checkbox-primary">
					<input id="chkSeleccionarTodos" type="checkbox"  name="chk_envios_todos" onclick="selTodos(this);">
					<label for="chkSeleccionarTodos" style="white-space:nowrap;font-weight:bold;">
						Sel. Todos
					</label>
				</div>
			</th>
			<th>Operaciones</th>
			<!--th class="tdBotModDup" >Modificar o<br>Duplicar</th-->
			<th>Origen</th>
			<th>Destino</th>
			<th class="">Peso</th>
			<th>Largo</th>
			<th>Ancho</th>
			<th>Altura</th>
			<th>Entrega</th>
			@if ($formulario == "MIS_ENVIOS" )
			<th>Estado</th>
			@endif
			@if ( $formulario == "VALIDA_PREIMPOSICION")
			<th>Estado</th>
			<th>Comentario</th>
			@endif
	</thead>
	<tbody>
				 @foreach ($envios as $envio)
					<tr>
						<td class="table-text chkEnvios"> 
												<div class="checkbox checkbox-primary">   
													<input type="checkbox" class="chkSelecTodosId chkboxes" name="chk_envios"  id="{{$envio->id}}" />
													<label for="{{$envio->id}}">&nbsp;</label>
												</div>
						</td>
						<td class="id-envio">

							@if ($formulario == "CARGAR_ENVIO" || $formulario == "ENVIOS_MASIVOS")
									<button type="button"  class="btn btn-info  btn-xs botondetalles" alt="Ver" title="Ampliar detalles de este envío" onclick="detalles({{ $envio->id}})" >
										<i class="fa fa-btn fa fa-search-plus"></i>
									</button>
							<button type="button" onclick="borrarSel({{ $envio->id }})" class="btn btn-danger btn-xs" alt="Borrar" title="Borrar Envío" >
								<i class="fa fa-btn fa-trash  "></i>  
							</button>
							<!-- button type="button" onclick="archiva({{ $envio->id  }})" class="btn btn-success btn-xs" alt="Guardar" title="Guardar" >
								<i class="fa fa-btn fa fa-cloud-upload  "></i>
							</button -->
						
							@endif
							@if ($formulario == "MIS_ENVIOS")
								<button type="button" onclick="borrarSel({{ $envio->id }})" class="btn btn-danger btn-xs" alt="Borrar" title="Borrar envío" >
									<i class="fa fa-btn fa-trash"></i>
								</button>
						


							@if ($envio->id_estado == 1)
								<!-- segun id mostrar boton de archivar o activar-->		
								<!-- button type="button" onclick="archiva({{ $envio->id  }})" class="btn btn-success btn-xs" alt="Guardar" title="Guardar" >
									<i class="fa fa-btn fa fa-cloud-upload"></i>
								</button -->
							@endif
								
							@if ($envio->id_estado == 2)
								<button type="button" onclick="activa({{ $envio->id  }})" class="btn btn-success btn-xs" alt="Activar" title="Activar" >
									<i class="fa fa-btn fa fa-toggle-on"></i>
								</button>
							@endif
							
							@if ($envio->id_estado == 6)
								<!-- button type="button" onclick="archiva({{ $envio->id  }})" class="btn btn-success btn-xs" alt="Guardar" title="Guardar" >
									<i class="fa fa-btn fa fa-cloud-upload"></i>
								</button -->
							@endif
							<button type="button" onclick="borrarSel({{ $envio->id }})" class="btn btn-danger btn-xs" alt="Borrar" title="Borrar" >
								<i class="fa fa-btn fa-trash"></i>
							</button>


						@endif
						@if ($formulario == "MIS_ENVIOS_GUARDADOS")
						<button type="button" onclick="borrarSel({{ $envio->id }})" class="btn btn-danger btn-xs" alt="Borrar" title="Borrar" >
							<i class="fa fa-btn fa-trash"></i>
						</button>  
						<button type="button" onclick="activa({{ $envio->id  }})" class="btn btn-success btn-xs" alt="Activar" title="Activar" >
							<i class="fa fa-btn fa fa fa-toggle-on"></i>
						</button>
						@endif
						@if ($formulario == "CANCELACIONES")
						<button type="button" @if ($envio->ESTADO_CODIGO == "cancel") disabled="" @endif onclick="cancelar({{ $envio->id }})" class="btn btn-danger btn-xs" alt="Cancelar" title="Cancelar" >
							<i class="fa fa-btn fa fa-close"></i>
						</button>  
						@endif
						@if ($formulario == "VALIDA_PREIMPOSICION")

							<div class="row">
								<div style="float:left;margin-right:4px;margin-left:10px;">
									<button type="button"  class="btn btn-info  btn-xs botondetalles" alt="Ver" title="Ampliar detalles de este envío" onclick="detalles({{ $envio->id }})" >
										<i class="fa fa-btn fa fa-search-plus"></i>
									</button>
								</div>
								<div class="divmodificar" style="float:left;margin-right:4px;" title="permite modificar o duplicar éste envío">
									<button type="button" class="btn btn-success btn-xs botonmodificar" title="permite modificar o duplicar éste envío" href="javascript:void(0);" id_envio="{{ $envio->id}}" ><i class="fa fa-edit"></i></button>
								</div>
						
								<button style="float:left;" type="button" onclick="borrarSel({{ $envio->id }})" class="btn btn-danger btn-xs" alt="Borrar" title="Borrar" >
									<i class="fa fa-btn fa-trash"></i>
								</button>
								<!-- button type="button" onclick="archiva({{ $envio->id  }})" class="btn btn-success btn-xs" alt="Guardar" title="Guardar" >
									<i class="fa fa-btn fa fa-cloud-upload"></i>
								</button -->
							</div>
						@endif
						</td>
						<!--td class="table-text id-envio tdBotModDup" >
							<div>
						{{-- @if ( $envio->estadoWeb != "OK" ) --}}
							<a class="btn btn-danger ayudita" href="javascript:void(0);" id_envio="{{ $envio->id}}" title="permite modificar o duplicar éste envío"><i class="fa fa-edit"></i> </a>
						{{-- @else --}}
							<!-- a class="btn btn-default ayudita" href="javascript:void(0);" id_envio="{{ $envio->id}}" title="Estado validado sólo se permite duplicar a partir de los datos de este envío" duplicar="si"><i class="fa fa-copy"></i> </a>						
						{{-- @endif --}}
							</div>
						</td-->
						<td class="table-text"><div>{{ $envio->origen_provincia_nombre }} </div></td>
						<td class="table-text"><div>{{ $envio->destino_provincia_nombre }} - {{ $envio->destino_nombre  }}</div></td>
						<td class="table-text"><div>{{ number_format(str_replace(",",".",($envio->peso / 1000)),3,',','') }}</div></td>
						<?php //dump($envio->largo); ?>
						<td class="table-text"><div>{{ $envio->largo }}</div></td>
						<td class="table-text"><div>{{ $envio->ancho }}</div></td>
						<td class="table-text"><div>{{ $envio->altura }}</div></td>
						<td class="table-text"><div>{{ $envio->tipo_entrega }}</div></td>
						@if ($formulario == "VALIDA_PREIMPOSICION")
						
						<td class="table-text"><div>{{ $envio->estadoWeb }}</div></td>
						<td class="table-text"><div>{{ $envio->comentario }}</div></td>
					
						@endif
						
					
						@if ($formulario == "MIS_ENVIOS")
						<td class="table-text"><div>{{ $envio->estado_descripcion }}</div></td>
						@endif
						
					</tr>
				@endforeach
	</tbody>
</table>

@include('envio.tablaDetalleEnvio')

