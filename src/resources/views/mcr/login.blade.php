<!-- login -->

<!-- <div class='col-12 col-lg-5 centrarDiv'> -->
 
<form method="POST" action="{{ route('login') }}" id='formLogin' name='formLogin'>
	{{ csrf_field() }}
	<div class='text-white'>
		<div class='text-center my-3 pb-2'>
			<h3 style="text-shadow: 0px 3px 6px #0000004D;">Ingresá a tu cuenta</h3>
		</div>
		<div class='py-2'>
			<!-- <input type="text" class='form-control' id="email" name="email" placeholder='Correo electrónico' oninvalid="this.setCustomValidity(this.willValidate?'':'Completar este campo')" autocomplete="username"> -->
			<div class="input-group input-group-lg">
				<input id="email" type="text" class="form-control" name="email" value="{{ old('email') }}"
						maxlength="190"   placeholder="Correo electrónico" data-validation="onlyEmail"
				>
			</div>
		</div>
		<div class='py-1'>
			<!-- <input type="password" class='form-control'  id="password" name="password" placeholder='Contraseña'> -->
			<div class="input-group input-group-lg">
				<input id="password" type="password" class="form-control border-end-0" name="password" value="{{ old('password') }}"
						maxlength="20"   placeholder="Contrase&ntilde;a"
				>
				<span class="help-block">
					<strong></strong>
				</span>
				<button class="btn btn-outline-secondary btn-addon-password bi-eye-fill" type="button" id="btnPassword" name="btnPassword" style="background: #ffff;" onclick="ShowPassword('password')">
				</button>
			</div>
			<span class="d-none text-danger" id="mensajeError">*Campo obligatorio</span>
		</div>
		<div class='row text-end py-1'>
			<!-- <div class='col-5'>
				<input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
				<label class="form-check-label fs-correo-7 text-secondary" for="flexCheckDefault">Recordarme</label>
			</div> -->
			<div class='col-12 fs-correo-7 mt-1'>
				<a href="#" class="text-white gilroy-medium" style="font-size:14px;" data-bs-toggle="modal" data-bs-target="#resetPassword-modal">¿Olvidaste tu contraseña?</a><br>
				<!-- <a href="{{ route('password.request') }}" class=' text-decoration-none'>¿Olvidaste tu contraseña?</a> -->
			</div>
		</div>
		<!-- captcha -->
		@if (isset($mostrarCaptcha) && $mostrarCaptcha || session('mostrarCaptcha')  )
		<div class="form-group anchoAlert row">
			<label ayuda="Tildá 'NO SOY ROBOT' para comprobar que sos humano..." for="g-recaptcha-response" class="col-md-12 control-label text-decoration-none text-correo-semibold text-white">¿Sos humano? <span class="col-sm-6 text-correo-1 text-decoration-none text-white">Copiá el código que ves en la imagen.</span></label>
			<br>
			<div class="col-sm-6 py-2">
				<div  class="centrarDiv" data-sitekey="6LcRbC8UAAAAALNtm9qz1gn83lB5_MOLnuX4Mf-S">
					<?php

					echo \App\Http\Controllers\CaptchaController::iniciar();
						
					?>
				</div>
			</div>
			<div class="col-sm-6 py-2 align-self-center">
				<input id="captcha" type="text" class="form-control" name="captcha" value="" required    oninvalid="this.setCustomValidity(this.willValidate?'':'Completar este campo')" tabindex=3>
			</div>
		</div>
		@endif
		<!-- end captcha -->
		@if ( isset($force) || session('force'))
			<div class="form-group force">
				<div class="col-md-12">
					<input  id="force" type="hidden" class="form-control" name="force" value="1" >
				</div>
			</div>
		@endif
		<div class='col-12 m-2 text-center py-3'>
			<button type="submit" onclick="ValidacionLogin(event)" class='btn btn-correo-primary tamanioBtoIngresar'>Ingresar</button>
		</div>
		@if (session('warning'))
			<div class="alert alert-warning anchoAlert">
				{{ session('warning') }}
			</div>
		@endif
		@if (session('error'))
			<div class="alert alert-danger anchoAlert">
				{{ session('error') }}
			</div>
		@endif
		@if (session('mensajeerror'))
			<div class="alert alert-danger anchoAlert">
				{{ session('mensajeerror') }}
			</div>
		@endif
		@if (session('mensajeerrorModal'))
		<input type="hidden" id="reg-email-send" name="reg-email-send" value="{{session('mail')}}">


		<div class="modal fade rounded p-3" id="reset-modal-complete-cuenta" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tamanioModal" style="border-radius: 25px;background-color:#fafafa">
            <div class="modal-header justify-content-end border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body paddingModalBody" style="color: black;">
                <div class="row mb-3">
                    <div class="col-12 d-flex justify-content-center">
                        <h3 class="tituloModal" id="mensaje-reset-header">Validá tu cuenta</h3>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-12 d-flex justify-content-center contenidoModal">
                        <p id="mensaje-reset-content" class="text-center" style="font-size:15px">Te enviamos un correo electrónico a {{session('mail')}} para validar tu cuenta. Recordá revisar la carpeta de spam o correo no deseado.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 d-flex justify-content-center">
                        <span>¿Aún no lo has recibido?</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-0">
                <div class="row mb-2">
                    <div class="col">
                        <div class="form-group">
							<button id="btn-resend-email-verify" type="button" class="btn btn-correo-primary px-4 rounded-pill text-correo-1">
                                Reenviar correo
                                <span id="loading-spinner" class="loading-spinner-email spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
		@endif
		@if (session('mensajewarning'))
			<div class="alert alert-warning anchoAlert">
				{{ session('mensajewarning') }}
			</div>
		@endif
		@if (session('mensajeregistro'))
			<div class="alert alert-success anchoAlert">
				{{ session('mensajeregistro') }}
			</div>
		@endif
		@if (isset($mensajeregistro) && $mensajeregistro != "")
			<div class="alert alert-success anchoAlert">
				{{ $mensajeregistro }}
			</div>
		@endif
		@if (isset($mensajeerror) && $mensajeerror != "")
			<div class="alert alert-danger anchoAlert">
				{{ $mensajeerror }}
			</div>
		@endif
		@if (isset($mensajewarning) && $mensajewarning != "")
			<div class="alert alert-warning anchoAlert">
				{{ $mensajewarning }}
			</div>
		@endif
		<hr class="my-1">
		<div class='col-12 m-1 text-center py-1 pb-4' style="font-family:'Gilroy-Medium'; font-size:14px;">
			¿Aún no tenés cuenta?
			<a href="#" class=" text-white" data-bs-toggle="modal" data-bs-target="#register-modal">Registrarme</a>
		</div>
	</div>
