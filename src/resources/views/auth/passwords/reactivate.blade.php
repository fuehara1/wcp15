@extends('layouts.app')
@section('content')
<style>
.bodyApp{/*background:url(/front/images/fondot3.jpg) no-repeat center center fixed;background-size:cover;*/}
.20180729GC{}
</style>
<script src="{{ asset('js/usuarios/reactivate.js') }}"></script>
<div class="fondo-welcome">
<br>
<br>
<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading"><span class="fa fa-fw" style="font-size:3em;vertical-align:middle;color:#aaa"></span>Reactivar cuenta</div>
                <div class="panel-body">
					<div id="msgSuccess" class="alert alert-success" style="display:none;" ></div>
					<div id="msgWarning" class="alert alert-warning" style="display:none;" ></div>					
                    <form class="form-horizontal" role="form" method="POST" onsubmit="return false;" action="{{ url('/reactivar') }}" >
                        {{ csrf_field() }}
                        <input type="hidden" name="token" value="<?php if (isset($token)) echo $token; ?>">
                        <div class="form-group">
                            <label for="email" class="col-md-3 control-label">Correo electrónico</label>
                            <div class="col-md-7" >
                                <input id="email" type="email" tabindex="1" class="form-control" name="email" value="" required autofocus />
                            </div>
                        </div>
						
							
							
						<div class="form-group">
								<label class="col-md-3 control-label" ayuda="Tildá 'NO SOY ROBOT' para comprobar que sos humano..." for="g-recaptcha-response" >¿sos humano?</label>
								<div class="col-md-7 ">
									{!! ReCaptcha::htmlFormSnippet() !!}																							
								</div>
						</div>	
						
                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-4">
                                <button type="button" tabindex="3" class="btn btn-primary btnReact" onclick="reactivarUsuario();" >
                                    Reactivar cuenta
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<br><br>
</div>
<script>
var eltoken = "<?php echo csrf_token() ?>";
var url= "{{ url('/') }}";
jQuery(document).ready(function(){
	$.ajaxSetup({    
	headers: {'X-CSRF-TOKEN': eltoken}
	});
	document.getElementById("email").focus();
});
</script>
@endsection
