@extends('layouts.app_correo') 

@section('content')
<style>
#page-wrapper{
    margin: 0 auto;
    width: 90%;


}
.cke_chrome{
	border-radius:3px;
}

.emoji{
	color: #254888;
}
</style>

<link rel="stylesheet" href="{{ url('/inicio/assets/web/assets/mobirise-icons/mobirise-icons.css') }}">
<link rel="stylesheet" href="{{ url('/css/bootstrap-select.css') }}">

<script src="{{ url('/js/bootstrap-select.js') }}" defer></script>

<script>
window.selecciona = true;
	$('document').ready(function(){
		
		


	});

	function cargarNovedad(){
		$('#texcuerpo').html($('#selnovedades option:selected').attr('novedad'));
	}
	
	

function copiarTextoPortapapeles(text) {
  var textArea = document.createElement("textarea");

  textArea.style.position = 'fixed';
  textArea.style.top = 0;
  textArea.style.left = 0;

  textArea.style.width = '2em';
  textArea.style.height = '2em';

  textArea.style.padding = 0;

  textArea.style.border = 'none';
  textArea.style.outline = 'none';
  textArea.style.boxShadow = 'none';

  textArea.style.background = 'transparent';


  textArea.value = text;

  document.body.appendChild(textArea);

  textArea.select();

  try {
    var successful = document.execCommand('copy');
    /* msg('selección copiada al portapapeles');*/
  } catch (err) {
    /*msg('no se pudo copiar');*/
  }

  //document.body.removeChild(textArea);
}



</script>


	<!--script src="/js/ckeditor.js"></script>
	<script src="/js/editor.js"></script>
	<link rel="stylesheet" href="/css/editor.css">
	<link rel="stylesheet" href="/css/neo.css"-->
