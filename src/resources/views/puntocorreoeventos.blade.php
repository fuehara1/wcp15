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


        <div style="min-height: 340px;margin-left:0px;">

            <div class="row">


                <div class="col col-sm-12" style="color:#152663;">



                    <div>

                        <div style="display: flex;flex-direction: column;justify-content: center"> <!-- DIV del titulo mas las burbujas -->

                            <div style="display:flex;width: 100%;justify-content: center;font-size: 26px;color:#2e6ea5">
                                <i id="titulo-punto-correo"><b>¡Convertí tu local en uno de nuestros Punto Paq.ar!</b></i>
                            </div>

                            <br/>
                            <br/>


                            <div style="color:#152663;display: flex; width: 100%;flex-direction: row; justify-content: center;">



                                <div>


                                    <div style="line-height: 1;text-align: center;letter-spacing: 0px;margin-left: 10px;margin-right: 10px">
                                        <img alt="" src="{{ url('/img/pc1.png') }}" style="width: 75%;height: 75%" >
                                        <br/><br/>
                                        <span style="font-size: 18px; font-weight: bold">
                                        + Tráfico <br/><br/>
                                        </span>
                                        <span  style="font-size: 14px;font-weight: bold;color:slategray">
                                        Generá mayor <br/>ingreso de gente en <br/>tu comercio
                                        </span>
                                    </div>

                                </div>

                                <div>
                                    <div style="line-height: 1;text-align: center;letter-spacing: 0px;margin-left: 10px;margin-right: 10px">
                                        <img alt="" src="{{ url('/img/pc2.png') }}" style="width: 75%;height: 75%">
                                        <br/><br/>
                                        <span style="font-size: 18px; font-weight: bold">
                                            + Ingresos <br/><br/>
                                        </span>

                                        <span  style="font-size: 14px;font-weight: bold;color:slategray">
                                        Obtené más <br/>ganancias sin costos <br/>adicionales
                                        </span>
                                    </div>

                                </div>


                                <div>

                                    <div style="line-height: 1;text-align: center;letter-spacing: 0px;margin-left: 10px;margin-right: 10px">
                                        <img alt="" src="{{ url('/img/pc3.png') }}" style="width: 75%;height: 75%">
                                        <br/><br/>
                                        <span style="font-size: 18px; font-weight: bold">
                                            + Visibilidad <br/><br/>
                                        </span>
                                        <span  style="font-size: 14px;font-weight: bold;color:slategray">
                                            Lográ mayor visibilidad <br/>en plataformas <br/>ecommerce
                                        </span>
                                    </div>

                                </div>



                            </div>

                        </div>


                        <div  id="form-punto-correo" style="display: block">
                            <div class="col-md-10 col-md-offset-1">
                                <div class="col col-sm-2"></div>
                                <div class="col col-sm-2">
                                    <br/><br/>

                                    <h4 class="menu">
                                        <a class="menu-accordion menu-1" href="javascript:verMas()" style="color: #2e6ea5; font-size: 15px;font-weight: bold" id="ver_mas_menos" >+ Ver más</a>
                                    </h4>




                                </div>
                            </div>
                        </div>





                    </div>





                </div>



            </div>




        </div>


    </div>
    <div id="te-ayudamos" style="display: none">
        <div id="form-te-ayudamos" style="display: flex; width: 100%;flex-direction: row;justify-content: center">

        <div style="text-align: left;width: 500px;" >
            <div style="background: #ffcf17;font-size:16px;padding: 10px 0px 10px 10px;">
                <p style="margin: 0;"><b>Nosotros te ayudamos con:</b></p>
            </div>
            <div>
                <ul style="line-height: 2;">
                    <li>Capacitación necesaria para la prestación del servicio.</li>
                    <li>Transporte para la entrega y retiro de los envíos.</li>
                    <li>Un kit usuario para el proceso operativo.</li>
                    <li>Comisión por cada paquete admitido/entregado.</li>
                    <li>Identificación con cartelería.</li>
                </ul>
            </div>
        </div>

        <div style="text-align: left;width: 500px;" >
            <div style="background: #ffcf17;font-size:16px;padding: 10px 0px 10px 10px;">
                <p style="margin: 0;"><b>Te pedimos que cuentes con:</b></p>
            </div>
            <div>
                <ul style="line-height: 2;">
                    <li>PC o Tablet con conexión a internet.</li>
                    <li>Espacio para guarda de envíos, mínimo 2 m2.</li>
                    <li>Atención extendida.</li>                    
                </ul>
            </div>
        </div>

    </div>
    </div>
    <div class="container" id="form-punto-correo" style="display: block">
        <div class="col-md-10 col-md-offset-1">

            <div class="panel panel-default">
                <div class="panel-heading">Registro de Puntos Correo <!-- <?php echo date('Y-m-d H:i:s'); /* add date kb-142 */ ?> --></div>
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
                            <input type="hidden" name="formEventos" value="PUNTO_CORREO">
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
                            <label for="name" class="col-md-4 control-label">CUIT</label>
                            <div class="col-md-6">
                                <input id="cuit" type="number" class="form-control" name="cuit" value="{{ old('cuit') }}" maxlength="30" required autofocus tabindex=2>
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
                        <div class="form-group{{ $errors->has('celular') ? ' has-error' : '' }}">
                            <label for="celular" class="col-md-4 control-label">Cod. Area</label>
                            <div class="col-sm-2">
                                <input title="" name="codigo_area_celular" id="codigo_area_celular" class="form-control ayudita" pattern="[0-9]{1,6}$" data-original-title="Código de área del teléfono de la empresa o persona" type="text" maxlength="4" required tabindex=4>
                            </div>
                            <label for="celular" class="col-md-1 control-label" style="padding-left:0px;">Tel&eacute;fono</label>
                            <div class="col-sm-3">
                                <input title="" name="celular" id="celular" class="form-control ayudita" pattern="[0-9]{1,10}$" data-original-title="Sólo el número de teléfono de la empresa o persona" type="text" maxlength="10" required tabindex=5>
                                @if ($errors->has('celular'))
                                    <span class="help-block">
                                    <strong>{{ $errors->first('celular') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('calle') ? ' has-error' : '' }}">
                            <label for="calle" class="col-md-4 control-label">Calle</label>
                            <div class="col-md-6">
                                <input id="calle" type="text" class="form-control" name="calle" maxlength="40" required tabindex=6 />
                                @if ($errors->has('calle'))
                                    <span class="help-block">
                                    <strong>{{ $errors->first('calle') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('altura') ? ' has-error' : '' }}">
                            <label for="altura" class="col-md-4 control-label">Altura</label>
                            <div class="col-md-6">
                                <input id="altura" type="text" class="form-control" name="altura" maxlength="40" required tabindex=6 />
                                @if ($errors->has('altura'))
                                    <span class="help-block">
                                    <strong>{{ $errors->first('altura') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>


                        <div class="form-group{{ $errors->has('localidad') ? ' has-error' : '' }}">
                            <label for="localidad" class="col-md-4 control-label">Localidad</label>
                            <div class="col-md-6">
                                <input id="localidad" type="text" class="form-control" name="localidad" maxlength="40" required tabindex=6 />
                                @if ($errors->has('localidad'))
                                    <span class="help-block">
                                    <strong>{{ $errors->first('localidad') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="provincia" class="col-md-4 control-label">Provincia</label>
                            <div class="col-md-6">
                                <select  class="form-control" name="provincia" id="provincia"  class="form-control">
                                    <option value="" selected="selected">Seleccionar...</option>
                                    @foreach ($provincias as $provincia)
                                        <option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>


                        <div class="form-group group-ejecutivo-comercial d-none" >
                            <label for="name" class="col-md-4 control-label">Nro de Ejecutivo</label>
                            <div class="col-md-6">
                                <input id="ejecutivo-comercial" type="ejecutivo-comercial" class="form-control ejecutivo-comercial" name="ejecutivo_comercial" maxlength="10"  />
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

        $(".group-ejecutivo-comercial").hide();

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

        $( ".donde-nos-conociste" ).change(function() {
            if($(this).val() == 6 ){
                $(".group-ejecutivo-comercial").show();
                $('.ejecutivo-comercial').prop('required',true);
            }else{
                $(".group-ejecutivo-comercial").hide();
                $('.ejecutivo-comercial').prop('required',false);
            }


        });


    });

    function verMas(){

        if (document.getElementById("te-ayudamos").style.display == 'block'){

            document.getElementById("te-ayudamos").style.display = 'none';

            document.getElementById("ver_mas_menos").innerText = '+ Ver más';

            return;
        }

        if (document.getElementById("te-ayudamos").style.display == 'none'){

            document.getElementById("te-ayudamos").style.display = 'block';

            document.getElementById("ver_mas_menos").innerText = '+ Ver menos';

            return;
        }

    }



</script>
<!-- END LOADING-->
@include('templates.footer')
@include('sujnocatcomentarios')
</body>
</html>