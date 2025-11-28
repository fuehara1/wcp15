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
			<div class="modal-content modal-lg" style="width:450px;  margin: 30px auto;">
				<div class="modal-header">
				</div>
				<div class="modal-body" id="mensajeModalBodyGen" >
				</div>
				<div class="modal-footer" id="mensajeModalFooterGen" >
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
	<!-- END LOADING-->
	@include('templates.footer') 
	@include('sujnocatcomentarios')
	<script>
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