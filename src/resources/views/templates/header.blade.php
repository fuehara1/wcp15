<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	@if (!preg_match(\Config::get('constants.app_regex') ,url("")))
	<meta name="robots" content="noindex, nofollow">
	<meta name="robots" content="index, noarchive">
	@endif
	<!-- CSRF Token -->
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<title>Correo Argentino | Empresas</title> <!-- Pymes por Empresas kb-132 -->
    <link rel="stylesheet" href="{{ url('/backend/css/font-awesome.min.css') }}" type="text/css" media="all" />
	<link rel="stylesheet" href="{{ url('/front/css/font-awesome.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ url('/css/styles.css') }}">
    <link rel="stylesheet" href="{{ url('/css/app.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ url('/css/custom.css') }}" type="text/css" media="all" />
	<link rel="stylesheet" href="{{ url('/inicio/css/footer.css') }}" type="text/css" media="all" />
	<!-- Include Bootstrap Datepicker -->
	<link rel="stylesheet" href="{{ asset('css/datepicker.min.css') }}" />
	<link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <!-- Header blade  -->
	<link rel="stylesheet" type="text/css" href="{{ url('css/bootstrap-arrow-buttons.css') }}">
	<script>
	var el_token = "<?php echo csrf_token() ?>";
	var la_url = "{{ url('/') }}";
	</script>
	<script src="{{ asset('js/jquery-3.2.1.min.js') }}"></script>
	<script type="text/javascript" src="{{ url('/js/processes.js') }}?v20200602"></script>
	<script type="text/javascript" src="{{ url('/js/validate.js') }}"></script>
	<link rel="shortcut icon" href="{{ url('/img/favicon.png') }}">

	@if (preg_match(\Config::get('constants.app_regex') ,url("")))
	@include('templates.google_analitycs')
	@include('templates.google_GTM_head')
	@endif
	{!! ReCaptcha::htmlScriptTagJsApi() !!}
	
	@php
		$emarsys_info = App\Http\Controllers\ParametroController::getParametro('EMARSYS_INFO');
	@endphp
	@if ($emarsys_info && $emarsys_info == 'SI')
	<script type="text/javascript">
		var ScarabQueue = ScarabQueue || [];
		(function(id) {
			if (document.getElementById(id)) return;
			var js = document.createElement('script');
			js.id = id;
			js.src = '//cdn.scarabresearch.com/js/101553EADBC16227/scarab-v2.js';
			var fs = document.getElementsByTagName('script')[0];
			fs.parentNode.insertBefore(js, fs);
		})('scarab-js-api');
		console.log(ScarabQueue)
	</script>
	@endif
</head>
