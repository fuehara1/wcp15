<script>
	switch("{{ env('APP_ENV') }}") {
	  case 'local':
	    window.location.href = "https://wcpzd.correo.local/MiCorreo/public/";
	    break;
	  case 'test':
	    window.location.href = "https://wcpzt.correo.local/MiCorreo/public/";
	    break;
	  case 'prod':
	    window.location.href = "https://www.correoargentino.com.ar/MiCorreo/public/";
	}
</script>

@include('templates.header')
<style>
@media (min-width: 700px){
	#reactivar {
		margin-left: 86px;
	}
}

.btn-rayita-abajo{
	margin-top:15px;
	background-color: transparent !important;
	border-radius:unset !important;
}

.btn-rayita-abajo:hover {
	box-shadow: 0px 8px 0px 0px #254888;    
}


.pos-btn{
	min-width: 144px;
	text-align: right;
	position: absolute;
	right: 12px;
	bottom: 8px;
}    

.gradient-default{
	background: -moz-linear-gradient(left top, #fff, #c1c1c1c9); 
	background: -webkit-linear-gradient(left top, #fff, #c1c1c1c9); 
	background: linear-gradient(left top, #fff, #c1c1c1c9);
	background-color:transparent;
	background-image:url('/img/fondotranspgradiente.png');
	background-repeat:repeat;
	background-size:auto 480px;
}
</style>
<body>
@include('templates.google_GTM_body') 
 <!-- MODALS GENERICOS -->
  <div class="modal " id="myModalGenerico" role="dialog" data-backdrop="static" >
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title" id="mensajeModalTitleGen" >Mensajes</h4>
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
<div id="wrapper">
        <nav class="navbar navbar-default navbar-static-top *topbackimagen" style="border-top: solid 4px #152663;/*border-bottom: solid 4px #165394;*/background: #ffcf17; padding-bottom:4px;">
            @include('templates.nav_header')
        </nav>
    </div>
<!-- banner-->
<div class="fondo-welcome">	
	<br><br>
	@if (Auth::check())
				<style>
					.banner-text-agileinfo{
						opacity:0.8;
					}
				</style>
				{{-- INI --}}
	<div class="row" style="margin-left: 25px !important;margin-right: 25px !important;">
        <div class="col-md-12 " id="divmsg"  style="display:none">                     
			<div class="panel panel-default gradient-default">
                <div class="panel-body">
				@if (session('status'))
					<div class="alert alert-success">
						{{ session('status') }}
					</div>
				@endif
				@if (session('warning'))
					<div class="alert alert-warning">
						{{ session('warning') }}
					</div>
				@endif
				@if (session('error'))
					<div class="alert alert-error">
						{{ session('error') }}
					</div>
				@endif
				<div style="text-align: center;font-size: 2.3rem;color: #555;line-height: normal;">
						<div style="position: relative;/*! left: 60px; */font-size: 5em;opacity: .3;top: -50px;/*! margin: 0 auto; */margin-bottom: -100px;"><i class="fa fa-user "></i></div>
				<p>¡Te damos la bienvenida <span style="color:#333">{{ Auth::user()->name }}</span>!</p>
				<p>Desde aqu&iacute; podr&aacute;s imprimir la etiqueta de env&iacute;o necesaria para despachar tus pedidos</p>
				</div>
				<!--/label-->
				<br>
				<div class="dvMainOptionsContainer" >
					@permission('envios')
					<div class="dvLOptionsContainer" >
						¿Quer&eacute;s crear un nuevo envío?<br/><br/>
						<button class="btn btn-success"  type="button" onclick="window.location.href='ck_envio';" ><img src="{{ url('/img/cajitaenvio.gif') }}" style="width:30px !important">CREAR NUEVO PEDIDO</button>
					</div>
					@endrole
					<div class="dvROptionsContainer" >
						Seguimiento de tus operaciones<br/><br/>
						<button class=" btn btn-success" type="button" onclick="	cargando() ;" style="line-height:27px;"><i  class="fa fa-btn fa-mail-forward" style="font-size:1.4em;"></i> COMENZAR</button>
					</div>
				</div>
                </div>
            </div>
        </div>
	</div>							
	{{-- FIN --}}
	@else
			<div class="row loginHome"  style="margin-left: 25px !important;margin-right: 25px !important;">
				<div class="col-md-12" style="max-width: 650px;margin: 0 auto !important;float: none; display:none;" id="divmsg">
					<div class="panel panel-default gradient-default">
						<div class="panel-heading">Ingresá a tu cuenta</div>
						<div class="panel-body">
						@if (session('warning'))
							<div class="alert alert-warning">
								{{ session('warning') }}
							</div>
						@endif
						@if (session('error'))
							<div class="alert alert-danger">
								{{ session('error') }}
							</div>
						@endif
						@if (isset($mensajeregistro) && $mensajeregistro != "")
							<div class="alert alert-success">
								{{ $mensajeregistro }}
							</div>
						@endif
						@if (isset($mensajeerror) && $mensajeerror != "")
							<div class="alert alert-danger">
								{{ $mensajeerror }}
							</div>
						@endif
						@if (isset($mensajewarning) && $mensajewarning != "")
							<div class="alert alert-warning">
								{{ $mensajewarning }}
							</div>
						@endif
						<form class="form-horizontal" role="form" method="POST" action="{{ route('login') }}" >
							{{ csrf_field() }}
							<div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
								<label for="email" class="col-md-4 control-label">Correo electrónico</label>
								<div class="col-md-8">
									<input  id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required  oninvalid="this.setCustomValidity(this.willValidate?'':'Completar este campo')" tabindex=1>
									@if ($errors->has('email'))
										<span class="help-block">
											<strong>{{ $errors->first('email') }}</strong>
										</span>
									@endif
								</div>
							</div>
							<div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
								<label for="password" class="col-md-4 control-label">Contrase&ntilde;a</label>
								<div class="col-md-8">
									<input id="password" type="password" class="form-control" name="password" required  oninvalid="this.setCustomValidity(this.willValidate?'':'Completar este campo')" tabindex=2>
									@if ($errors->has('password'))
										<span class="help-block">
											<strong>{{ $errors->first('password') }}</strong>
										</span>
									@endif
								</div>
							</div>
						@if ( isset($force) )
							
							<div class="form-group force">
								<div class="col-md-8">
										<input  id="force" type="hidden" class="form-control" name="force" value="1" >
								</div> 
							</div>
						@endif
						
							@if (isset($mostrarCaptcha) && $mostrarCaptcha)
								<div class="form-group">
									<label ayuda="Tildá 'NO SOY ROBOT' para comprobar que sos humano..." for="g-recaptcha-response" class="col-md-4 control-label">¿sos humano?</label>
									<div class="col-md-8 ">
										<div  class="col-sm-6" data-sitekey="6LcRbC8UAAAAALNtm9qz1gn83lB5_MOLnuX4Mf-S">
<?php

	echo \App\Http\Controllers\CaptchaController::iniciar();
	
?>
										</div>
										<div class="col-sm-6">
											<span class="">Copiá el código que ves en la imagen.</span><br>
											<input id="captcha" type="text" class="form-control" name="captcha" value="" required    oninvalid="this.setCustomValidity(this.willValidate?'':'Completar este campo')" tabindex=3>
										</div>
									</div>
								</div>
							@endif

							<div class="form-group">
								<div class="col-md-5 col-md-offset-1">
									<a class="btn btn-link" href="{{ route('password.request') }}">
										Olvidé mi contrase&ntilde;a
									</a>
									<a class="btn btn-link" href="{{ url('/reactivate') }}">
										Reactivar cuenta
									</a>
								</div>
							
							<!--div class="form-group"-->
								<div class="col-md-5 pull-right" style="text-align:right;">
									<button type="submit" class="btn btn-primary" style="margin-top:24px;" title="Si ya tenés usuario y contraseña accedé desde aquí" tabindex=4>
										Ingresá
									</button>
								</div>
							<!--/div-->

							</div>
						</form>
						</div>
					</div>
				</div>
			</div>
    @endif
    <!--/div-->
  <br><br>  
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
<!-- /banner-->
    @include('templates.footer')
<!-- start-smooth-scrolling -->
        <script type="text/javascript" src="{{ url('/front/js/move-top.js') }}"></script>
        <script type="text/javascript" src="{{ url('/front/js/easing.js') }}"></script>
        <script type="text/javascript">
                $(document).ready(function() {
						$('#btn-hamburguesa').css('display','none');
						$('#divmsg').fadeIn('slow');
                        $(".scroll").click(function(event){		
										event.preventDefault();
										$('html,body').animate({scrollTop:$(this.hash).offset().top},1000);
						});
				});
				setTimeout(function (){
					{{--  /* Sh*t!!! no pone el foco sino é así !!! */ --}}
					$('#email').focus();
				}, 1000);
				function cargando(){
					loading3('<span style="font-size:18px;text-align:left !important;" >Cargando tu panel...</span>',"<img src='/img/cubitozoomgira.gif' style='width:65%;' />",undefined,'blink_text');
					irConAjax('/dashboard',undefined,'GET');
				}
        </script>
	<script type="text/javascript" src="/js/favicon_chrome.js"></script>
<!-- //start-smoth-scrolling -->
</body>
</html>
