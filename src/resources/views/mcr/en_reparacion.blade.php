@extends('mcr.menu_completo')
@section('contenido_pagina')

<style>
#page-wrapper{margin-left: 0px !important;}
</style>
<div class="row" >
	<div style="text-align:center;min-height:435px;">
		<h2 class="page-header" style="margin-top: 75px; text-align: center; font-size: 50px;">En Reparación</h2>
		<div class="mensaje-error">
        <div class='row justify-content-center'>
            <div class='col-md-3 p-5  text-center'>
                <img src="{{ asset('/mcr/img/reparacion.png')  }}" style="height: 100px;">
            </div>

        </div>
		</div>
		<br>
		<br>
		<br>
		<input type="hidden" value="ERRORSES404" />
	</div>
	@include('mcr.footer')
</div>
@endsection
