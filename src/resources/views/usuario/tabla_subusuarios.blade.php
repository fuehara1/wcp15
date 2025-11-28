<table class="table table-hover mcr-table table-responsive">

	<thead> 
			<th class="text-center">Nombre y Apellido</th>
			<th class="text-center">Correo electr&oacute;nico</th>
			<th class="text-center">Habilitado</th>
			<th class="text-center">Fecha de alta</th>
			<th class="text-center">Rol</th>
			<th class="text-center">Cambiar Rol</th>
			<th class="text-center">Acciones</th>
	</thead>
	<tbody>
			 @foreach ($usuarios as $usuario)
				<tr>
					<td class="table-text text-center" ><div id="dvuser_{{ $usuario->id }}" >{{ $usuario->lastname }} {{ $usuario->name }}</div></td>
					<td class="table-text text-center"><div>{{ $usuario->email }}</div></td>
					<td class="text-center">
						<div>
						@if ($usuario->activo == 'S') SI @endif 
						@if ($usuario->activo == 'N') NO @endif
						</div>
					</td>
					<td class="table-text text-center"><div>{{ $usuario->fecha_creacion}}</div></td>
					<td class="table-text text-center"><div>{{ $usuario->role_name }} </div></td>
					<td class="table-text text-center">
						<div>
							<input type="hidden" id="roluser_{{ $usuario->id }}" value="{{ $usuario->role_id }}" />
							<select class="form-control cmbRoles" id="sub_{{ $usuario->id }}" onchange="cambiarRol('{{ $usuario->id }}','{{ $usuario->role_id }}','sub_{{ $usuario->id }}');" style="font-size: 0.8em; padding: 0;">
								<?php echo $opciones; ?>
							</select>	
						</div>
					</td>
					<td class="table-text text-center">
						<div>
						<!-- SI ESTA ACTIVO SE PUEDE DESACTIVAR Y VICEVERSA -->
							@if ($usuario->activo == 'S')
								<button type="button" onclick="desactiva({{ $usuario->id  }})" class="btn btn-gris btn-desactivado" alt="Desactivar usuario" title="Desactivar usuario" >
									<i class="fa fa-btn fa-toggle-on"></i>
								</button>
							@endif
							@if ($usuario->activo == 'N')
								<button type="button" onclick="activa({{ $usuario->id  }})" class="btn btn-gris btn-activado" alt="Activar usuario" title="Activar usuario" >
									<i class="fa fa-btn fa fa-toggle-off"></i>
								</button>
							@endif
							<button type="button" onclick="resend({{ $usuario->id  }})" class="btn btn-gris btn-hover-azul" alt="Restablecer contraseña – enlace vía mail" title="Restablecer contraseña – enlace vía mail" >
								<i class="fa fa-btn fa fa-send"></i>
							</button>
						</div>
					</td>
				</tr>
			@endforeach
	</tbody>
</table>