@extends('mcr.menu_completo')
@section('contenido_pagina')

<style>
    #page-wrapper {
        margin-left: 0px !important;
    }
    .mensaje-error {
        font-size: 16px;
        color: #333;
    }
    .error-button {
        background-color: #ffc107;
        border: none;
        color: #000;
        padding: 12px 30px;
        font-size: 16px;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        font-weight: 500;
    }
    .error-button:hover {
        background-color: #e0a800;
        text-decoration: none;
    }
</style>

<div class="row" >
<div style="text-align: center; min-height: 435px; padding: 60px 20px;">
       <h2 class="page-header" style="margin-top: 75px; text-align: center; font-size: 50px;">Error 403</h2>
		
		<div class="mensaje-error" style="text-align: center;">
			Tu sesi&oacute;n expir&oacute; o no ten&eacute;s permisos para acceder a este recurso.
		</div>
		<br><br>
        <a href="{{ url('/') }}" class="error-button">Volver al inicio</a>
        <br><br><br>
		<input type="hidden" value="ERRORS403" />
	</div>	
</div>
@include('mcr.footer')
@endsection


