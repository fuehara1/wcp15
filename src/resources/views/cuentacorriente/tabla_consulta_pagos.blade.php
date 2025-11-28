
<style>
	.pagesDiv{text-align: center;}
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
</style>
<!-- <hr> -->

<div class="row flex-lg-row div_paginado">
	<!-- <div class="form-group"> -->
		<!-- <div class="col-sm-offset-6 col-sm-6 text-center" >
				<div>Total registros: {{ $opciones["total_registros"] }} | Total monto: {{ $opciones["total_monto"] }}</div>
		</div> col-sm-offset-4-->
		{{--<div class=" offset-md-5  col-md-2 text-center" style="text-align: center;">																
			<ul class="paginado text-center" style="display: inline-block;padding:0px;">
				@foreach ($paginas as $pagina)
					@if ($opciones["pagina_actual"] == $pagina )
						<li style="float:left; padding-left:20px; list-style-type:none;color:red;padding:0px;"> <a style="color:red !important;" href="javascript:void(0);" onclick="getEstadoPagos({{ $pagina }});">{{ $pagina }}</a></li>
					@else
						<li style="float:left; padding-left:20px; list-style-type:none;padding:0px;"> <a  href="javascript:void(0);" onclick="getEstadoPagos({{ $pagina }});">{{ $pagina }}</a></li>
					@endif 
				@endforeach
			</ul>
		
		</div>
		<div class=" col-md-5 text-center" >
				<div>Total registros: {{ $opciones["total_registros"] }} | Total monto: {{ $opciones["total_monto"] }}</div>
		</div>--}}
						
	<!-- </div> -->
</div>
<!--table table-striped envio-table-->
<div style="max-height: 375px; overflow: auto;">
	<div class="col-md-5" >
		<div>Movimientos: {{ $opciones["total_registros"] }} | Monto total: {{ $opciones["total_monto"] }}</div>
	</div>
<table  class="table table-hover mcr-table table-responsive h-100">
	<thead class="cabeceratabla text-center align-middle" style="position:sticky;top:0;"> 
			<!--th>id MiCorreo</th-->
			<!-- <th class="text-center">id Cta.Cte.</th>  -->
			<th class="text-center" >ID cuenta corriente</th> 
			<!--th>Cliente</th>
			<th>Nombre</th>
			<th>Apellido</th-->
			<!-- <th class="text-center">Monto</th> -->
			<!--th>Status</th-->
			<th class="text-center thHeaderGrid thCab"  id="thfechaEntradareal" onclick="fsortTable('fechaEntradareal');" order="" >Fecha y hora
				
			</th>
			<th class="text-center">Monto de la operaci&oacuten</th>

			<!-- <th class="text-center">Descripci&Oacuten</th> -->
			<th class="text-center">Tipo de movimiento</th>
			<!--th>Tipo Saldo</th-->
			<!--th>Tipo Pago</th>
			<th>Medio Pago</th-->
	</thead>
	<tbody id="tableBody">
			 @foreach ($movimientos as $movimiento) 
				<tr>
					<!--td class="table-text" ><a href="javascript:void(0);"  onclick="listar_envios({{ $movimiento->id_pedido }});" id="{{ $movimiento->id_pedido }}" >{{ $movimiento->id_pedido }}</a>
					</td-->
					<td class="table-text text-center" style="font-size: 14px;"><div><a href="javascript:void(0);" class="text-decoration-none btn-correo-link-primary"  onclick="listar_envios({{ $movimiento->id_pedido }},{{ $movimiento->id_cuentacorriente }});" id="{{ $movimiento->id_pedido }}" >{{ $movimiento->id_cuentacorriente }}</a></div></td>
					<!--td class="table-text"><div>{{ $movimiento->nrocliente }}</div></td>
					<td class="table-text"><div>{{ $movimiento->name }}</div></td>
					<td class="table-text"><div>{{ $movimiento->lastname }}</div></td-->
					<!-- <td class="table-text text-center"><div>{{  $movimiento->monto }}</div></td> -->
					<!--td class="table-text"><div>{{ $movimiento->status}}</div></td-->
					<td class="table-text text-center"><div>{{ $movimiento->created_at }} </div></td>
					<td class="table-text text-center"><div>{{  $movimiento->monto }}</div></td>
					<td class="table-text text-center"><div>{{ $movimiento->descripcion }} </div></td>
					<!--td class="table-text"><div>{{ $movimiento->tipo_saldo }} </div></td-->
					<!--td class="table-text"><div>{{ $movimiento->tipo_pago }} </div></td>
					<td class="table-text"><div>{{ $movimiento->medio_pago }} </div></td-->
					
					
				</tr>
				<tr style="display: none;" class="no_mostrar" id="tr_{{ $movimiento->id_pedido }}">  <!--style="background-color:#f9e9f9;"-->
					<td colspan="4" ><div class="dvConsultaEnvios_{{ $movimiento->id_pedido }} div_consulta"></div></td>
				</tr>
			@endforeach
			
	</tbody>
</table>
</div>


<div class="row div_paginado">
	<!-- <div class="form-group"> -->
		<div class="offset-md-5  col-md-2 text-center" style="text-align: center;">
			<ul class="paginado text-center pagesDiv pageDivAlt" style="display: inline-block;padding:0px;">
				@foreach ($paginas as $pagina)
					@if ($opciones["pagina_actual"] == $pagina )
						<li style="color:red;padding:0px;"> <a class="text-decoration-none btn-correo-link-primary" style="color:red !important;" href="javascript:void(0);" onclick="getEstadoPagos({{ $pagina }});">{{ $pagina }}</a></li>
					@else
						<li style="padding:0px;"> <a class="text-decoration-none btn-correo-link-primary" href="javascript:void(0);" onclick="getEstadoPagos({{ $pagina }});">{{ $pagina }}</a></li>
					@endif 
				@endforeach
			</ul>
			
		</div>
		<!-- col-sm-offset-6 col-sm-6 text-center -->
		

	<!-- </div> -->
</div>
