<table class="table table-striped envio-table">
	<thead> 
			<th>
				<div class="col-sm-1 text-left">
				Descargar
				</div>
				
				<div class="col-sm-2 text-right thHeaderGrid" id="thnroLegalFactura" onclick="fsortTable('nroLegalFactura');" order="" >
					Nro de factura 
					<i class="fa fa-arrow-down fa-fw arrows_grilla" id="nroLegalFactura_ArrowDown" style="display:none;" ></i>
					<i class="fa fa-arrow-up fa-fw arrows_grilla" id="nroLegalFactura_ArrowUp" style="display:none;" ></i>
				</div>
				
				<div class="col-sm-2 text-right thHeaderGrid" id="thfechaHoraDocumento" onclick="fsortTable('fechaHoraDocumento');" order="" >
					Fecha 
					<i class="fa fa-arrow-down fa-fw arrows_grilla" id="fechaHoraDocumento_ArrowDown" style="display:none;" ></i>
					<i class="fa fa-arrow-up fa-fw arrows_grilla" id="fechaHoraDocumento_ArrowUp" style="display:none;" ></i>
				</div>
				
				<div class="col-sm-2 text-right thHeaderGrid" id="thhoraDocumento" onclick="fsortTable('horaDocumento');" order="" >
					Hora
					<i class="fa fa-arrow-down fa-fw arrows_grilla" id="horaDocumento_ArrowDown" style="display:none;" ></i>
					<i class="fa fa-arrow-up fa-fw arrows_grilla" id="horaDocumento_ArrowUp" style="display:none;" ></i>
				</div>
				
				<div class="col-sm-2 text-right thHeaderGrid" id="thtipoDocumento" onclick="fsortTable('tipoDocumento');" order="" >
					Tipo Documento
					<i class="fa fa-arrow-down fa-fw arrows_grilla" id="tipoDocumento_ArrowDown" style="display:none;" ></i>
					<i class="fa fa-arrow-up fa-fw arrows_grilla" id="tipoDocumento_ArrowUp" style="display:none;" ></i>
				</div>
				
				<div class="col-sm-2 text-right thHeaderGrid" id="thmonto" onclick="fsortTable('monto');" order="" >
					Monto
					<i class="fa fa-arrow-down fa-fw arrows_grilla" id="monto_ArrowDown" style="display:none;" ></i>
					<i class="fa fa-arrow-up fa-fw arrows_grilla" id="monto_ArrowUp" style="display:none;" ></i>
				</div>
				
			</th>
	</thead>
	<tbody id="tableBody" >
		{{--
		@foreach ($comprobantes as $comprobante)
		<tr>
			<td class="table-text-button">
				<div>
						<div class="col-sm-1 text-left">
							<form class="form-descargar" target="_blank" action="{{url('/')}}/facturas/{{$comprobante['nroLegalFactura']}}/{{$comprobante['nroDocSAP']}}" method="GET" >
								{{ csrf_field() }}
								<button type="submit" class="btn btn-gris btn-svg btn-hover-azul">
									<svg class="icono_svg " style=" margin-top: 0px;    "><use xlink:href="#icono-comprobante2"></use></svg>
									<!--i class="fa fa-btn fa fa-tag"></i-->
								</button>
							</form>
						</div>				  
						<div class="col-sm-2 text-right">	

						{{$comprobante['nroLegalFactura']}}

						</div>
				  
						<div class="col-sm-2 text-right">	

						{{ $comprobante['fechaHoraDocumento']}} 

						</div>
						<div class="col-sm-2 text-right">	

						 {{$comprobante['horaDocumento']}}

						</div>
						<div class="col-sm-2 text-right">	

						{{$comprobante['tipoDocumento']}}

						</div>
						<div class="col-sm-2 text-right">	

						$ {{$comprobante['monto']}}

						</div>
				    
				</div>
			</td>
		</tr>
		@endforeach
		--}}
	</tbody>
</table>
<div id="jsoncomprobantes" style="display:none;" >{{ $jsoncomprobantes }}</div>