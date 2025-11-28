@include('templates.header')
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
                <div class="col-sm-12">
				@permission('user_saldo_movimientos')
                <!-- div class="col-md-2 div-boton-izq" style="">
					<a class="btn" id="boton-recarga" href="{{ url('/saldo') }}">Recargá tu crédito <span class="glyphicon glyphicon-piggy-bank icono_grande animar-icono-bambolear"></span></a>
                </div -->
                @endpermission
				<!-- /.col-lg-12 -->
            </div>
			<div class="row">  
				<!-- /.row -->
				<div class="col-sm-12">
					<div class="row">
						<div class="col-lg-4 col-md-6">
							<div id="divc1" class="panel panel-primary panel-amarillo-4a">
								<div class="panel-heading" onclick="window.location.href='{{ url('/envio') }}#detalles'" style="cursor:pointer;">
									<div class="row">
										<div class="col-xs-3">
											<svg class="icono_svg icono-panel-dash"  style="    "><use xlink:href="#icono-mionca"></use></svg>
										</div>
										<div class="col-xs-9 text-right">
											<div class="huge" id="divpendientes"><?php echo $totalEnvios; ?></div>
											<div>Pendientes</div>  
										</div>
									</div>
								</div>
								@permission('envios')
								<a href="{{ url('/envio') }}#detalles">
									<div class="panel-footer">							
										<span class="pull-left">Ver detalle</span>
										<span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>						
										<div class="clearfix"></div>
									</div>
								</a>
								@endpermission
							</div>
						</div>
						<div class="col-lg-4 col-md-6">
							<div id="divc3" class="panel panel-azul-4a">
								<div class="panel-heading" @permission('user_saldo_movimientos')  onclick="window.location.href='{{ url('/listadocomprobantes') }}'" style="cursor:pointer;" @endpermission  >
									<div class="row">
										<div class="col-xs-3">
											<svg class="icono_svg icono-panel-dash"  style="font-size: 8em; margin-top: 0px;    "><use xlink:href="#icono-comprobante"></use></svg>
										</div>
										<div class="col-xs-9 text-right">
											<div class="huge" id="divcomprobante">0</div>
											<div>Comprobantes</div>
										</div>
									</div>
								</div>
								@permission('envios')
								<a @permission('user_saldo_movimientos') href="javascript:void(0);" onclick="window.location.href='{{ url('/listadocomprobantes') }}'" @endpermission >
									<div class="panel-footer">
									   @permission('user_saldo_movimientos') 
										<span class="pull-left">Consultar por rango de fechas</span>
										<span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
										@else
											<span class="pull-left">&nbsp;</span>
											<span class="pull-right">&nbsp;</span>
										@endpermission 
										<div class="clearfix"></div>
									</div>
								</a>						
								@endpermission
							</div>
						</div>
						<div class="col-lg-4 col-md-6">
							<div id="divc4" class="panel panel-verde-4a">
								<div class="panel-heading panel-heading-saldo"  @permission('user_saldo_movimientos')  onclick="window.location.href='{{ url('/saldomovimientos') }}'" style="cursor:pointer;" @endpermission  >
									<div class="row">
										<div class="col-xs-3">
											<svg class="icono_svg icono-panel-dash"  style=" font-size: 8em;margin-top: -11px;  "><use xlink:href="#icono-peso"></use></svg>
										</div>
										<div class="col-xs-9 text-right">
											<div class="huge dvSaldoMonto" id="divsaldo" style="word-wrap:break-word;">0<?php //echo $montoSaldo; ?></div>
											<div>Saldo</div>
										</div>
									</div>
								</div>
								<a @permission('user_saldo_movimientos') href="javascript:void(0);" onclick="window.location.href='{{ url('/saldomovimientos') }}'" @endpermission >
									<div class="panel-footer">
									@permission('user_saldo_movimientos') 
										<span class="pull-left">Ver detalle</span>
										<span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
										@else
										<span class="pull-left">&nbsp;</span>
										<span class="pull-right">&nbsp;</span>	
									@endpermission 	
										<div class="clearfix"></div>
									</div>
								</a>						
							</div>
						</div>
					</div>
					<!-- /.row -->
					<div class="row">
						<div class="col-lg-12">
							
							<!-- SECTOR DE ENVIOS -->
							@include('envio.dashboard')
							<!-- END SECTOR DE ENVIOS -->
						</div>
						<!-- /.col-lg-12 -->
					</div>
					<!-- /.col-lg-4 -->
				</div>
				<!-- /#page-wrapper -->
			</div>
		</div>
	</div>
	<!-- MODALS GENERICOS -->
	<div class="modal " id="myModalGenerico" role="dialog" data-backdrop="static" >
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
				  <button type="button" class="close" data-dismiss="modal">&times;</button>
				  <h4 class="modal-title" id="mensajeModalTitleGen" >Mensaje</h4>
				</div>
				<div class="modal-body" id="mensajeModalBodyGen" >
				</div>
				<div class="modal-footer" id="mensajeModalFooterGen" >
				  <button type="button" class="btn btn-default" data-dismiss="modal">Aceptar</button>
				</div>
			</div>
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

