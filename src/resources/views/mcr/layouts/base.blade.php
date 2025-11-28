<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="bg-correo-3">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Correo Argentino | Empresas</title> <!-- Pymes por Empresas kb-132 -->

    <link rel="stylesheet" href="{{ url('/css/bootstrap337/css/bootstrap.css') }}" type="text/css" media="all" />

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


    <link rel="stylesheet" href="{{ url('/css/bootstrap-mcr.css') }}">
    
    <script>
        var el_token = "<?php echo csrf_token() ?>";
        var la_url = "{{ url('/') }}";
    </script>
    <script src="{{ asset('js/jquery-3.2.1.min.js') }}"></script>
    <script type="text/javascript" src="{{ url('/js/processes.js') }}?v20200602"></script>
    <script type="text/javascript" src="{{ url('/js/validate.js') }}"></script>
    <link rel="shortcut icon" href="{{ url('/img/favicon.png') }}">

    <script type="text/javascript" src="{{ url('/css/bootstrap337/js/bootstrap.min.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('/mcr/bootstrap-icons/font/bootstrap-icons.css') }}">
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/bootstrap-datepicker.min.js') }}"></script>
    <script type="text/javascript" src="{{ url('/js/jquery.mask.js') }}"></script>


    @include('templates.google_analitycs')
    @include('templates.google_GTM_head')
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
</head>
<body>
@yield('body')
@yield('js')
<script type="text/javascript">
    $('.btn-collapse').click(function(e){
        var $this = $(this)
        var i = $this.attr('data-target');

        if ($(i).hasClass('in')) {
            $(i).removeClass('in');
            e.stopPropagation()
        }
    })
</script>

</body>
</html>
