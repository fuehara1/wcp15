<style>
.pagesDiv{text-align: center;font-size: 14px;}
.pageNroClick{margin-left:5px;margin-right:5px;cursor:pointer; color:#49454F; font-style:normal;}
.pageNro{font-weight: bold;}
.pageNroClickActual{margin-left:5px;margin-right:5px;font-weight: bold; color:#152663; font-style:normal;}
.thHeaderGrid{cursor:pointer;}
.table-text-button {width:50px !important;}
.spTN{
	background-color:#E3E4E4;
	color:black;
	margin-left:10px;
	margin-right:10px;
}
.tblMovimientos{background-color:#F4F4F4;color:#515151;width:100%;}
.trHeaderMovimientos{background-color:#C9C9C9;color:#4C4C4C;font-weight:bold;}
.tdHeaderMovimientos{padding:5px;}
.trMovimientos{}
.tdMovimientos{font-weight:bold;padding:5px;border-bottom:1px dashed #929292;}
.V201806041046{}
.table-header{
 font-size: 14px !important;
 font-family: "Gilroy-Semibold";
 color: #49454F;
}
.tituloPickup{
	font-family: "Gilroy-Medium";
	font-size: 16px;

}
.subtituloPickup td{
	font-size: 14px !important;
}
.contenidoMisEnviosPagados td{
	font-size: 14px !important;
	color: #49454F;

}
.dropdownMisEnviosPagados{
	font-size: 13px !important;
 font-family: "Gilroy-Regular";
}
/* td > div:has(i) {
  font-size: 18px;
 }
 td > div:has(button) {
  padding: 0px;
 }
 td > div:has(input) {
	width: 18px;
	height: 18px;
} */
td > div:has(i) {
  font-size: 18px;
  }
 td > div.row > div > button  {
  padding: 0px;
 }
 td > div > input, th.table-header input.chkradios {
	width: 18px;
	height: 18px;
 }
 td > div:has(input) {
	margin-top: 0.25rem;
 }
 td > div:has(input.c){
    padding: 20px;
 }
 table.table {
    --bs-table-bg: #FFFFFF;
  }
div.copy-text {
	display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: flex-end;
    align-content: center;
	font-size: 14px;
	cursor: pointer;
}

button.seguimiento {
    margin: 0 10px;
	border-radius: 10px;
	border: none;
	background-color: transparent;
}

i.fa.fa-clone {
    font-size: 12px;
    color: #000;
}

i.fa.fa-check {
    color: #000;
    font-size: 12px;
}

i.bi.bi-box {
	cursor: initial;
}

i.fa.fa-file-o {
	cursor: initial;
}

</style>

<script>
   $(document).ready(function() {
	contarCheckboxes();

		// Evento de cambio para los checkboxes de fila
		// $('.chkSelecTodosId').change(function() {
		// 	contarCheckboxes();
		// });
		$('.mcr-table').on('change', '.chkSelecTodosId', function() {
            contarCheckboxes();
        });
		$('.mcr-table').on('change', '#radio_origen', function() {
            var isChecked = $(this).prop('checked');
            // Establecer el estado de todos los checkboxes de fila según el checkbox "Seleccionar Todos"
             contarCheckboxes();
        });
    });
	
	
	function contarCheckboxes() {
		var habilitados = $('.chkSelecTodosId:enabled').length;
		var deshabilitados = $('.chkSelecTodosId:disabled').length;
		$('#radio_origen').prop('disabled', habilitados === 0);
		if (!$('#radio_origen').prop('disabled')) {
    } else {
        $('#radio_origen').prop('checked', false);
    }
		console.log('Checkboxes Habilitados: ' + habilitados);
		console.log('Checkboxes Deshabilitados: ' + deshabilitados);
	}




	
	 document.addEventListener('change', function(event) {
    // Verifica si el cambio ocurrió en un checkbox
    if (event.target.type === 'checkbox') {
      handleCheckboxChange();
    }
  });
const handleCheckboxChange = () => {
    const checkboxes = document.querySelectorAll('input[type="checkbox"]');
    const alMenosUnoMarcado = Array.from(checkboxes).some(checkbox => checkbox.checked);

    if (alMenosUnoMarcado) {
		$('#btn_armar_rotulos').attr('disabled',false);
    }else{
        $('#btn_armar_rotulos').attr('disabled',true);
    }
  };
function cambioEstadoChk(m){
	if($('#radio_origen').is(':checked')) {
		console.log('checked');
		$('input[name="chk_envios"]').prop('checked', true);
	} else {
		console.log('unchecked');
		$('input[name="chk_envios"]').prop('checked', false);
	}
}

function selTodos(obj){
	var chequeado = obj.checked;
	var elem = document.getElementsByName("chk_envios");
	for (var i=0;i<elem.length;i++){
		elem[i].checked = chequeado;
	}
}
function obtenerIds(){
	var elem = document.getElementsByName("chk_envios");
	var ids = "";
	for (var i=0;i<elem.length;i++){
		if (elem[i].checked){ ids += elem[i].getAttribute("id") + ";"; }
	}
	if (ids != "") ids = ids.substr(0,ids.length-1);
	return ids;
}

function armar_rotulos(){
	var idsenv = obtenerIds();
	var laurl= "{{ url('/') }}";
	var url_retorno = "{{ route('getPdf') }}";

	var token="<?php echo csrf_token() ?>";

	if (idsenv == ""){
		alert2("Debe seleccionar al menos un env&iacute;o para poder continuar");
	} else 	{

		var data = {
              ids:idsenv,
              _token:token
            };   

        alert2("Mientras procesamos tus rótulos, podés seguir operando con normalidad.");

        //console.log(data);
        //return;
		var windowReference = window.open();
        //console.log("test tabla_listado", windowReference)	
		window.jQuery.ajax({
		type: "POST",
		url: laurl + '/generarRotulos',
		data: data,
		dataType: 'text',
		success: function(result){
			windowReference.location = url_retorno;
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			unloading();
			on_error_session(XMLHttpRequest, textStatus, errorThrown);
		},
		dataFilter: function (data, type) { return data; }
		});
	}
}
 	// function alert2(mensaje,fxaceptar,hash){
	// 	console.log("testeosss")
	// }

	function alert2Modal(mensaje,fxaceptar,hash){
	console.log("teststst")
    var idcuerpo = ((hash!=undefined)&&(hash["idcuerpo"]!=undefined))?hash["idcuerpo"]:"mensajeModalBodyGenMD";
	var idmodal = ((hash!=undefined)&&(hash["idmodal"]!=undefined))?hash["idmodal"]:"myModalGenericoMD";
	var idbotones = ((hash!=undefined)&&(hash["idbotones"]!=undefined))?hash["idbotones"]:"mensajeModalFooterGenMD";
	var idtitle = ((hash!=undefined)&&(hash["idtitle"]!=undefined))?hash["idtitle"]:"mensajeModalTitleGenMD";
	var lblTitle = ((hash!=undefined)&&(hash["lblTitle"]!=undefined))?hash["lblTitle"]:"Mensaje";	
	
	if (hash != undefined && hash['botonX'] != undefined) {
        $(".btn-close").css("display", hash['botonX']);
		//$('#btnX').css(hash['botonX']);
	}
	$("#"+idtitle).html(lblTitle);
	console.log(idtitle)
	console.log(lblTitle)

	var lblAceptar = ((hash!=undefined)&&(hash["lblAceptar"]!=undefined))?hash["lblAceptar"]:"Aceptar";
	var lblCancelar = ((hash!=undefined)&&(hash["lblCancelar"]!=undefined))?hash["lblCancelar"]:"Cancelar";
	
	var botones = '';
	
	if ((hash!=undefined)&&(hash["entendido"]!=undefined)){
	botones +='<p class="alineacion d-flex justify-content-center col-12"><input class="mx-2" type="checkbox" id="entendido" name="entendido">No volver a mostrar <label for="entendido"></p></label>';
	}

    if ((hash!=undefined)&&(hash["fxCancelar"]!=undefined)){
		var onclickevento = "";
		if (hash["fxCancelar"] != " ")
		onclickevento = ' onclick="' + hash["fxCancelar"] + '" ';
		botones += '<button type="button" class="btn btn-correo-secondary" ' + onclickevento + ' data-bs-dismiss="modal">'+lblCancelar+'</button>';
	}
    
	if (fxaceptar == undefined || fxaceptar == "")
	botones += '<button type="button" class="btn btn-correo-primary" data-bs-dismiss="modal">'+lblAceptar+'</button>';
	else
	botones += '<button type="button" class="btn btn-correo-primary" onclick="'+ fxaceptar +'" data-bs-dismiss="modal">'+lblAceptar+'</button>';
	

	
	$(document).on('keypress', function(r){    if (r.keyCode==27){ $('#'+idmodal).modal('toggle')};  $(document).off('keypress');  })
	
	
	$("#"+idbotones).html(botones);
	$("#"+idcuerpo).html(mensaje);
	$("#"+idmodal).modal("show");
	$(".modal-content").fadeIn(500);

}
 </script>

<div class="pagesDiv pageDivAlt" >
<?php
	// print_r($envios);
$cadena = ""; 
	if ($totalpaginas > 1){
	if (($totalpaginas > 1)&&($pagina_actual > 0)){
	 $cadena .= "<i class='bi bi-chevron-double-left pageNroClick pageNroClickAlt' onclick='goPage(0)' ></i><i class='bi bi-chevron-left pageNroClick pageNroClickAlt' onclick='goPage(" . ($pagina_actual-1) . ")' ></i>";	
	}
	$paginaactual = $pagina_actual + 1;
	for ($i=1;$i<=$totalpaginas;$i++){
		$cadena .= ($paginaactual == $i)?"<i class='pageNroClickActual pageNroClickActualAlt'>".$i."</i>":"<i class='pageNroClick  pageNroClickAlt' onclick='goPage(" . ($i-1) . ")' >".$i."</i>";
	}
	if ($paginaactual < $totalpaginas){
	 $cadena .= "<i class='bi bi-chevron-right pageNroClick pageNroClickAlt' onclick='goPage(" . ($pagina_actual+1) . ")' ></i><i class='bi bi-chevron-double-right pageNroClick pageNroClickAlt' onclick='goPage(" . ($totalpaginas-1) . ")' ></i>";	
	}
	// echo $cadena;
}
use App\CustomLogger;
?>
</div>
<input type="hidden" id="sortc"  value="<?php echo $sortc; ?>" />
<input type="hidden" id="sortr"  value="<?php echo $sortr; ?>" />
<input type="hidden" id="pag"    value="<?php echo $pagina_actual; ?>" />

<div class="mb-2" style="max-height: 450px; overflow: auto;">
	<table class="table table-hover mcr-table table-responsive" >
		<thead class="text-center align-middle">

				<th class="table-header"><input type="checkbox" class="chkradios" name="radio_origen"  id="radio_origen" / onclick="cambioEstadoChk(this);"></th>
				<th class="table-header"></th>
				<th class="table-header">Producto</th>
				<th class="table-header">Integración</th>
				<th class="table-header">N° de orden</th>
				
				<th class="table-header" onclick="goPage(<?php echo $pagina_actual; ?>,'FECHA_CREACION','<?php echo $sortr; ?>');" >
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Fecha
					<?php 
						if ($sortc == "FECHA_CREACION" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
						if ($sortc == "FECHA_CREACION" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
					?>
				</th>
				<th class="table-header" onclick="goPage(<?php echo $pagina_actual; ?>,'TN','<?php echo $sortr; ?>');" >
					<!-- TN -->
					Seguimiento
					<?php 
						if ($sortc == "TN" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
						if ($sortc == "TN" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
					?>
				</th>
				<!-- <th class="table-header" onclick="goPage(<?php //echo $pagina_actual; ?>,'ESTADO_NOMBRE','<?php //echo $sortr; ?>');" >
					Estado
					<?php 
						// if ($sortc == "ESTADO_NOMBRE" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
						// if ($sortc == "ESTADO_NOMBRE" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
					?>
				</th> -->
				<th class="table-header">
					Origen
					<?php 
						if ($sortc == "PROV_ORIGEN_NOMBRE" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
						if ($sortc == "PROV_ORIGEN_NOMBRE" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
					?>
				</th>
				<th class="table-header"  >
					<!-- Nombre Destinatario -->
					Destinatario
				</th>
				<th class="table-header" onclick="goPage(<?php echo $pagina_actual; ?>,'PROV_DESTINO_NOMBRE','<?php echo $sortr; ?>');" >
					Provincia
					<?php 
						if ($sortc == "PROV_DESTINO_NOMBRE" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
						if ($sortc == "PROV_DESTINO_NOMBRE" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
					?>
				</th>
				<th class="table-header"  >
					Dirección
					<?php 
						// if ($sortc == "PROV_DESTINO_NOMBRE" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
						// if ($sortc == "PROV_DESTINO_NOMBRE" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
					?>
				</th>
				<th class="table-header" onclick="goPage(<?php echo $pagina_actual; ?>,'TIPO_ENTREGA','<?php echo $sortr; ?>');" >
					<!-- Tipo de Entrega -->
					Estado
					<?php 
						if ($sortc == "TIPO_ENTREGA" && $sortr == "0") echo "<i class='fa fa-arrow-up fa-fw' ></i>"; 
						if ($sortc == "TIPO_ENTREGA" && $sortr == "1") echo "<i class='fa fa-arrow-down fa-fw' ></i>"; 
					?>
				</th>
				
				
		</thead>
		<tbody>
			@php 
				$meliflex = App\Http\Controllers\ParametroController::getParametro('ROTULO_MELIFLEX');
				$meliflex = $meliflex ?: '';
			@endphp

			@foreach ($envios as $envio)

			<tr class="contenidoMisEnviosPagados">
				<td class="table-text text-center">
					<div class="*checkbox *checkbox-primary">
						@if(
							substr($envio->TN, 0, 6) == '11111-' ||
							!str_contains(strtoupper($envio->ESTADO_REPO), 'PREIMPOSICION') ||
							$meliflex == $envio->CLI_GRUPO ||
							(isset($envio->FullFilment) && ($envio->FullFilment === 0 || $envio->FullFilment === 1))
						)
							<input type="checkbox" class="chkSelecTodosId *chkboxes padre_radio" disabled />
						@else
							<input type="checkbox" class="chkSelecTodosId *chkboxes padre_radio" name="chk_envios" id="{{$envio->ID}}" padre="padre_radio" />
						@endif
						<label for="{{$envio->ID}}">&nbsp;</label>
					</div>
				</td>
				
				<td class="id-envio">
					<div class="row">
						<div class="btn-group dropend">
							<button class="btn btn-outline rounded" type="button" data-bs-toggle="dropdown" aria-expanded="false">
								<i class="bi bi-three-dots-vertical"></i>
							</button>
							<ul class="dropdown-menu">
								@permission('cancelar')
								<li>
									@php
										$deshabilitarCancelar = false;

										if ($envio->FullFilment !== null) {
											$estadoReserva = isset($envio->estado_reserva) ? strtoupper($envio->estado_reserva) : '';
											// CustomLogger::logError(7778, "Estado reserva para envío ID " . $envio->ID . ": " . $estadoReserva);
											//$deshabilitarCancelar = $estadoReserva == 'EXPEDIDO' || $estadoReserva == 'NO DISPONIBLE';
											$deshabilitarCancelar = $estadoReserva === 'CANCELADO' || $estadoReserva === 'EXPEDIDO';
										} else {
											if (substr($envio->TN, 0, 6) == '11111-' || $meliflex == $envio->CLI_GRUPO) {
												$deshabilitarCancelar = true;
											}
										}
									@endphp

									<button type="button"
										@if($deshabilitarCancelar) disabled @endif
										onclick="cancelarModal({{ $envio->ID }})"
										class="dropdown-item dropdownMisEnviosPagados"
										alt="Cancelar Envio"
										title="Cancelar">
										Cancelar envío
									</button>
		
								</li>
								@endpermission
								<li>
									<button type="button" class="dropdown-item dropdownMisEnviosPagados" alt="Ver" title="Ampliar detalles de este envío" onclick="detalles({{ $envio->ID }});" >
										Ver detalles
									</button>
								</li>
								<li>
									@if(substr($envio->TN, 0, 6) === '11111-' || $meliflex == $envio->CLI_GRUPO)
										<button type="button" class="dropdown-item dropdownMisEnviosPagados" title="Ver seguimiento" disabled>
											<!-- Ver seguimiento -->
											Seguimiento
										</button>
									@else
										<button type="button" onclick="seguimiento({{ $envio->ID }})" class="dropdown-item dropdownMisEnviosPagados"  alt="Ver seguimiento" title="Ver seguimiento" >
											<!-- Ver seguimiento -->
											Seguimiento
										</button>
									@endif
								</li>
							</ul>
						</div>
					</div>
				</td>
				<td class="table-text text-center">
					<div>					
						@if (isset($envio->FullFilment) && ($envio->FullFilment === 0 || $envio->FullFilment === 1))
							{!! file_get_contents(public_path('icons/cart.svg')) !!}			
						@elseif(substr($envio->TN, 0, 6) === '11111-')
							<i class="fa fa-file-o"></i>
						@else
							<i class="bi bi-box"></i>
						@endif
					</div>
				</td>
				<td class="table-text text-center"><div>{{ $envio->CLI_GRUPO }}</div></td>
				<td class="table-text text-center"><div>{{ $envio->IDPEDIDOPAQUETECLIENTE }}</div></td>

				
				<!--td class="table-text-button">
					<div>
						<form class="form-descargar" target="_blank" action="{{url('/')}}/facturas/{{$envio->NROLEGALFACTURA}}/{{$envio->NRODOCSAP}}" method="GET" >
							{{ csrf_field() }}
							<button type="submit" class="btn btn-success">
								<i class="fa fa-btn fa fa-tag"></i>
							</button>
						</form>
					</div>
				</td-->
				<!--@permission('cancelar')
				<td class="table-text-button">
					<div>
						<button type="button" @if (strtoupper($envio->ESTADO_CODIGO) == "CANCEL") disabled="" @endif onclick="cancelar({{ $envio->ID }})" class="btn btn-gris btn-hover-rojo" alt="Cancelar" title="Cancelar" >
							<i class="fa fa-btn fa fa-times-circle-o"></i>
						</button>
					</div>
				</td>
				@endpermission
				
				<td class="table-text-button">
					<button type="button"  class="btn btn-gris   btn-hover-azul" alt="Ver" title="Ampliar detalles de este envío" onclick="detalles({{ $envio->ID }});" >
						<i class="fa fa-btn fa fa-search-plus"></i>
					</button>
				</td>
				<td class="table-text-button">
					<div>
						<button type="button" onclick="seguimiento({{ $envio->ID }})" class="btn btn-gris btn-svg btn-hover-azul"  alt="Ver seguimiento" title="Ver seguimiento" >
							<svg class="icono_svg "  style="    "><use xlink:href="#icono-ver"></use></svg>
						</button>
					</div>
				</td>-->
				<td class="table-text text-center" style="padding-left: 28px;"><div>{{ substr($envio->FECHA_CREACION, 0, -3) }}</div></td>
				<td class="table-text text-end seguimiento"><div class="copy-text" id="copy-text-{{ $loop->index }}" onclick="copyText({{ $loop->index }})">{{ $envio->TN }}<button class="seguimiento" id="button-{{ $loop->index }}" title="Copiar seguimiento" onclick="copyText({{ $loop->index }})"><i class="fa fa-clone"></i></button></div></td>
				<!-- <td class="table-text text-center"><div class="dvEstado-{{$envio->ID}}" >{{ $envio->ESTADO_REPO }}</div></td> -->
				
				<td class="table-text text-center">
					<div>
					<!-- {{ $envio->PROV_ORIGEN_NOMBRE }} -->
					Sucursal   {{ trim($envio->ORIGEN_SUCURSAL_NOMBRE) ? $envio->ORIGEN_SUCURSAL_NOMBRE : $envio->ORIGEN }}
					</div>
				</td>
				<td class="table-text text-center">
					<div>
					{{ $envio->DESTINO }}
					</div>
				</td>
				<td class="table-text text-center">
					<div>
					{{ $envio->PROV_DESTINO_NOMBRE }}
					</div>
				</td>
				<td class="table-text text-center">
					<div>
					{{ $envio->DESTINO_SUCURSAL_NOMBRE }}
					{{ $envio->DESTINO_CALLE }}
					</div>
				</td>
				<td class="table-text text-center">
					@if($envio->ESTADO_CODIGO == 'cancel')
						<div>{{ $envio->ESTADO_NOMBRE }}</div>
					@else
						@if(isset($envio->FullFilment) && $envio->FullFilment == 1 && !empty($envio->reserva))
							<div>{{ $envio->estado_reserva }}</div>
						@else
							<div>{{ $envio->ESTADO_REPO }}</div>
						@endif
					@endif
				</td>
			</tr>
			@endforeach
		</tbody>
	</table>
</div>


<script>
	$(document).ready(function() {
	// Tu código aquí
	var divElement = $('.table-text text-center').find('div');
	divElement.addClass('my-1');
	});

	function copyText(index) {
		var divId = 'copy-text-' + index;
        var divContent = document.querySelector('#' + divId).textContent;
		navigator.clipboard.writeText(divContent)
            .then(() => {
                var buttonId = 'button-' + index;
                var buttonIcon = document.querySelector('#' + buttonId + ' i');
                buttonIcon.className = 'fa fa-check';
				buttonIcon.parentElement.setAttribute('title', 'Copiado');
				setTimeout(function() {
                    buttonIcon.className = 'fa fa-clone';
					buttonIcon.parentElement.setAttribute('title', 'Copiar código');
                }, 3000);
            })
            .catch(err => {
                console.error('Error al copiar al portapapeles: ', err);
            });
 	}
</script>


@include('envio.tablaDetalleEnvio')
<div class="pagesDiv" >
	<?php echo $cadena; ?>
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