function showWarningAfip(){
	/* alert2($("#dvsujetonocat").html(),"consultar();"); kb-132 */
}
var catfiscalafip = "<?php echo $CATEGORIAFISCAL; ?>";
$(document).ready(function(){
	
	if (myTrim(catfiscalafip) == "07"){
		showWarningAfip();
	}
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
	
	$('#lidashboardlink').addClass('active');
	unloading();
	
	isBannerPickup(); // add 20191021
	//DEPRECADO 140218 cargarMetricas();
});
function cargarMetricas(){
	$.ajax({
		type:'GET',
		url: '{{ url('/metricas') }}',
		success: function(r){
			//debugger;
			if (r != undefined){
				$('#divmetricas').html(r);
				activarGrafos();
				
			} else {
				$('#divmetricas').html('Ocurrió un error al procesar tus estadísticas, por favor <a href="JavaScrtip:void(0)" onclick="cargarMetricas">recargá desde aquí</a> las mismas. Gracias');
			}
		},
		error: function(){
			$('#divmetricas').html('Ocurrió un error al procesar tus estadísticas, por favor <a href="JavaScrtip:void(0)" onclick="cargarMetricas">recargá desde aquí</a> las mismas. Gracias');
		}
			
	});
}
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

// 20191021 add fn..
function isBannerPickup() {

	var urlPrevious = "{{url()->previous()}}";
	urlPrevious 	= urlPrevious.split("/");
	var strLogin 	= urlPrevious[urlPrevious.length - 1];

	if ( strLogin == "login" ) {
		loadBannerEmergencia(); // add line kb-129
		// pickupAceptadas(); comment line kb-129
	}
}

// 20191021 add fn..
function pickupAceptadas() {

	var res = new Object();
	res.code = "";
	res.msg = "";
	res.isActive = "";
	
	loading();

	window.jQuery.ajax({
		type: "GET",
		url: la_url + '/novedades-pickup',
		dataType: 'json',
		success: function(result){
			unloading();
			
			if ( result == undefined ) {
				res.msg = "Ocurrio un problema, intentelo nuevamente.";
			} else {
				res.isActive 	= ( result.activo == "1" );
				res.msg 		= result.msg;	
				var isMsg		= ( res.msg == 'ACE' || res.msg == 'REG' );
				var loadBP		= ( isMsg && res.isActive );
				if( !loadBP  ) {
					loadBannerPickup();
				}				
			}
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			unloading();
		},
		dataFilter: function (data, type) { return data; }
	});
	
}

// 20191021 add fn..
function loadBannerPickup() {
	$('#myModalGenerico').hide();			
	setTimeout(function(){
		
		var close_m = '<button type="button" style="float:right;background:transparent;border:0px;color:white;" data-dismiss="modal" aria-label="Close" onclick="$(\'#myModalGenerico\').hide();"><span aria-hidden="true">&times;</span></button>';
		$('#myModalGenerico .modal-footer').css('border-top','0px').css("padding-top","25px");
		var html_1 = '<center><a href="admin/user" class="btn btn-success" style="width:200px;">ir a Mi Perfil</a></center>';			
		var html_2 = ''; //'<button type="button" class="btn btn-success" onclick="$(\'#myModalGenerico\').hide();">Aceptar</button>';
		$('#myModalGenerico .modal-footer').html(html_1 + html_2).css("background","transparent").css("color","transparent"); // add bg y color transparent kb-129
		$("#myModalGenerico .modal-header").html("<h2 style='text-align:center;margin:1px;'><b>¡Novedades!</b> "+close_m+"</h2>").css("background","#FFC300").css("color","#165396");		
		var msg_1 = "Ahora pasamos nosotros por tu domicilio a retirar tus ventas!";
		var msg_2 = "Hac&eacute; click y gestionalo desde Domicilios en Mi Perfil!";
		var body = '<div class="row">';
		body += '<div class="col col-sm-12 text-center">'+msg_1+'<br/><br/>'+msg_2+'</div>';
		body += '<div class="row">';
		body += '<div class="col col-sm-12 text-right"><svg class="icono_svg icono-panel-dash text-success" style="font-size:7em;"><use xlink:href="#icono-mionca-azul"></use></svg></div>';
		body += '</div>';			
		$('#myModalGenerico .modal-body').html('<div class="container-fluid">'+body+'</div>');			
		$('#myModalGenerico').show();
	}, 500); // change 3000 to 500 kb-129
} 

