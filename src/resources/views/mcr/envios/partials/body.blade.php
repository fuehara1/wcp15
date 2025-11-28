<tbody>
	<tr>
		<th class="table-text chkEnvios text-center" scope="row">
			<div class="*checkbox *checkbox-primary">
				<input type="checkbox" class="chkSelecTodosId *chkboxes {{$envio->origen_provincia_cotiza}}" name="chk_envios" id="{{$envio->id}}" onclick="handleCheckState(this);" padre="id_origen_prov_cotiza_radio" />
				<label for="{{$envio->id}}">&nbsp;</label>
			</div>
		</th>
		<td class="id-envio">
			<div class="row">
				<div class="btn-group dropend">
					<button class="btn btn-outline rounded" type="button" data-bs-toggle="dropdown" aria-expanded="false">
						<i class="bi bi-three-dots-vertical"></i>
					</button>
					@if (isset($envio->FullFilment) && ($envio->FullFilment === 0 || $envio->FullFilment === 1))
					<ul class="dropdown-menu">
						<li><button class="dropdown-item botondetalles" type="button" onclick="detalles({{ $envio->id }})">Ver detalle</button></li>
						{{-- <li><button class="dropdown-item botonseguimiento" type="button" >Seguimiento</button></li> --}}
						<li><button class="dropdown-item botonmodificar" type="button" onclick="handleModEnvioFulFillment({{ $envio->id}})">Modificar</button></li>
						<li><button class="dropdown-item" type="button" onclick="handleDeleteEnvio({{ $envio->id }})">Cancelar</button></li>
					</ul>
					@else
					<ul class="dropdown-menu">
						<li><button class="dropdown-item botondetalles" type="button" onclick="detalles({{ $envio->id }})">Ver detalle</button></li>
						<li><button class="dropdown-item botonmodificar" type="button" onclick="handleModEnvio({{ $envio->id}})">Modificar</button></li>
						<li><button class="dropdown-item" type="button" onclick="handleDuplicarEnvio({{ $envio->id}})">Duplicar</button></li>
						<li><button class="dropdown-item" type="button" onclick="handleDeleteEnvio({{ $envio->id }})">Eliminar</button></li>
					</ul>
					@endif
				</div>
			</div>
		</td>
		<td class="table-text text-center">
			<div>
				{{-- @php
					var_dump($envio->producto);
				@endphp --}}
				@if (isset($envio->FullFilment) && ($envio->FullFilment === 0 || $envio->FullFilment === 1))
					{!! file_get_contents(public_path('icons/cart.svg')) !!}
				@else
					<i class="bi bi-box"></i>
				@endif
			</div>
		</td>
		<td class="table-text text-center">
			<div>
				@if($envio->cli_grupo)
					{{ $envio->cli_grupo }}
				@else
					MiCorreo
				@endif
			</div>
		</td>
		<td class="table-text text-center">
			<div>
				@if($envio->orderNumber)
					{{ $envio->orderNumber }}
				@else
					-
				@endif
			</div>
		</td>
		<td class="table-text text-center">
			<div>
				@php
					$origen_sucursal = \App\Http\Controllers\ParametroController::getParametro('origen_sucursal_fulfillment');
					$parametro_origen = json_decode($origen_sucursal, true);
					$sucursalDesc = $envio->FullFilment === 1 ? $parametro_origen['SUC_NOMBRE'] : '';
				@endphp
				@if( $envio->logistica == 'drop_off')
					Suc. - {{ empty($envio->origen_sucursal_desc) ? ucwords(strtolower($sucursalDesc)) : ucwords(strtolower($envio->origen_sucursal_desc)) }}
				@else
					{{ ucwords(strtolower($envio->logistica)) }} - {{ ucwords(strtolower($envio->origen_calle)) }} {{ $envio->origen_altura }}
				@endif
			</div>
		</td>
		<td class="table-text text-center"><div>{{ucwords(strtolower($envio->destino_nombre)) }}</div></td>
		<td class="table-text text-center">
			<div>
				@if( $envio->tipo_entrega == 'sucursal')
					Suc. - {{ $envio->suc_destino_nombre != null ? ucwords(strtolower($envio->suc_destino_nombre)) : '' }}
				@else
					{{ ucwords(strtolower($envio->destino_provincia_nombre)) }} {{ ucwords(strtolower($envio->destino_localidad)) }}
				@endif
			</div>
		</td>
		<td class="table-text text-center">
			<div>
				{{str_replace(",",".",($envio->peso / 1000))}}kg -
				{{$envio->largo}}x{{$envio->ancho}}x{{$envio->altura}}cm
			</div>
		</td>
		<td class="table-text text-center"><div>{{ ucwords(strtolower($envio->user_name)) }}</div></td>
		<td class="table-text text-center"><div>{{ ucwords(strtolower($envio->comentario)) }}</div></td>
	</tr>
</tbody>