</form>
	<script>
		sessionStorage.removeItem('scarabEmailSet');
		jQuery(document).ready(function(){
            $('#reset-modal-complete-cuenta').modal('show');

			limpiarMail($('#email'));
			let selfUrl = "{{ url('/') }}";
            initResend(selfUrl);
			    $("#loading-spinner").attr('hidden', true);

		});
		const initResend = (selfUrl) => {    
    $('#btn-resend-email-verify').click(function(e) {
        e.preventDefault();
        resendEmailVerify(selfUrl);
    });
}
const resendEmailVerify = (route) => {
    let token = $("input[name=_token]").val();
    let $btn = $('#btn-resend-email-verify');
    let d = '&userEmail=' + $('#reg-email-send').val();

    // show spinner
    $("#loading-spinner").attr('hidden', false);

    // disabled current btn
    $btn.attr("disabled", "disabled");
    $btn.find(".text").html("Enviando");

    $.ajax({
        url: route + '/registerReSendEmail',
        type: "POST",
        dataType: 'json',
        data: d,
        headers: {
            'x-csrf-token': token
        },
        success: function( data ) {
            // enabled current btn
            $btn.removeAttr("disabled");
            $btn.find(".text").html("Reenviar correo");

            // hide spinner
            $("#loading-spinner").attr('hidden', true);

            if(data.mensaje == 'NO_OK')
                console.log(data.errors);

        },
        error: function (res) {
            // enabled current btn
            $btn.removeAttr("disabled");
            $btn.find(".text").html("Reenviar correo");

            // hide spinner
            $("#loading-spinner").attr('hidden', true);

            console.log('Error:', res);
        }
    });
}
	</script>
	@include('mcr.reset_password')
<!-- </div> -->