// add fn kb-129
function loadBannerEmergencia() {
	//$('#myModalGenerico').hide();
	setTimeout(function(){
		
		var close_m = '<button type="button" style="float:right;background:transparent;border:0px;color:#FFC300;font-size:14px;" data-dismiss="modal" aria-label="Close" onclick="$(\'#myModalGenerico\').hide();pickupAceptadas();">Cerrar <span aria-hidden="true" style="font-size:26px;">&times;</span></button>';
		$('#myModalGenerico .modal-footer').css('border-top','0px').css("padding-top","10px");
		var path_img_logo = "{{ asset('img/logo-correo-argentino-png.png') }}";
		var html_1 = '<img alt="" src="'+path_img_logo+'" class="site-logo image-style-none imgLogoCorreo1" style="border: 0; margin-top: 11px; margin-left: 18px;width:120px;" height="30">';			
		var html_2 = '#ArgentinaUnida';
		$('#myModalGenerico .modal-footer').html('<div class="row"><div class="col col-sm-6 text-center">' + html_1 + '</div><div class="col col-sm-6 text-right h4">' + html_2 + '</div>').css("background","#FFC300").css("color","#165396");
		$("#myModalGenerico .modal-header").html(""+close_m+"").css("background","transparent").css("color","#FFC300");
		var msg_1 = "<br/><div style='border-left:4px solid #FFC300;padding-left:8px;'>Debido a la Emergencia Sanitaria que atravesamos en estos días, hemos adoptado algunas medidas para cuidarte y cuidarnos:</div>";
		var guion  = "<span style='font-weight:bold;color:#FFC300;'>-</span> ";
		var msg_2 = guion + "Nuestras sucursales han reducido su atención.";
		var msg_3 = "Podés consultar por nuestro canal de atención vía correo electrónico  <a target='_blank' href='mailto:atcliente@correoargentino.com.ar' style='color:#6ebbfa;text-decoration:underline;'>atcliente@correoargentino.com.ar</a> sobre sucursales habilitadas y horarios.";
		var msg_4 = guion + "Extendimos los plazos de guarda de tus envíos para que tengas más tiempo para ir a retirarlo a nuestras sucursales.";
		var msg_5 = guion + "Si estás en Capital Federal o Gran Buenos Aires, podés habilitar el retiro a domicilio y nos encargamos de ir a buscarte los envíos que hayas ingresado. Vos #quedateencasa, tus ventas no.";
		var msg_6 = "Teniendo en cuenta nuestra realidad cambia día a día, te invitamos a que ante cualquier consulta no dejes de comunicarte con nosotros.";
		var body = '<div class="row">';
		body += '		<div class="col col-sm-12" style="color:#0064b4;">'+msg_1+'<br/><div class="p-4" style="padding-left:16px;color:#0064b4;">'+msg_2+msg_3+'<br/><br/>'+msg_4+'<br/><br/>'+msg_5+'<br/><br/>'+msg_6+'</div><br/><br/></div>';
		body += '	</div>';			
		$('#myModalGenerico .modal-body').html('<div class="container-fluid">'+body+'</div>');			
		$('#myModalGenerico').show();
	}, 3000);
}
</script>
@include('chatbot')
</body>
</html>

<?php 
    $var = "";

    if (!empty(session("popupup"))){
        $pickpus = session("popupup");

        foreach ($pickpus as $p ) {
            $fecha_user = new \Carbon\Carbon(Auth::user()['attributes']['created_at']);             
            
            $var = $p->Fec_Inicio;
            $var2 = substr($var,0,11);
            $var_nueva = new \Carbon\Carbon($var2);  

            if($fecha_user <= $var_nueva) break;
            
        }
    }    
?>

<script type="text/javascript">
    const pick ="<?php echo $var; ?>";
    fecha_user = "<? echo Auth::user()['attributes']['created_at'];?>";
    if(pick != ""){        
        if (fecha_user <= pick) {
            var url = "{{url('/')}}/message-home";         
            $(location).attr('href', url);
        }      
    }

</script>