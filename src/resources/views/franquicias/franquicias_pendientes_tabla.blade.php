
<!-- Fin nuevo -->
<div class="row">
	<div class="col-lg-12">
		<a name="detalles"></a>
		<div class="col-12  d-flex justify-content-end">
         
		</div>
		<div class="panel panel-default">
			<div class="panel-body " id="divListado">
				<div class="dvEnvios" style="max-height: 375px; overflow: auto;">
               
						<table class="table table-hover mcr-table table-responsive">
							<thead class="cabeceratabla text-center align-middle">
								<th > 
									<input type="checkbox" class="chkradios" name="check_padre"  id="check_padre" />
								</th>
								<th class="me-5" style="width: 10%;"></th>
								<th style="width: 5%;">Servicio</th>
								<th>Detalle</th>
								<th>Cantidad</th>
							</thead>
							@if (count($franquicias_pendientes) > 0)
							@foreach ($franquicias_pendientes as $franquicia)
								<tbody>
									<tr>
										<th class="table-text chkEnvios text-center" scope="row">
											<div class="*checkbox *checkbox-primary">
												<input type="checkbox" class="chkSelecTodosId *chkboxes franquiciasCheck" name="chk_franquicias" id="{{$franquicia->codigo_de_material_SAP}}" onclick="handleCheckState(this);" padre="check_padre" />
											</div>
										</th>
										<td class="table-text text-center pendienteCamara me-5">
											<div>
											@if($franquicia->Desc_Servicio === "Encomienda")
												<img class=" " src="{{ asset('/mcr/img/encomienda.svg') }}"></img>
											@elseif($franquicia->Desc_Servicio === "Postal")
											<img class=" " src="{{ asset('/mcr/img/postal.svg') }}"></img>
											@elseif($franquicia->Desc_Servicio === "Telegrafico")
											<img class=" " src="{{ asset('/mcr/img/telegrama.svg') }}"></img>
											@endif
											</div>
										</td>	
										<td class="table-text text-center pendienteCamara"><div>
										<?php
    $descServicio = $franquicia->Desc_Servicio;
    if (stripos($descServicio, 'Telegrafico') !== false) {
        $descServicio = str_ireplace('Telegrafico', 'Telegr&aacute;fico', $descServicio);
    }
?>
											{{ $descServicio }}
										</div></td>											 
 										<td class="table-text text-center pendienteCamara"><div>{{ $franquicia->Producto }}</div></td>
										<td class="table-text text-center pendienteCamara"><div>{{ $franquicia->Cantidad }}</div></td>
									</tr>
								</tbody>
							@endforeach	
							@else
								<!-- No se encontraron franquicias cargadas.	 -->
						   @endif
						</table>
				</div>
				<div class="text-right" >
					<button id="btnDeleteAll" class="btn btn-correo-link-primary d-none" onclick="deleteFranquicias()">
						<i class="bi bi-trash"></i>
					</button>&nbsp;
				</div>
				<input type="hidden" id="cant_envios" value="{{ count($franquicias_pendientes) }}" />
			</div>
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
