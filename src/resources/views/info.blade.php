@extends('layouts.app_correo')
@section('content')
<style>
#page-wrapper{margin-left: 0px !important;}
</style>
<div class="row" >
	<div style="text-align:center;min-height:435px;">
		<h1 class="page-header" style="border:0px;">&nbsp;</h1>
		<div style="margin:30px">
			{{session("view_info_msg")}}
			<br>
			<br>
			<br>
			<br>
			<button type="button" class="btn btn-success btn-md"  onclick="document.location.href='{{ url('/login') }}'">Iniciar sesión</button>
		</div>	
		<input type="hidden" value="ERROREXPIRE" />
	</div>
</div>
@endsection
