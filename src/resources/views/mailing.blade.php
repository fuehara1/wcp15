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

<script>
window.selecciona = true;
	$('document').ready(function(){
		/*$("select[multiple] option").mousedown(function(){
		   var $self = $(this);

		   if ($self.prop("selected"))
				$self.prop("selected", false);
		   else
				$self.prop("selected", true);

		   return true;
		});*/
		
		/*$('select[multiple] option').dblclick(function(){
			var $self = $(this);
			
			$('select[multiple] option').prop('selected',window.selecciona);

			window.selecciona = ! window.selecciona;
				
		});*/
		
		document.getElementById('btncopiar').addEventListener('click', function(event) {
		  /*copiarTextoPortapapeles('Bob');*/
			var t='';
			//alert(0);
			$('#selemails option:selected').each(function(i){
				t = t  + $(this).text() + " \r\n";
			});
			copiarTextoPortapapeles(t);
		});


	});
	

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

  document.body.removeChild(textArea);
}

function enviaremails(){
	

}


</script>


	<script src="/js/ckeditor.js"></script>
	<script src="/js/editor.js"></script>
	<link rel="stylesheet" href="/css/editor.css">
	<link rel="stylesheet" href="/css/neo.css">
@permission('settings')
<div class="">
    <div class="row">
		<div >
			<h1 class="page-header"><!--span class="fa fa-newspaper-o fa-fw" style="font-size:2em;vertical-align:middle;color:#aaa"></span-->Configuración de envío de newsletter</h1>
		</div>
    </div>
    <div class="row">
	<br>
        <div class="col-md-12 ">        

			<div class="panel panel-default">

				<div class="panel-body">
			
			
				@if ($mensaje)
					@if ($celiminados == '') 
						<DIV class="alert <?php echo (strpos($mensaje,'Error') === false ? 'alert-success' : 'alert-danger');  ?>">
							{{ $mensaje }}
							<br>
							Enviados: {{ $cenviados }} <br>
							Errores de envío: {{ $cerrores }} <br>
							Errores por direcciones mal formadas : {{ $cmalformados }}
						</DIV>
					@else
						<DIV class="alert alert-info  ?>">
							{{ $mensaje }}
						</DIV>
					@endif
				@endif	


					<form  enctype="multipart/form-data" method="post" action="/enviarmailing"  id="frmmailing" >
						{{ csrf_field() }}

						<div style="row">
							<label for="selemails" class="label-control">Inscripciones al newsletter</label>
							<div style="resize:both; overflow:auto;max-width: 100%;">
								<div>
									<button type="button" class="btn  btn-default btn-xs" id="btncopiar" style="position:absolute;right:90px;" title="copiar al portapapales los emails seleccionados"><span class="fa fa-copy"></span></button>
									<button type="button" class="btn  btn-default btn-xs" id="btneliminar" style="position:absolute;right:48px;" onclick="eliminar()" title="borrar definitivamente los emails seleccionados de la lista de newsletter"><span class="fa fa-eraser"></span></button>
								</div>
								<select onmouseover="document.getElementById('divayuda').style.visibility='visible'" onmouseout="document.getElementById('divayuda').style.visibility='hidden'" multiple id="selemails"  name="emails[]" size="20" class="form-control" style='font-family:"Lucida Console", Monaco, monospace  ;  width:auto; min-width: 100% ' >
									<option style="border-bottom:2px solid #555; background-color:#E3FFFD; " value="" > Inscripción &nbsp;| Newsletter &nbsp;| Email&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
									@foreach ($emails as $email)
										<?php $fechaalta = ($email->fechaalta ? " ". date('d/n/Y', strtotime($email->fechaalta )) ."&nbsp;&nbsp" : "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"); ?>
										<?php $fechaenvio = ($email->fechaenvio ? date('d/m/Y',strtotime($email->fechaenvio )) : "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" ); ?>
										<?php $usuario = ($email->name ? "&nbsp;&nbsp;&nbsp;(logueado como: {$email->name} {$email->lastname} )" : ''); ?>
										<option value="<?php echo $email->mail ; ?>"  style='font-family:"Lucida Console", Monaco, monospace; border-bottom: 1px solid #eee;' ><?php echo $fechaalta . " | " . $fechaenvio . "&nbsp; | " . $email->mail . $usuario ; ?></option>
									@endforeach
									
								</select>
							</div>
							<div id="divayuda" style="visibility:hidden; font-size:0.7em;color:#777;line-height:normal;"><div id="divcontenido">Para seleccionar rangos: hacer click en el primer email y luego con la tecla SHIFT (↑) presionada hacer click en el último.  Para selecciones múltiples mantener la tecla CTRL mientras se hace click con el mouse.  Para copiar la lista al portapapeles y poder trabajarla en alguna aplicación de ofimática, realizar una selección y luego hacer click sobre el botón [copiar]</div></div>
						</div>
						<div class="row" style="margin-bottom:20px;">
							<div class="col-sm-9">
								<label for="texasunto" class="col-sm-12 label-control">Asunto</label>
								<div class="col-sm-9">
									<div style="display:none; background-color : #FFFEDF;" id="divemoji" >
										<p>
											<span id="emoji_si">✉☁☀ ■ □ ▢ ▣ ▤ ▥ ▦ ▧ ▨ ▩ ▪ ▫ ▬ ▭ ▮ ▯ ▰ ▱ ▲ △ ▴ ▵ ▶ ▷ ▸ ▹ ► ▻ ▼ ▽ ▾ ▿ ◀ ◁ ◂ ◃ ◄ ◅ ◆ ◇ ◈ ◉ ◊ ○ ◌ ◍ ◎ ● ◐ ◑ ◒ ◓ ◔ ◕ ◖ ◗ ◘ ◙ ◚ ◛ ◜ ◝ ◞ ◟ ◠ ◡ ◢ ◣ ◤ ◥ ◦ ◧ ◨ ◩ ◪ ◫ ◬ ◭ ◮ ◯ ✁ ✂ ✃ ✄ ✆ ✇ ✈ ✌ ✍ ✎ ✏ ✐ ✑ ✒ ✓ ✔ ✕ ✖ ✗ ✘ ✙ ✚ ✛ ✜ ✝ ✞ ✟ ✠ ✡ ✢ ✣ ✤ ✥ ✦ ✧ ✩ ✪ ✫ ✬ ✭ ✮ ✯ ✰ ✱ ✲ ✿ ✳ ✴ ✵ ✶ ✷ ✸ ✹ ✺ ✻ ✼ ✽ ✾ ❀ ❁ ❂ ❃ ❄ ❅ ❆ ❇ ❈ ❉ ❊ ❋ ❍ ❏ ❐ ❑ ❒ ❖ ❘ ❙ ❚ ❛ ❜ ❝ ❞ ❡ ❢ ❣ ❤ ❥ ❦ ❧ ❶ ❷ ❸ ❹ ❺ ❻ ❼ ❽ ❾ ❿ ➀ ➁ ➂ ➃ ➄ ➅ ➆ ➇ ➈ ➉ ➊ ➋ ➌ ➍ ➎ ➏ ➐ ➑ ➒ ➓ ➘ ➙ ➚ ➛ ➜ ➝ ➞ ➟ ➠ ➡ ➢ ➣ ➤ ➥ ➦ ➧ ➨ ➩ ➪ ➫ ➬ ➭ ➮ ➯ ➲ ➳ ➴ ➵ ➶ ➷ ➸ ➹ ➺ ➻ ➼ ➽ ➾ ☂ ☃ ☄ ★ ☆ ☇ ☈ ☉ ☊ ☋ ☌ ☍ ☎ ☏ ☐ ☑ ☒ ☓ ☖ ☗ ☚ ☛ ☜ ☝ ☞ ☟ ☠ ☡ ☢ ☣ ☤ ☥ ☦ ☧ ☨ ☩ ☪ ☫ ☬ ☭ ☮ ☯ ☰ ☱ ☲ ☳ ☴ ☵ ☶ ☷ ☸ ☹ ☺ ☻ ☼ ☽ ☾ ☿ ♀ ♁  ♂ ♃ ♄ ♅ ♆ ♇ ♈ ♉ ♊ ♋ ♌ ♍ ♎ ♏ ♐ ♑ ♒ ♓ ♔ ♕ ♖ ♗ ♘ ♙ ♚ ♛ ♜ ♝ ♞ ♟ ♠ ♡ ♢ ♣ ♤ ♥ ♦ ♧ ♨ ♩ ♪ ♫ ♬ ♭ ♮ ♯ </span>
											<span style='background-color:#E4E3CF'>(No se ven en &reg;Outlook: <span id="emoji_no">⚽🏆🏈🏃🏊🎪🎭🎾🎯🎮🎲🎧🎸🎹🎓🎥😊😂💡🐻🍔🎂🎈🎁🚙🚌🚲👩</span> )</span> 
										</P>
									</div>
									<input type="text" id="texasunto" name="asunto" class="form-control">
								</div>
								<button class="btn btn-default btn-xs" type="button" onclick="if (document.getElementById('divemoji').style.display =='none') document.getElementById('divemoji').style.display='block'; else document.getElementById('divemoji').style.display='none';" STYLE="/*float:right;*/ font-size:0.75em;" title="Emojis seguros para uso en asunto"><span class="fa fa-btn fa-smile-o"></span></button>
							</div>
						</div>
						<div class="row " style="margin-bottom:20px;">
							<div class="col-sm-12">
								<label for="texthtml" class="col-sm-12 label-control">Contenido &reg;Word, texto plano o fuente HTML</label>
								<div class="col-sm-12">
									<div style="text-align:right;margin-top:-20px;">
										<button type="button" onclick="insertar_desuscripcion()" class="btn btn-default btn-xs" title="Insertar texto y link de desuscripción"><span class="fa fa-btn fa-user-times"></span></button>
										<button type="button" onclick="insertar_email()" class="btn btn-default btn-xs" title="Insertar máscara para ser reemplazada por el email del destinatario cuando se realice el envío del newsletter"><span class="fa fa-btn fa-envelope"></span></button>									
									</div>
									<textarea id="editor" name="editor" class="form-control" cols=30 rows=6></textarea>
									<!--button type="button" class="btn btn-default btn-sm" style="font-weight:bold"><span class="mbri-website-theme mbr-iconfont mbr-iconfont-btn" style="font-size:1.6em;vertical-align:middle;"></span>editor</button-->
									<input type="hidden" value="" name="html" id="html">
								</div>

							</div>
						</div>
						<div class="row">
							<div class="col-sm-7">
								<label for="inpadjunto" class="col-sm-12 label-control">Archivo adjunto (PDF/jpg/png/docx) hasta 2Mb.</label>
								<div class="col-sm-4">
									<input type="file" name="adjunto" id="inpadjunto" class="btn btn-danger">
								</div>
							</div>
						</DIV>
						<div class="row" style="margin-top:20px;">
							<div class="col-sm-7">
								<button type="button" onclick="enviaremails()" id="btnenviar" class="btn btn-success"><!--i class="btn fa fa-btn fa-bullhorn"></i-->Difundir newsletter <img src="/img/mail3.gif" style="height:32px; width:32px; vertical-align:top; display:none;" id="imgcargando"></button>
							</div>
						</div>
					</form>
				</div>	
								
					
			</div>
        </div>
    </div>
 </div>
