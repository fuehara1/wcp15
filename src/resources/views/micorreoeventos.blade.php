@include('templates.header')
<script type="text/javascript" src="{{ url('/backend/js/frontend.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/register.css') }}" >
<script type="text/javascript" src="{{ asset('js/jquery.mask.js') }}"></script>
<script src="{{ asset('js/register.js') }}"></script>
<style>

    @media (max-width: 1030px) {
        #form-te-ayudamos {
            flex-wrap: wrap;
        }
    }

    @media (max-width: 760px) {
        #titulo-punto-correo {
            text-align: center;
            font-size: 18px;
        }
    }






</style>
<body style="background-color: #fff">

@include('templates.google_GTM_body')
@include('svgs')
<div id="wrapper">
    <nav class="navbar navbar-default navbar-static-top *topbackimagen"  style="border-top: solid 4px #152663;/*border-bottom: solid 4px #165394;*/ background: #ffcf17; padding-bottom:4px;" > <?php /* kb-155 */ ?>
        @include('templates.nav_header')
    </nav>
</div>
<br/>



<div class="row" style="background-color: #fff">

    <div class="col-md-10 col-md-offset-1" style="display: block">

        <div style="min-height: 200px;margin-left:0px;">

            <div class="row">

                <div class="col col-sm-12" style="color:#152663;">

                    <div>

                        <div style="display: flex;flex-direction: column;justify-content: center"> <!-- DIV del titulo mas las burbujas -->

                            <div style="display:flex;width: 100%;justify-content: center;font-size: 26px;color:#152663">
                                <i id="titulo-punto-correo"><b>Descubrí todo lo que la sucursal virtual MiCorreo tiene para tu ecommerce!</b></i>
                            </div>
                            <br/>
                            <br/>
                            <div style="color:#2e6ea5 !important; display: flex; width: 100%;flex-direction: row; justify-content: center; text-align: left; font-size: 18px;">
                                Por haber participado del evento, queremos ayudarte a potenciar tu negocio. Completá los siguientes datos para <br>
                                acceder a beneficios exclusivos.
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="container" id="form-punto-correo" style="display: block">
        <div class="col-md-10 col-md-offset-1">

            <div class="panel panel-default">
                <div class="panel-heading">Registro <!-- <?php echo date('Y-m-d H:i:s'); /* add date kb-142 */ ?> --></div>
                <div>
                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif
                    @if (session('warning'))
                        <div class="alert alert-warning">
                            {{ session('warning') }}
                        </div>
                    @endif
                    @if ( isset($mensajeerror) )
                        <div class="alert alert-warning">
                            {{ $mensajeerror }}
                        </div>
                    @endif

                    <form class="form-horizontal" role="form" method="POST" action="{{ url('/') }}/enviarmaileventos" onsubmit="return ValidaRegistro();" >
                        {{ csrf_field() }}
                        <div class="form-group">
                            <input type="hidden"  name="formEventos" value="MI_CORREO">
                        </div>
                        <div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">

                            <br/>
                            <label for="name" class="col-md-4 control-label">Razón Social / Nombre y Apellido</label>
                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" maxlength="30" required autofocus tabindex=1>
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                    <strong>{{ $errors->first('name') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('cuit') ? ' has-error' : '' }}">
                            <label for="name" class="col-md-4 control-label">CUIL/CUIT</label>
                            <div class="col-md-6">
                                <input id="cuit" type="text" class="form-control" name="cuit" value="{{ old('cuit') }}" maxlength="30" required autofocus tabindex=2>
                                @if ($errors->has('cuit'))
                                    <span class="help-block">
                                    <strong>{{ $errors->first('cuit') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                            <label for="email" class="col-md-4 control-label">Correo electr&oacute;nico</label>
                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" maxlength="190" required tabindex=3>
                                @if ($errors->has('email'))
                                    <span class="help-block">
                                    <strong>{{ $errors->first('email') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('numero_cliente') ? ' has-error' : '' }}" >
                            <label for="name" class="col-md-4 control-label">N° Cliente en MiCorreo</label>
                            <div class="col-md-6">
                                <input id="numero_cliente" type="text" class="form-control ejecutivo-comercial" name="numero_cliente" maxlength="10" tabindex=4 />
                            </div>
                        </div>

                        <div class="form-group">
                            <label ayuda="Tildá 'NO SOY ROBOT' para comprobar que sos humano..."  class="col-md-4 control-label">¿sos humano?</label>
                            <div class="col-md-6 ">
                                {!! ReCaptcha::htmlFormSnippet() !!}
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-10" style="text-align:right;">
                                <button type="submit" class="btn btn-primary" tabindex=10>
                                    Registrate
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>











</div>






<script>
    jQuery(document).ready(function(){

        var nombre = "<?php if (isset($nombre)) echo str_replace("'","",str_replace('"',"",$nombre)); ?>";
        var apellido = "<?php if (isset($apellido)) echo str_replace("'","",str_replace('"',"",$apellido)); ?>";
        var email = "<?php if (isset($email)) echo str_replace("'","",str_replace('"',"",$email)); ?>";
        var codigo_area_celular = "<?php if (isset($codigo_area_celular)) echo str_replace("'","",str_replace('"',"",$codigo_area_celular)); ?>";
        var celular = "<?php if (isset($celular)) echo str_replace("'","",str_replace('"',"",$celular)); ?>";
        var nombre2 = "<?php if ( (isset($request->name)) && ($request->name != "") ) echo str_replace("'","",str_replace('"',"",$request->name)); ?>";
        if (nombre2 != "") nombre = nombre2;


        $("#name").val(nombre);
        $("#apellido").val(apellido);
        $("#email").val(email);
        $("#codigo_area_celular").val(codigo_area_celular);
        $("#celular").val(celular);


    });





</script>
<!-- END LOADING-->
@include('templates.footer')
@include('sujnocatcomentarios')
</body>
</html>