@permission('settings')
<div class="">
    <div class="row">
		<div >
			<h1 class="page-header"><!--span class="fa fa-bell-o fa-fw" style="font-size:2em;vertical-align:middle;color:#aaa"></span-->Notificaciones en la home</h1>
		</div>
    </div>
    <div class="row">
	<br>
        <div class="col-md-12 ">        

			<div class="panel panel-default">

				<div class="panel-body">
			
			
				@if ($mensaje)
						<DIV class="alert alert-info  ?>">
							{{ $mensaje }}
						</DIV>
				@endif	


					<form  method="post" action="/guardarnovedad"  id="frmnovedad" >
						{{ csrf_field() }}



						<div class="row">
							<div class="col-sm-9" style="margin-bottom:54px;">
								<label for="selnovedades" class="col-sm-12 label-control">Seleccioná "Nueva" o  la notificación que vas a editar</label>
							<!--div style="resize:both; overflow:auto;max-width: 100%;"-->
								<select class="form-control selectpicker"   id="selnovedades"  name="idnovedad"   style='/*font-family:"Lucida Console", Monaco, monospace  ;*/  width:auto; min-width: 100% '  data-live-search="true" onchange="cargarNovedad()">
									<option data-content="<span style='background-color:#254888; color:white;'><b>Nueva notificación</b><hr></span>" >--nueva</option>
									@foreach ($novedades as $novedad)
									 <?php var_dump($novedad); echo "*****". $novedad->cuerpo ."****"; ?>
										<?php $fecha = ($novedad->fecha ? " ". date('d/n/Y H:i:s', strtotime($novedad->fecha )) ."&nbsp;&nbsp" : "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"); ?>
										<option novedad="<?php echo $novedad->cuerpo; ?>" data-content="<b>Fecha:</b> <?php echo $fecha; ?><br><b>Cuerpo:</b> <?php echo substr($novedad->cuerpo,0,50) . '...<hr>'; ?>" ><?php echo $novedad->id; ?></option>
									@endforeach
								
								</select>
							<!--/div-->
							</div>
							<!--div id="divayuda" style="visibility:hidden; font-size:0.7em;color:#777;line-height:normal;"><div id="divcontenido">Para seleccionar rangos: hacer click en el primer email y luego con la tecla SHIFT (↑) presionada hacer click en el último.  Para selecciones múltiples mantener la tecla CTRL mientras se hace click con el mouse.  Para copiar la lista al portapapeles y poder trabajarla en alguna aplicación de ofimática, realizar una selección y luego hacer click sobre el botón [copiar]</div></div-->
						</div>
						<div class="row" style="margin-bottom:20px;margin-top:20px;">
							<div class="col-sm-9">
								<label for="texcuerpo" class="col-sm-12 label-control">Cuerpo de la notificación</label>
									<button class="btn btn-default btn-xs" type="button" onclick="if (document.getElementById('divemoji').style.display =='none') document.getElementById('divemoji').style.display='block'; else document.getElementById('divemoji').style.display='none';" STYLE="/*float:right;*/ font-size:0.75em;" title="Emojis seguros para uso en notificaciones"><span class="fa fa-btn fa-smile-o"></span></button>
									<div style="display:none; background-color : #FFFEDF;" id="divemoji" >
										<p>
											<span id="emoji_si">✉☁☀ ■ □ ▢ ▣ ▤ ▥ ▦ ▧ ▨ ▩ ▪ ▫ ▬ ▭ ▮ ▯ ▰ ▱ ▲ △ ▴ ▵ ▶ ▷ ▸ ▹ ► ▻ ▼ ▽ ▾ ▿ ◀ ◁ ◂ ◃ ◄ ◅ ◆ ◇ ◈ ◉ ◊ ○ ◌ ◍ ◎ ● ◐ ◑ ◒ ◓ ◔ ◕ ◖ ◗ ◘ ◙ ◚ ◛ ◜ ◝ ◞ ◟ ◠ ◡ ◢ ◣ ◤ ◥ ◦ ◧ ◨ ◩ ◪ ◫ ◬ ◭ ◮ ◯ ✁ ✂ ✃ ✄ ✆ ✇ ✈ ✌ ✍ ✎ ✏ ✐ ✑ ✒ ✓ ✔ ✕ ✖ ✗ ✘ ✙ ✚ ✛ ✜ ✝ ✞ ✟ ✠ ✡ ✢ ✣ ✤ ✥ ✦ ✧ ✩ ✪ ✫ ✬ ✭ ✮ ✯ ✰ ✱ ✲ ✿ ✳ ✴ ✵ ✶ ✷ ✸ ✹ ✺ ✻ ✼ ✽ ✾ ❀ ❁ ❂ ❃ ❄ ❅ ❆ ❇ ❈ ❉ ❊ ❋ ❍ ❏ ❐ ❑ ❒ ❖ ❘ ❙ ❚ ❛ ❜ ❝ ❞ ❡ ❢ ❣ ❤ ❥ ❦ ❧ ❶ ❷ ❸ ❹ ❺ ❻ ❼ ❽ ❾ ❿ ➀ ➁ ➂ ➃ ➄ ➅ ➆ ➇ ➈ ➉ ➊ ➋ ➌ ➍ ➎ ➏ ➐ ➑ ➒ ➓ ➘ ➙ ➚ ➛ ➜ ➝ ➞ ➟ ➠ ➡ ➢ ➣ ➤ ➥ ➦ ➧ ➨ ➩ ➪ ➫ ➬ ➭ ➮ ➯ ➲ ➳ ➴ ➵ ➶ ➷ ➸ ➹ ➺ ➻ ➼ ➽ ➾ ☂ ☃ ☄ ★ ☆ ☇ ☈ ☉ ☊ ☋ ☌ ☍ ☎ ☏ ☐ ☑ ☒ ☓ ☖ ☗ ☚ ☛ ☜ ☝ ☞ ☟ ☠ ☡ ☢ ☣ ☤ ☥ ☦ ☧ ☨ ☩ ☪ ☫ ☬ ☭ ☮ ☯ ☰ ☱ ☲ ☳ ☴ ☵ ☶ ☷ ☸ ☹ ☺ ☻ ☼ ☽ ☾ ☿ ♀ ♁  ♂ ♃ ♄ ♅ ♆ ♇ ♈ ♉ ♊ ♋ ♌ ♍ ♎ ♏ ♐ ♑ ♒ ♓ ♔ ♕ ♖ ♗ ♘ ♙ ♚ ♛ ♜ ♝ ♞ ♟ ♠ ♡ ♢ ♣ ♤ ♥ ♦ ♧ ♨ ♩ ♪ ♫ ♬ ♭ ♮ ♯ </span>
											<span style='background-color:#E4E3CF'>(Menos compatibles: <span id="emoji_no">⚽🏆🏈🏃🏊🎪🎭🎾🎯🎮🎲🎧🎸🎹🎓🎥😊😂💡🐻🍔🎂🎈🎁🚙🚌🚲👩</span> )</span> 
										</P>
									</div>
									<textarea id="texcuerpo" name="cuerpo" class="form-control" cols=30 rows=6></textarea>
							</div>
						</div>
						<!-- div class="row " style="margin-bottom:20px;">
							<div class="col-sm-12">
								<label for="texthtml" class="col-sm-12 label-control">Contenido &reg;Word, texto plano o fuente HTML</label>
								<div class="col-sm-12">
									<div style="text-align:right;margin-top:-20px;">
										<button type="button" onclick="insertar_desuscripcion()" class="btn btn-default btn-xs" title="Insertar texto y link de desuscripción"><span class="fa fa-btn fa-user-times"></span></button>
										<button type="button" onclick="insertar_email()" class="btn btn-default btn-xs" title="Insertar máscara para ser reemplazada por el email del destinatario cuando se realice el envío del newsletter"><!--span class="fa fa-btn fa-envelope"></span--></button>									
									</div>
									<textarea id="editor" name="editor" class="form-control" cols=30 rows=6></textarea>
									<input type="hidden" value="" name="html" id="html">
								</div>

							</div>
						</div-->
						<!-- div class="row">
							<div class="col-sm-7">
								<label for="inpadjunto" class="col-sm-12 label-control">Archivo adjunto (PDF/jpg/png/docx) hasta 2Mb.</label>
								<div class="col-sm-4">
									<input type="file" name="adjunto" id="inpadjunto" class="btn btn-danger">
								</div>
							</div>
						</DIV-->
						<div class="row" style="margin-top:20px;">
							<div class="col-sm-7">
								<button type="button" onclick="guardarNovedad()" id="btnguardar" class="btn btn-success"><!--i class="btn fa fa-btn fa-bullhorn"></i-->Cargar</button>
							
								<button type="button" onclick="eliminarNovedad()" id="btneliminar" class="btn btn-danger"><!--i class="btn fa fa-btn fa-remove"></i-->Eliminar</button>
							</div>
							<img src="/img/mail3.gif" style="height:32px; width:32px; vertical-align:top; display:none;" id="imgcargando">
						</div>
					</form>
				</div>	
								
					
			</div>
        </div>
    </div>
 </div>

