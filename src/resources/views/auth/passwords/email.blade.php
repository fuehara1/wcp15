@extends('layouts.app')


@section('content')


<style>
.container{
	/*background:url(/front/images/fondot3.jpg) no-repeat center center fixed !important;
	background-size:cover !important;*/
}
.20180729GC{}
</style>



<div class="fondo-welcome">
<br>
<br>
	<div class="container" >
		<div class="row">
			<div class="col-md-8 col-md-offset-2">
				<div class="panel panel-default">
					<div class="panel-heading" style="font-size: 1.6em; color: #666;">
						<div style="text-align:center">
						¿Olvidaste tu contraseña?</div>
						<span style="font-size:0.7em;">
						Por favor ingres&aacute; tu correo electr&oacute;nico y te enviaremos un email para que puedas crear una contrase&ntilde;a nueva.
						</span>
					</div>
					<div class="panel-body">
						@if (isset($msg) && $msg != "")
							<div class="alert alert-success">
								{{ $msg }}
							</div>
						@endif

						<form class="form-horizontal" role="form" method="POST" action="{{ url('/sendforgotmail') }}">
							{{ csrf_field() }}

							<div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
								<label for="email" class="col-md-4 control-label">Correo electrónico</label>

								<div class="col-md-6">
									<input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required>

									@if ($errors->has('email'))
										<span class="help-block">
											<strong>{{ $errors->first('email') }}</strong>
										</span>
									@endif
								</div>
							</div>

							<div class="form-group">
								<div style="text-align:right" class="col-md-8 col-md-offset-2">
									<button type="submit" class="btn btn-primary">
										Enviar
									</button>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	<br>
<br>

</div>


@endsection