</div>
@endpermission
<script>
	initEditor();
	
	var	t = '<br><br><br><br><br><br><br><hr><span style="color:#555; font-family:arial; font-size:10px;"> Si no querés volver a recibir nuestro newsletter hacé click en el siguiente link <a href="#@desuscribirme@#">Desuscribirme del newsletter CWP</a> </span>';

	function insertar_desuscripcion(){
		CKEDITOR.instances.editor.insertHtml(t);
	}
	
	function getUTF8Length(s) {
	  var len = 0;
	  for (var i = 0; i < s.length; i++) {
		var code = s.charCodeAt(i);
		if (code <= 0x7f) {
		  len += 1;
		} else if (code <= 0x7ff) {
		  len += 2;
		} else if (code >= 0xd800 && code <= 0xdfff) {
		  // Surrogate pair: These take 4 bytes in UTF-8 and 2 chars in UCS-2
		  // (Assume next char is the other [valid] half and just skip it)
		  len += 4; i++;
		} else if (code < 0xffff) {
		  len += 3;
		} else {
		  len += 4;
		}
	  }
	  return len;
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
						p = $('#texasunto')[0].selectionStart;
						l = $('#texasunto').val().length;
						$('#texasunto').val( $('#texasunto').val().substring(0,p) + c + $('#texasunto').val().substring(p,l) );
						$('#divemoji').css('display','none');
						$('#texasunto').focus();
						return false;
		});
	}
	
	function insertar_email(){
		t = '#@email@#';
		CKEDITOR.instances.editor.insertHtml(t);
	}

	CKEDITOR.config.filebrowserUploadUrl = '/ck_subirimagen?_token={{ csrf_token() }}';
	
	CKEDITOR.document.getById( 'editor' ).setHtml( t );
	
	function enviaremails(){
		document.getElementById('imgcargando').display='inline';
		if (document.getElementById('inpadjunto').value =='' && CKEDITOR.instances.editor.getData() =='') {
			alert('Debés ingresar por lo omenos alguno de los dos contenidos a enviar, Contenido y/o Adjunto');
			return false;
		}
		if ( document.getElementById('selemails').selectedIndex == -1) {
			alert('Debés seleccionar por lo menos un email al cual se le enviará la gacetilla');
			return false;
		}
		if ( document.getElementById('texasunto').value ==''){
			if (! confirm('No se ingresó ningún texto para "asunto", ¿continuar con el envío igualmente?')){
				return false;
			}
		}
		if ( document.getElementById('inpadjunto').value ==''){
			if (! confirm('No se seleccionó ningún archivo de newsletter, ¿Estás seguro de continuar con el envío?')){
				return false;
			}
		}
		
		setTimeout(function(){
				document.getElementById('html').value=CKEDITOR.instances.editor.getData();
				document.getElementById('frmmailing').submit();			
		},1000);
	}
	
	function eliminar(){
		if (document.getElementById('selemails').selectedIndex == -1) {
			alert('Debés seleccionar al menos un email de la lista para poder proceder con la eliminación');
			return false;
		}
		if (confirm('Estás a punto de eliminar definitivamente los emails seleccionados. ¿deseas continuar?')){
			document.getElementById('frmmailing').action = '/eliminarmailing'
			document.getElementById('frmmailing').submit();
		}
	}
	
	//$('.block-content').removeClass('content');
	
	convertir_a_link('emoji_si');
</script>



<?php echo $modals; ?>
@endsection

