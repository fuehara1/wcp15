<tbody>
	<tr>
		<td class="table-text chkEnvios"> 
			<div class="*checkbox *checkbox-primary">   
				@if ($envio->tipo_producto == "UP")
					<input type="checkbox" class="chkSelecTodosId *chkboxes paqar{{$envio->origen_provincia_cotiza}}" name="chk_envios" id="{{$envio->id}}" onclick="cambioEstadoChk(this);" padre="paqar{{$envio->origen_provincia_cotiza}}_radio" />
				@else
					<input type="checkbox" class="chkSelecTodosId *chkboxes {{$envio->origen_provincia_cotiza}}" name="chk_envios" id="{{$envio->id}}" onclick="cambioEstadoChk(this);" padre="{{$envio->origen_provincia_cotiza}}_radio" />
				@endif
				<label for="{{$envio->id}}">&nbsp;</label>
			</div>
		</td>
		<td class="id-envio">
			<div class="row">
				<div style="float:left;margin-left:1px;">
					<button type="button"  class="btn btn-gris  btn-xs botondetalles btn-hover-azul" alt="Ver" title="Ampliar detalles de este envío" onclick="detalles({{ $envio->id }})" >
						<i class="fa fa-btn fa fa-search-plus"></i>
					</button>
				</div>
				<div class="divmodificar" style="float:left;margin-left:1px;" title="permite modificar o duplicar éste envío">
					<button type="button" class="btn btn-gris btn-xs botonmodificar btn-hover-azul" title="permite modificar o duplicar éste envío" id_envio="{{ $envio->id}}" ><i class="fa fa-edit"></i></button>
				</div>
				<div style="float:left;margin-left:1px;margin-right:8px;">
				<button style="float:left;" type="button" onclick="borrarSel({{ $envio->id }})" class="btn btn-gris btn-xs btn-hover-azul" alt="Borrar" title="Borrar" >
					<i class="fa fa-btn fa-trash"></i>
				</button>
				</div>
			</div>
		</td>
		@if( $envio->cli_grupo)
			<td class="table-text"><div>{{ $envio->cli_grupo }} </div></td>
		@else
			<td class="table-text"><div>MiCorreo</div></td>
		@endif
		@if( $envio->orderNumber)
			<td class="table-text"><div>{{ $envio->orderNumber }} </div></td>
		@else
			<td class="table-text"><div>-</div></td>
		@endif
		<td class="table-text"><div>
			@if ($envio->origen_provincia_nombre_cotiza != "") 
				{{ $envio->origen_provincia_nombre_cotiza }} 
			@else
				{{$envio->origen_provincia_nombre}}
			@endif
		</div></td>
		<td class="table-text"><div>{{ $envio->destino_provincia_nombre }} - {{ $envio->destino_nombre  }}</div></td>
		<td class="table-text"><div>{{ $envio->logistica == 'drop_off' ? 'Sucursal' : ucfirst( $envio->logistica ) }}</div></td>
		<td class="table-text"><div>{{ ucfirst( $envio->tipo_entrega ) }}</div></td>
		<td class="table-text"><div>{{ number_format(str_replace(",",".",($envio->peso / 1000)),3,',','') }}</div></td>
		<td class="table-text"><div>{{ $envio->largo }}</div></td>
		<td class="table-text"><div>{{ $envio->ancho }}</div></td>
		<td class="table-text"><div>{{ $envio->altura }}</div></td>						
		<td class="table-text"><div>{{ $envio->estadoWeb }}</div></td>
		<td class="table-text"><div>{{ $envio->comentario }}</div></td>
	</tr>
</tbody>