@endpermission
<script>

	//convertir_a_link('emoji_si');
	
	function guardarNovedad(confirmado){
		if ($('#texcuerpo').val() == '') {
			alert2('Sin el texto del cuerpo no hay notificación para guardar');
			return false;
		}
		if (!confirmado && $('#selnovedades')[0].selectedIndex > 0){
			confirm2('Estás por modificar una notificación ¿estás segur@ de proceder?' ,'guardarNovedad(true);', undefined,{'lblTitle' :'Editar notificación' , 'lblAceptar' : '<i class="fa fa-fa-btn fa-edit fa-fw"></i>Editar' , 'lblCancelar':'<i class="fa fa-fa-btn fa-times-circle fa-fw"></i>Cancelar' })   
			return false;
		} 
		
		document.getElementById('imgcargando').display='inline';
		document.getElementById('frmnovedad').submit();
	
	}
	
	function eliminarNovedad(){
		if ($('#selnovedades')[0].selectedIndex <1){
			alert2('Debes tener seleccionada una notificación para poder eliminar');
			return false;
		}
		
		document.getElementById('imgcargando').display='inline';
		document.getElementById('frmnovedad').action='/eliminarnovedad';
		document.getElementById('frmnovedad').submit();
	}
	
	
	function convertir_a_link(id){
		texto = $('#' + id).html();
		texto2=texto;
		for (i=0;i<= texto.length -1 ;i++){
			caracter = texto[i];
			if ( caracter != ' ' && caracter != '' ){
				x = texto.charCodeAt(i).toString(16);
				reemplazo = '<a href="#" ['+ x +'] class="emoji" >' + caracter + '</a>';
				texto2 = texto2.replace(caracter,reemplazo);
			}
		}
		$('#' + id).html(texto2);	
		
		$('.emoji').on('click',function(e){
						c = $(this).html();
						p = $('#texcuerpo')[0].selectionStart;
						l = $('#texcuerpo').val().length;
						$('#texcuerpo').val( $('#texcuerpo').val().substring(0,p) + c + $('#texcuerpo').val().substring(p,l) );
						$('#divemoji').css('display','none');
						$('#texcuerpo').focus();
						return false;
		});
	}
	
	
	convertir_a_link('emoji_si');
	
	
</script>



<?php echo $modals; ?>

@endsection



