<thead class="origen"> 
	<tr> 
		<td colspan="14" >
			<div>
				@if ($envio->tipo_producto == "UP")
					<input type="checkbox" class="chkradios" name="radio_origen"  id="paqar{{$envio->origen_provincia_cotiza}}_radio" />
					{{--<label for="paqar{{$envio->origen_provincia_cotiza}}_radio"></label>
						@if ($envio->origen_provincia_nombre_cotiza != "")
							Origen : {{ $envio->origen_provincia_nombre_cotiza }} 
						@else
							Origen: {{$envio->origen_provincia_nombre}}
						@endif--}}
						
				@else
					<input type="checkbox" class="chkradios" name="radio_origen"  id="{{$envio->origen_provincia_cotiza}}_radio" />
					{{--<label for="{{$envio->origen_provincia_cotiza}}_radio"></label>
						@if ($envio->origen_provincia_nombre_cotiza != "")
							Origen : {{ $envio->origen_provincia_nombre_cotiza }} 
						@else
							Origen: {{$envio->origen_provincia_nombre}}
						@endif--}}
				@endif
		 	</div>
		 </td >
	</tr>
</thead>