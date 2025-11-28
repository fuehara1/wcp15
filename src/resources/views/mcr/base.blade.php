<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if (!preg_match(\Config::get('constants.app_regex') ,url("")))
    <meta name="robots" content="noindex, nofollow">
    <meta name="robots" content="index, noarchive">
    @endif
    <title>MiCorreo</title>
    <link rel="stylesheet" href="{{ asset('/mcr/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('/mcr/css/estilos.css') }}?v={{ filemtime(public_path('/mcr/css/estilos.css')) }}">
    <link rel="stylesheet" href="{{ asset('/mcr/bootstrap-icons/font/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('/mcr/css/sweetalert2.min.css') }}">
    <link rel="shortcut icon" href="{{ url('/img/favicon.png') }}">

    {{-- start MCR 1 libs --}}
    <link rel="stylesheet" href="{{ asset('css/datepicker.min.css') }}" />
    <link rel="stylesheet" href="{{ url('/backend/css/font-awesome.min.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ url('/front/css/font-awesome.css') }}" type="text/css" media="all" />
    {{-- end MCR 1 libs --}}

    {{-- debe cargarse ac� por compatibilidad del resto de libs   --}}
    <script src="{{ asset('/mcr/js/jquery-3.7.0.min.js') }}"></script>
    <script>
        var el_token = "<?php echo csrf_token() ?>";
        var la_url = "{{ url('/') }}";
    </script>
    

</head>
<body class="bg-correo-very-light-grey">

    {{-- start MCR 1 libs --}}
    <script type="text/javascript" src="{{ url('/js/processes.js') }}?v={{ filemtime(public_path('/js/processes.js')) }}"></script>
    <script type="text/javascript" src="{{ url('/js/validate.js') }}?v={{ filemtime(public_path('/js/validate.js')) }}"></script>
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
    <script src="{{ asset('js/bootstrap-datepicker.min.js') }}"></script>
    <script type="text/javascript" src="{{ url('/js/jquery.mask.js') }}"></script>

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
                var js = document.createElement('script'); js.id = id;
                js.src = '//cdn.scarabresearch.com/js/101553EADBC16227/scarab-v2.js';
                var fs = document.getElementsByTagName('script')[0];
                fs.parentNode.insertBefore(js, fs);
            })('scarab-js-api');
        </script>
    @endif
    {{-- end MCR 1 libs --}}

    @yield('body')
    <script src="{{ asset('/mcr/js/bootstrap.bundle.js') }}"></script>
    <script src="{{ asset('/mcr/js/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('/mcr/js/funciones.js') }}?v={{ filemtime(public_path('/mcr/js/funciones.js')) }}"></script>
    <script src="{{ asset('/mcr/js/funCla.js') }}?v={{ filemtime(public_path('/mcr/js/funCla.js')) }}"></script>
    @yield('js')
</body>

</html>
