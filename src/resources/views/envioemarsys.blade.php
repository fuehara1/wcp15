<!DOCTYPE html>
<html>
    <head>
        <meta content="text/html; charset=UTF-8" http-equiv="content-type">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @if (!preg_match(\Config::get('constants.app_regex') ,url("")))
        <meta name="robots" content="noindex, nofollow">
        <meta name="robots" content="index, noarchive">
        @endif
        <meta name="description" content="">
        <title>MiCorreo | Envio Emarsys</title>
        <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}" type="image/x-icon">
        <!-- Global site tag (gtag.js) - Google Analytics -->
        @if (preg_match(\Config::get('constants.app_regex') ,url("")))
        @include('templates.google_analitycs')
        
        <!-- Google Tag Manager -->
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-5DJHRTT');
        </script>
        <!-- End Google Tag Manager -->
        @endif
    </head>
    <body>
        <div class="container">
            @if(isset($mensaje))
                @if($exito == true)
                    <p>Se gener&oacute; el archivo CSV correctamente</p>
                @else
                        {{ $mensaje }}
                @endif
            @endif
        </div>        
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    </body>
</html>