<!-- <div class="contenedor-flex">
    <p style="font-family:Gilroy-Regular;" class="cerrar" onclick="">Cerrar X</p>
</div> -->
<!-- id="tablaSecundaria " -->
 
<div class="d-flex justify-content-center">
 {{ $pagina->links('vendor.pagination.custom') }}

 </div>
 <div style="max-height: 375px; overflow: auto;">
<table id="contenedo_tabla " class="table mcr-table tablaSecundaria detalle"  >
	<thead class="consultaEnvios text-center align-middle"  > 			

	<th>
		<input type="checkbox" class="chkradios" name="check_padre"  id="check_padre" />
	</th>
			<th></th>
			<th></th>
			<th>Servicio</th>
			<th>Detalle</th>
            <th>Fecha de pago</th>
            <th>Seguimiento</th>
			<!-- <th>TN</th> -->
			<th>Estado</th>
	</thead>
	<tbody>
			@foreach ($pagina->items() as $pagado)
	{{--           @if ($franquicia->codigoSAP == $pagado->codigo_de_material_SAP)
	--}}				<tr class="consultaEnviosDatos">
                <td class="table-text text-center">
					<div>
					@if($pagado->estado == "Disponible")
						<input value="{{$pagado->tn}}" type="checkbox" class="chkSelecTodosId *chkboxes padre_radio" name="chk_envios" id="{{$pagado->id}}" padre="padre_radio" />
					@else
						<input disabled type="checkbox" class="chkSelecTodosId *chkboxes padre_radio" name="chk_envios" id="" padre="padre_radio" />									 
					@endif
					</div>
				</td>


				<td class="id-envio">
					<div class="row">
						<div class="btn-group dropend">
							<button class="btn btn-outline rounded py-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
								<i class="bi bi-three-dots-vertical"></i>
							</button>
							<ul class="dropdown-menu">
 								<li>
									@if($pagado->estado == "Disponible")
										<!-- <form id="cancelForm" action="{{ url('franquicias/pagados/cancelar') }}" method="post"> -->
 											<!-- <input type="hidden" id="tn" name="tn" value="{{ $pagado->tn }}"> -->
											<button type="button" 
											onclick="cancelarFranquiciaModal('{{ $pagado->tn }}')" 
											class="dropdown-item dropdownMisEnviosPagados">
												Cancelar
											</button>
										<!-- </form> -->
									@else
									<input  type="hidden" id="tn" name="tn" value="{{ $pagado->tn }}">
											<button disabled type="submit" class="dropdown-item dropdownMisEnviosPagados">
												Cancelar
											</button>
									@endif
		
								</li>
							</ul>
						</div>
					</div>
				</td>
				<td class="table-text text-center pendienteCamara">
											<div>
											@if($pagado->Desc_Servicio === "Encomienda")
												<img class=" " src="{{ asset('/mcr/img/encomienda.svg') }}"></img>
											@elseif($pagado->Desc_Servicio === "Postal")
											<img class=" " src="{{ asset('/mcr/img/postal.svg') }}"></img>
											@elseif($pagado->Desc_Servicio === "Telegrafico")
											<img class=" " src="{{ asset('/mcr/img/telegrama.svg') }}"></img>
											@endif
											</div>
										</td>	
<td class="table-text text-center pendienteCamara">
									<div>
										<?php
										$descServicio = $pagado->Desc_Servicio;
										if (stripos($descServicio, 'Telegrafico') !== false) {
											$descServicio = str_ireplace('Telegrafico', 'Telegr&aacute;fico', $descServicio);
										}
										?>
										{{ $descServicio }}
									</div>
								</td>                <td class="table-text text-center"><div>{{ $pagado->Producto }}</div></td>
    			<td class="table-text text-center"><div><?php echo date('d-m-y', strtotime($pagado->updated_at)); ?></div></td>
				<td class="table-text text-center"><div>{{ $pagado->tn }}</div></td>					
				<td class="table-text text-center"><div>{{ $pagado->estado }}</div></td>					
				</tr>
				{{--  @endif--}}
			@endforeach
	</tbody>
</table>
 </div>
<div class="modal rounded p-3" id="myModalGenericoMD" role="dialog" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-md modal-dialog-centered" id="modal-contentMD">
      <div class="modal-content" style="border-radius: 25px;">
        <div class="modal-headers border-0" style="padding-bottom: 0;">
          {{-- <h5 class="fw-bold" id="mensajeModalTitleGenMD" ></h5> --}}
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btnXMD"></button>
        </div>

        <div class="modal-body" style="padding-top: 0;">
          <div class="row mb-3">
            <div class="col-12 d-flex justify-content-center">
                <h5 class="fw-bold" id="mensajeModalTitleGenMD" ></h5>
            </div>
            <div class=" ">
                <div class="col-12 d-flex justify-content-center">
                  <!-- <div class="text-center" id="mensajeModalBodyGen"></div> -->
                  <div class="col-12 text-center" id="mensajeModalBodyGenMD"></div>
                </div>
            </div>
          </div>
        </div>

        <div class="modal-footer justify-content-center border-0" id="mensajeModalFooterGenMD" style="padding-bottom:30px;">
          <div class="row mb-3">
            <div class="col-12">
              <div class="form-group">
                <button type="button" id="miBotonAceptarMD" class="btn btn-correo-primary" data-dismiss="modal">Aceptar</button>
              </div>
            </div>
          </div>

		      
        </div>
      </div>
    </div>
  </div>