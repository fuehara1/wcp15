

@include('templates.header')
<script src="js/envios/cookies.js"></script>
<link rel="stylesheet" href="{{ asset('css/envios/operaciones.css') }}" type="text/css" media="all" />
<link rel="stylesheet" href="{{ asset('css/alineacion.css') }}" type="text/css" media="all" />

<script>


//V20180614GC
var montoSaldo="<?php echo $montoSaldo; ?>"
var montoSaldo=montoSaldo.replace(/\./g,'');
var montoSaldo=montoSaldo.replace(',','.');
var montoSaldo=Number(montoSaldo);
var totalEnvios=Number("<?php echo $totalEnvios; ?>");
var totalAlmacenados=Number("<?php echo $totalAlmacenados; ?>");
var totalComprobantes=Number("<?php echo $totalComprobantes; ?>");
</script>
<script type="text/javascript" src="{{ url('/backend/js/frontend.js') }}"></script>

<body id="app-layout">
@include('templates.google_GTM_body') 
@include('svgs')	
<style>
.panel-heading-saldo{min-height:107px !important;}
</style>
    <div id="wrapper">
        <nav class="navbar navbar-default navbar-static-top *topbackimagen"  style="border-top: solid 4px #152663;/*border-bottom: solid 4px #165394;*/ background: #ffcf17; padding-bottom:4px;" > <?php /* kb-155 */ ?>
            @include('templates.nav_header') 
        </nav>
		<br/>
		<div id="page-wrapper" style="min-height: 340px;margin-left:0px;">
			<div class="row">
				<div class="col col-sm-2">&nbsp;</div>
				<div class="col col-sm-8">
					<img alt="" src="{{ url('/img/banner-quedateencasa.jpg') }}" style="border: 0;width:100%;" >
				</div>
				<div class="col col-sm-2">&nbsp;</div>
			</div>
			<div class="row">		
				<div class="col col-sm-3">&nbsp;</div>

				@include('home.new_benefits')	
				
				<div class="col col-sm-3">&nbsp;</div>
			</div>
			<br/>
			<?php if ( $estadoPickup != "ACE" ) { ?>
				<div class="row" style="padding-bottom:12px;">
					<div class="col col-sm-3">&nbsp;</div>
					<div class="col col-sm-6">
							<?php if ( $estadoPickup == "REC" ) { /* si le rechazan el pickup */ ?>
								<span style="color:#0064b4;padding:4px;border-bottom:1px solid #ffcf17;" class="ml-2">
									* Al momento su solicitud de pickup no puede ser aprobada, le solicitamos vuelva intentar.
								</span>							
							<?php } else { ?>
								<?php if ( $estadoPickup == "REG" ) { /* Si hice una modificacion de domicilio pickup aca */ ?>
									<span style="color:#0064b4;padding:4px;border-bottom:1px solid #ffcf17;" class="ml-2">
										* Estamos procesando el alta o modificación de pickup.
									</span>
								<?php } else { /* Usuario Nuevo viene aca */ ?>
									&nbsp; <!-- USUARIO NUEVO -->
								<?php } ?>
							<?php } ?>
					</div>
					<div class="col col-sm-3">&nbsp;</div>
				</div>
			<?php } ?>	
		</div>
	</div>
	<!-- MODALS GENERICOS -->
	<div class="modal" id="myModalGenerico" role="dialog" data-backdrop="static">
		<div class="modal-dialog modal-lg">
			<div class="modal-content modal-lg" style="width:100%;  margin: 30px auto;">
				<div class="modal-header" id="mheader">
				</div>
				<div class="modal-body" id="mensajeModalBodyGen" >
				</div>
				<div class="modal-footer" id="mensajeModalFooterGen" >
				<div><input type="checkbox" id="entendido" name="entendido"><label for="entendido"></label><p class="alineacion">No volver a mostrar </p></div>
				
				  <button type="button" class="btn btn-default" data-dismiss="modal">Aceptar</button>
				</div>
			</div>
			<div></div>
		</div>
	</div> 
	<!-- MODAL LOADING -->
	<div class="modal" id="modalLoading" role="dialog" data-backdrop="static">
		<div class="modal-dialog modal-sm">
			<div class="modal-content">
				<div class="modal-header">
				  <h4 class="modal-title" id="msgLoading" >Cargando...</h4>
				</div>
				<div class="modal-body" id="dvLoading" >
				</div>
			</div>
		</div>
	</div>


	<div class="modal" tabindex="-1" role="dialog">  
		<div class="modal-dialog" role="document">    
			<div class="modal-content">      
				<div class="modal-header">        
					<h5 class="modal-title">Modal title</h5>        
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">          
						<span aria-hidden="true">&times;</span>        
					</button>      
				</div>      
				<div class="modal-body">        
					<p>Modal body text goes here.</p>      
				</div>      
				<div class="modal-footer">        
					<button type="button" class="btn btn-primary">Save changes</button>        
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>



	<!-- END LOADING-->
	@include('templates.footer') 
	@include('sujnocatcomentarios')
	<script src="{{ asset('js/validate.js') }}"></script>
	<script>
	
	var eltoken = "<?php echo csrf_token() ?>";
	var laurl= "{{ url('/') }}";

	function cerrar(){
		$('#myModalGenerico').hide();
		unloading();
		//location.reload();
		
		$('#myModalGenerico').hide();
	}
	
	

	
	function fxactualizaEncuesta(codigo,mandatorio=1){
		
		var entendido = $('#entendido').prop('checked');

	
		
		var poststr = '_token='+eltoken+'&_encuesta='+codigo+'&_entendido='+entendido;
		//poststr += '&ids=' + obtenerIds();
		//loading();
	
		window.jQuery.ajax({
		type: "POST",
		url: laurl + '/acepta_encuesta',
		data: poststr,
		dataType: 'json',
		success: function(result){
			console.log(result);
			var mensaje = "";
			if (result == undefined || result.msg == undefined)
				mensaje = "Ups! algo pasó, por favor intentalo nuevamente.";
			else
				mensaje = result.msg;
			unloading();
			location.reload();
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			unloading();
			on_error_session(XMLHttpRequest, textStatus, errorThrown);
		},
		dataFilter: function (data, type) { return data; }
		});	
	}
			

		$(document).ready(function(){		
			msa=0,ten=0,tal=0,tco=0;
			fmsa=0;ften=0;ftal=0;ftco=0;
			hc=0;
			incmonto=montoSaldo / 40;
			$('#divc1, #divc2, #divc3, #divc4').animate({opacity:'show', height:'show'},500).delay(1000);
			hc=setInterval(contadores,10);
			if (montoSaldo > 10000) {
				if (  parseFloat($('.panel-rojo-4a').css('width')) < 370 ) { //si tiene muchas cifras achico la fuente
					$('#divsaldo').css('font-size','1.9em');
					$('.panel-heading').css('min-height','107px');
				} else {
					$('#divsaldo').css('font-size','2.3em');
				}
			}
			
			$('#liusuariolink').addClass('active');	
			unloading();

			popup_encuesta99 = "{{ $popup_encuesta_visible99 }}";
			popup_encuesta100 = "{{ $popup_encuesta_visible100 }}";

			fecha_user = new Date('{{ Auth::user()['attributes']['created_at'] }}');
			
			fecha_imple = '{{ $fecha_imple }}';

			if (fecha_imple == ''){
				fecha_imple = '2099-12-31';
			}

			fecha_imple = new Date(fecha_imple);
			fecha_actual = new Date();

			if ((fecha_user > fecha_imple) || (fecha_actual < fecha_imple)){
				console.log('usuario fuera de la implementacion');
			} else {
				if(popup_encuesta99 != '' && !popup_encuesta100){
				//console.log('muestra solo la ultima');
				alert2('\
					<h3 align="center">\
						<b>¡En MiCorreo tus envíos importan!</b>\
					</h3>\
					<br>\
					<p style="font-size: 12px">\
					A partir de ahora comenzaremos a cotizar tus envíos teniendo en cuenta origen, destino, las medidas y el peso real del paquete.<br><br>\
					Y si tu paquete pesa más que lo declarado, en las sucursales vas a poder pagar la diferencia para realizar el envío.<br><br>\
					Consultá toda la información necesaria en nuestra sección de Preguntas Frecuentes.\
					</p>\
					', 'fxactualizaEncuesta(100)');
				}
				else{
					if (!popup_encuesta100 && !popup_encuesta100) {
						//console.log('muestra las 2');
						alert2('\
						<h3 align="center">\
								<b>¡En MiCorreo tus envíos importan!</b>\
							</h3>\
							<br>\
							<p style="font-size: 12px">\
								A partir de ahora comenzaremos a cotizar tus envíos teniendo en cuenta origen, destino, las medidas y el peso real del paquete.<br><br>\
								Y si tu paquete pesa más que lo declarado, en las sucursales vas a poder pagar la diferencia para realizar el envío.<br><br>\
								¡Más enviás, menos pagas! Actualizamos las condiciones del servicio de Pickup<br><br>\
							 	Consultá toda la información necesaria en nuestra sección de Preguntas Frecuentes.\
							</p>\
							', 'fxactualizaEncuesta(99);fxactualizaEncuesta(100)');
					}
				}
			}

			
			@foreach($popups as $popup)

				fecha_user_dos = "<?php echo Auth::user()['attributes']['created_at']; ?>";
				fecha_inicio = "<?php echo $popup->Fec_Inicio; ?>";

				if(fecha_user_dos <= fecha_inicio){
					lineas = "{{ $popup->Cuerpo }}".split("|");
					str = '<h3 style="text-align:center;margin-top: 1px"> <b>{{ $popup->Titulo }}</b></h3> <br><p>';

					for (i=0;i<lineas.length;i++){

						str2 = lineas[i];

						if (str2.indexOf("^") != -1) {
							inicio  = str2.indexOf("^")
							fin = str2.lastIndexOf("^")
							lo_encontre = true
						} else {
							lo_encontre = false
						}

						if(lo_encontre) {
							separador = str2.indexOf("ç")
							texto = str2.substr(inicio + 1, separador - inicio - 1)
							url = str2.substr(separador + 1, fin - separador - 1)
							str3 = "<a href= '" + url + "' target='_blank'>"+ texto +"</a>"

							str2 = str2.substr(0, inicio) + str3 + str2.substr(fin + 1)
						}

						str = str +  str2 + '</br>';
					}						

					str = str + '</p>';
				
					$('#mheader').html("");
					$('#mensajeModalFooterGen').html("");
			
					if ("{{ $popup->Mandatorio }}" == 0) {
						// $('#mheader').html('<h5 style="text-align:right;margin-top: 1px;margin-bottom: 1px"><a href="javascript:cerrar()" title="Cerrar" class="cerrar">X</a></h5>');
						alert2(str, 'fxactualizaEncuesta({{ $popup->ID}}, {{ $popup->Mandatorio }})',{"entendido":"entendido"});
					}		
					else{
						alert2(str, 'fxactualizaEncuesta({{ $popup->ID}}, {{ $popup->Mandatorio }})');
					}
				}
			@endforeach
		});

		
		function contadores(){
			msa+= incmonto; ten++ ; tal++; tco++;
			if (msa >= montoSaldo){
				fmsa=1;
				m = formatNumber.new(montoSaldo);
				$('#divsaldo').html(m);
			} else {
				$('#divsaldo').html(msa.toFixed(2));
			}
			if (ten >= totalEnvios){
				$('#divpendientes').html(totalEnvios);
				ften=1;
			} else {
				$('#divpendientes').html(ten);
			}
			if (tal >= totalAlmacenados){
				$('#divalmacenados').html(totalAlmacenados);
				ftal=1;
			} else {
				$('#divalmacenados').html(tal);
			}
			if (tco >= totalComprobantes){
				$('#divcomprobante').html(totalComprobantes);
				ftco=1;
			} else {
				$('#divcomprobante').html(tco);
			}
			if (fmsa  && ften && ftal && ftco){
				clearInterval(hc);
			}
		}
	</script>


			




	@include('chatbot')

</body>
</html>