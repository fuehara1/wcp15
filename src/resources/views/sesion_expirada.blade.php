@extends('mcr.menu_completo')
@section('contenido_pagina')

<style>
#page-wrapper{margin-left: 0px !important;}
</style>

<div class="container-fluid">
	<div class="row" style="min-height: 100vh;">
		<div style="text-align:center;" class="mt-5 pt-2">
		<h2 class="page-header" style="margin-top: 75px; text-align: center; font-size: 50px;">Tu sesión ha expirado</h2>
		
		<div style="margin:30px mt-5 pt-5">
				<a href="{{route('inicio') }}" class="text-decoration-none"  style="font-size:1.3em;" >
				Por cuestiones de seguridad, pasado un tiempo sin uso, tu sesión expira. Por favor volvé a iniciar sesión. </a>
			
				<br>
				<br>
				<br>
				<button type="button" class="btn btn-correo-primary"  onclick="document.location.href='{{ route('inicio') }}'">Iniciar sesión</button>
			</div>	
			<input type="hidden" value="ERROREXPIRE" />
		</div>
	</div>
</div>


			@if (Auth::check())	
			 <!-- seccion bienvenido  -->
			@else
			 <!-- login  -->
			 <!-- register   -->
			@include('mcr.register')
			@endif


			@include('mcr.footer')
			@endsection
