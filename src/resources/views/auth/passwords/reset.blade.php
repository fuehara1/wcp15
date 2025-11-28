{{--@extends('layouts.app_correo')--}}
{{--@section('content')--}}

@extends('mcr.menu_completo')

@section('contenido_pagina')
<style>
.bodyApp{background:url(/front/images/fondot3.jpg) no-repeat center center fixed;background-size:cover;}
</style>
<div class="container">
    <div class="row" style="min-height:447px;">
        <div class="col-md-4 offset-md-4">
            <div class="panel panel-default paneldefaultminH" style="margin-top:25px !important;" >
                <div class="panel-heading" style="padding-left:0px;" >
					<span class="fa fa-fw" style="font-size:3em;vertical-align:middle;color:#aaa"></span>
					<h3 id="spleyendaform" ></h3>
				</div>
                <div class="panel-body">
                    @if (isset($msg) && $msg != "")
                        <div class="alert alert-warning">
                            {{ $msg }}
                        </div>
                    @endif
                    <form class="form-horizontal" role="form" method="POST" action="{{ url('/resetforgotmail') }}">
                        {{ csrf_field() }}
                        <input type="hidden" name="token" value="<?php if (isset($token)) echo $token; ?>">
                        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                            <label for="email" class="col-md-6 control-label pt-2">Correo electrónico</label>
                            <div class="col-md-6 input-group">
                                <input id="email" type="email" class="form-control" name="email" <?php if (isset($email)) echo "readonly"; ?> value="<?php if (isset($email)) echo $email; ?>" required autofocus>

                                @if ($errors->has('email'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                            <label for="password" class="col-md-6 control-label pt-2">Contrase&ntilde;a</label>
                            <div class="col-md-6 input-group">

                                <input id="password" type="password" class="form-control border-end-0" name="password" maxlength="20" required  placeholder="Contrase&ntilde;a">
                                @if ($errors->has('password'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                                <button class="btn btn-outline-secondary btn-addon-password bi-eye-fill" type="button" id="password" style="background: #ffff;" onclick="ShowPassword('password')">
                                </button>
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
                            <label for="password-confirm" class="col-md-6 control-label pt-2">Confirmar contrase&ntilde;a</label>
                            <div class="col-md-6 input-group">
                            <input id="password_confirm" type="password" class="form-control border-end-0" name="password_confirmation" maxlength="20" required  placeholder="Confirmar contrase&ntilde;a">
                            @if ($errors->has('password_confirmation'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('password_confirmation') }}</strong>
                                </span>
                            @endif
                            <button class="btn btn-outline-secondary btn-addon-password bi-eye-fill" type="button" id="password_confirmation" style="background: #ffff;" onclick="ShowPassword('password_confirm')">
                            </button>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-7 offset-sm-5 py-3 text-right">
                                <button type="submit" class="btn-ne-s" id="btnsubmitreseteo" ></button>
                            </div>
                        </div>
						<input type="hidden" id="botonreseteo" name="botonreseteo" value="<?php if ( (isset($botonreseteo)) && ($botonreseteo != "") ) echo $botonreseteo; else echo "Reiniciar contrase&ntilde;a"; ?>" />
						<input type="hidden" id="leyendaform"  name="leyendaform"  value="<?php if ( (isset($leyendaform)) && ($leyendaform != "") ) echo $leyendaform; else echo "Reiniciar contrase&ntilde;a"; ?>" />
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@include('mcr.footer')
<script>
$(document).ready(function($){
	$('#btnsubmitreseteo').html($("#botonreseteo").val());
	$('#spleyendaform').html($("#leyendaform").val());
});
//V20180729GC
</script>
@endsection
