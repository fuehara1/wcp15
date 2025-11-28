<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}">

<div class="col-md-12 col-md-offset-2">
    <!-- <div class="card-collapse">
        <div class="card-collapse-title pointer">
            <span class="">Formulario de contacto</span>
        </div>
        <div class="card-collapse">
            <div class="card-content"> -->
		<div class="panel panel-default text-center">
       
    

        <!-- <div class="carda-header fs-5 fw-semibold tituloForm" style="background-color: #eeeeee; border-radius: 5px 5px 0px 0px;"> -->
        <div class="carda-header fs-5 fw-semibold tituloForm" style="background-color: #ffffff;border:0">
                 Formulario de contacto
		</div>
 
        <!-- <div class="container" style="background-color: #fafafa; border: 0.5px solid #c3c3c3; padding: 25px;"> -->
        <div class="container" style="background-color: #ffffff; border: 0.5px solid #c3c3c3; padding: 25px;border:0">
			<center>
                <form id="contact-form" name="contact-form" action="{{ url('contactoIntegraciones/') }}" method="POST" onsubmit="return false">
			    	{{ csrf_field() }}

                    @include('common.errors')
                    @if (session('status'))
                        <!-- <div class="alert alert-success">
                            {{ session('status') }}
                        </div> -->

                        <div class="modal fade rounded p-3" id="miModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content tamanioModal" style="border-radius: 25px;background-color:#fafafa; min-height:0;">
                            <div class="modal-header justify-content-end border-0">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body paddingModalBody" style="color: black; padding: 40px 44px;">
                                <div class="row mb-3">
                                    <div class="col-12 d-flex justify-content-center">
                                        <h3 class="tituloModalContacto" id="mensaje-reset-header">¡Formulario enviado!</h3>
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <div class="col-12 d-flex justify-content-center contenidoModal">
                                        <p id="mensajeContacto" class="text-center">Nuestros operadores recibieron la información. Te responderemos a la brevedad</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                    @endif
                    @if (session('warning'))
                        <div class="alert alert-warning">
                            {{ session('warning') }}
                        </div>
                    @endif

                    <!-- <div class="contact-container"> -->
                        <!-- <div class="form-body"> -->
                        <div class=" row">

                            <div class="offset-sm-2 col-sm-8 col-md-8 mb-2">                               										
                            <div class="form-group form-floating">
                                    <input type="text" class="form-control" name="razon_social" id="input-trade-name" placeholder="Razón social" maxlength="50" />
                                    <label   for="razon_social">Razón social</label>
                                    <span class="label-error" id="social-label" style="color:#dc3545; font-size: 11.5px;"></span>

                                </div>
                            </div>

                            <div class="offset-sm-2 col-sm-8 col-md-8 mb-2">                                										
                            <div class="form-group form-floating">
                                    <input type="text" class="form-control" name="nombre" id="input-full-name" maxlength="80" placeholder="Nombre y apellido" onkeypress="return permite(event, 'car')" required maxlength="50" />
                                    <label   for="tn">Nombre y apellido</label>
<span class="label-error" id="nombre-label" style="color:#dc3545; font-size: 11.5px;"></span>
                                </div>
                            </div>

                            <div class="offset-sm-2 col-sm-8 col-md-8 mb-2">                                										
                            <div class="form-group form-floating">
                                    <input type="text" name="cuit"
                                        id="input-cuit"
                                        class="form-control" maxlength="11" minlength="11" placeholder="CUIT / CUIL" required/>
                                        <label   for="cuit">CUIT / CUIL</label>
 <span class="label-error" id="cuit-label" style="color:#dc3545; font-size: 11.5px;"></span>
                                </div>
                            </div>

                            <div class="offset-sm-2 col-sm-8 col-md-8 mb-2">                                										
                            <div class="form-group form-floating">
                                    <input type="text" class="form-control" name="email" id="input-email" placeholder="Correo electrónico" required/>
                                    <label  for="tn">Correo electrónico</label>
 <span class="label-error" id="email-label" style="color:#dc3545; font-size: 11.5px;"></span>
                                </div>
                            </div>
                        
                            <!-- <div class="row forma-group justify-content-center">                            -->
                                <!-- <div class="col-md-3"> -->
                                <div class="col-sm-8 offset-sm-2">
                                    <div class="row">
                                    <div class="col-md-5 mb-2">                     
                                        <div class=" form-group form-floating ">
                                        <input type="text" class="form-control" name="cod_area" id="input-area-code" maxlength="4" minlength="2" placeholder="Cod. área" required/>
                                        <label   for="cod_area">Cod. área</label>
<span class="label-error" id="codArea-label" style="color:#dc3545; font-size: 11.5px;"></span>
                                        </div>                         
                                    </div>
                                <!-- <div class="col-md-4"> -->
                                    <div class="col-md-7 mb-2">     
                                        <div class=" form-group form-floating ">

                                        <input style="margin-bottom: 4px;" type="text" class="form-control" name="telefono" id="input-phone" maxlength="10" minlength="8" placeholder="Teléfono" required/>
                                        <label   for="telefono">Teléfono</label>
<span class="label-error" id="telefono-label" style="color:#dc3545; font-size: 11.5px;"></span>
                                        </div>
                                    </div>
                                    </div>
                                </div>

                                <div class="offset-sm-2 col-sm-8 col-md-8 mb-2">                                										
                        <div class="form-group form-floating ">
                                    <input type="text" class="form-control" name="sitio_web" id="input-url" placeholder="Sitio web"/>
                                    <label   for="tsitio_webn">Sitio web</label>
<span class="label-error" id="url-label" style="color:#dc3545;"></span>
                                </div>
                            </div>
                                                       
                   
                            <div class="col-md-12">
                            <div class="forma-group">

                                    <?php 
                                        $local = env('APP_ENV');

                                        if($local == "local"){
                                            $site_key = '6LewFMocAAAAAPg0KGupgdtEpU_uAVx7c83ZO4wl';
                                        }elseif ($local == "test") {
                                            $site_key = '6LeTGcocAAAAAEripc7PXf8Rz8I7nxuiRVEg_6yM';                                            
                                        }elseif ($local == "prod") {
                                            $site_key = '6LeKGsocAAAAAJTEs_AO3L0ljjGkrwgzraCLiEd9';                                
                                        }
                                    ?>
                                    
                                <div class="g-recaptcha col-12 col-sm-8" data-callback="recaptcha_callback" data-sitekey=<?php echo $site_key;?>></div>
                                </div>
                             </div>

                              
                            <div class="forma-group">
                                <div class="col-md-2">  
                                 <button class="btn btn-correo-primary"id="botonSudmit" onclick="validar()" disabled style="width: 124px; height: 44px;padding:0 !important; font-family:'Gilroy-Semibold'">Enviar</button>
                                </div>
                                </div>
                      <br><br>
                    </form></center>
                 </div>

                 <div style="padding: 60px;">
                 </div>      

            </div>
        </div>

<script>

     $(document).ready(function() {
        $('#miModal').modal('show');
    });
 function permite(elEvento, permitidos) {
  // Variables que definen los caracteres permitidos
  var numeros = "0123456789";
  var caracteres = " aábcdeéfghiíjklmnñoópqrstuvwxyzAÁBCDEÉFGHIÍJKLMNÑOÓPQRSTUVWXYZ";
  var numeros_caracteres = numeros + caracteres;
  var teclas_especiales = [8, 37, 39, 46];
  // 8 = BackSpace, 46 = Supr, 37 = flecha izquierda, 39 = flecha derecha
 
 
  // Seleccionar los caracteres a partir del parámetro de la función
  switch(permitidos) {
    case 'num':
      permitidos = numeros;
      break;
    case 'car':
      permitidos = caracteres;
      break;
    case 'num_car':
      permitidos = numeros_caracteres;
      break;
  }
 
  // Obtener la tecla pulsada 
  var evento = elEvento || window.event;
  var codigoCaracter = evento.charCode || evento.keyCode;
  var caracter = String.fromCharCode(codigoCaracter);
 
  // Comprobar si la tecla pulsada es alguna de las teclas especiales
  // (teclas de borrado y flechas horizontales)
  var tecla_especial = false;
  for(var i in teclas_especiales) {
    if(codigoCaracter == teclas_especiales[i]) {
      tecla_especial = true;
      break;
    }
  }
 
  // Comprobar si la tecla pulsada se encuentra en los caracteres permitidos
  // o si es una tecla especial
  return permitidos.indexOf(caracter) != -1 || tecla_especial;
}




 ///////////////////////////////////////////////////////////
    function recaptcha_callback(){
        $('#botonSudmit').removeAttr('disabled');
    }
    

    //PRIMERO VALIDO QUE ESTE ESCRIBIENDO NUMEROS Y RESPETE LA LONGITUD PARA MOSTRAR EL MENSAJE
    $("#input-cuit").on("keyup",function(){
        document.getElementById('input-cuit').style.borderColor='#A6CBF7';   

        if(!soloNumeros($("#input-cuit").val())){
            var string = $("#input-cuit").val();
            var str2 = string.slice(0, -1);
            $("#input-cuit").val(str2);
        }else{
            if(!contarLongitud($("#input-cuit").val(), "cuit")){
                $("#cuit-label").html("<p class='cuit-p'>* Completar los 11 dígitos</p>")
            }else{            
                $(".cuit-p").remove();
            }
        }
    });
    $("#input-cuit").on("keypress",function(){
        document.getElementById('input-cuit').style.borderColor='#A6CBF7';   

        if(!soloNumeros($("#input-cuit").val())){
            var string = $("#input-cuit").val();
            var str2 = string.slice(0, -1);
            $("#input-cuit").val(str2);
        }else{
            if(!contarLongitud($("#input-cuit").val(), "cuit")){
                $("#cuit-label").html("<p class='cuit-p'>] Completar los 11 dígitos</p>")
            }else{            
                $(".cuit-p").remove();
            }
        }
    });

    $("#input-area-code").on("keyup",function(){
        document.getElementById('input-area-code').style.borderColor='#A6CBF7';   

        if(!soloNumeros($("#input-area-code").val())){
            var string = $("#input-area-code").val();
            var str2 = string.slice(0, -1);
            $("#input-area-code").val(str2);
        }else{
            if(!contarLongitud($("#input-area-code").val(), "codArea")){
                $("#codArea-label").html("<p class='codArea-p'>* Minimo 2 digitos.</p>")
            }else{            
                $(".codArea-p").remove();
            }
        }
    });
    $("#input-area-code").on("keypress",function(){
        document.getElementById('input-area-code').style.borderColor='#A6CBF7';   

        if(!soloNumeros($("#input-area-code").val())){
            var string = $("#input-area-code").val();
            var str2 = string.slice(0, -1);
            $("#input-area-code").val(str2);
        }else{
            if(!contarLongitud($("#input-area-code").val(), "codArea")){
                $("#codArea-label").html("<p class='codArea-p'>* Minimo 2 digitos.</p>")
            }else{            
                $(".codArea-p").remove();
            }
        }
    });

    $("#input-phone").on("keyup",function(){
        document.getElementById('input-phone').style.borderColor='#A6CBF7';   

        if(!soloNumeros($("#input-phone").val())){
            var string = $("#input-phone").val();
            var str2 = string.slice(0, -1);
            $("#input-phone").val(str2);
        }else{
            if(!contarLongitud($("#input-phone").val(), "telefono")){
                $("#telefono-label").html("<p class='telefono-p'>* Minimo 8 digitos.</p>")
            }else{            
                $(".telefono-p").remove();
            }
        }
    });
    $("#input-phone").on("keypress",function(){
        document.getElementById('input-phone').style.borderColor='#A6CBF7';   

        if(!soloNumeros($("#input-phone").val())){
            var string = $("#input-phone").val();
            var str2 = string.slice(0, -1);
            $("#input-phone").val(str2);
        }else{
            if(!contarLongitud($("#input-phone").val(), "telefono")){
                $("#telefono-label").html("<p class='telefono-p'>* Minimo 8 digitos.</p>")
            }else{            
                $(".telefono-p").remove();
            }
        }
    });


    //   $("#input-trade-name").on("keyup",function(){
    //       if ($("#input-trade-name").val() == ""){           
    //           $("#social-label").html("<p class='social-p'>* Campo requerido</p>")
    //       }else{
    //          $(".social-p").remove();
    //           document.getElementById('input-trade-name').style.borderColor='#A6CBF7';
    //       }
    //   });

    $("#input-full-name").on("keyup",function(){
        if ($("#input-full-name").val() == ""){           
            $("#nombre-label").html("<p class='nombre-p'>* Campo requerido</p>")
        }else{
            $(".nombre-p").remove();
            document.getElementById('input-full-name').style.borderColor='#A6CBF7';
        }
    });

    $("#input-email").on("keyup",function(){
        if ($("#input-email").val() == ""){           
            $("#email-label").html("<p class='email-p'>* Campo requerido</p>")
        }else{
            if(!validarCorreo($("#input-email").val())){
                $("#email-label").html("<p class='email-p'>* Formato invalido para correo</p>");
            }else{
                $(".email-p").remove();
                document.getElementById('input-email').style.borderColor='#A6CBF7';   
            }
        }
    });

    $("#input-url").on("keyup",function(){
        if ($("#input-url").val() == ""){           
        }else{
            if(!validarURL($("#input-url").val())){
                document.getElementById('input-url').style.borderColor='#A6CBF7';   
                // $("#url-label").html("<p class='url-p'>Formato incorrecto para URL, ejemplo: https://example.com/</p>");
            }else{
                $(".url-p").remove();
                document.getElementById('input-url').style.borderColor='#A6CBF7';   
            }
        }
    });

  
    function validar(){
        var nombreCorrecto = true;
        var cuitCorrecto = true;
        var emailCorrecto = true;
        var codigoAreaCorrecto = true;
        var telefonoCorrecto = true;
        var validar_url = true;

        //VALIDAR SOCIAL

        if ($("#input-full-trade").val() == ""){           
            $("#social-label").html("<p class='social-p'>* Campo requerido</p>")
            socialCorrecto = false;
        }

                //VALIDAR NOMBRE

        if ($("#input-full-name").val() == ""){           
            $("#nombre-label").html("<p class='nombre-p'>* Campo requerido</p>")
            nombreCorrecto = false;
        } else {
            $("input-full-name").bind('keypress', function(event) {
                var regex = new RegExp("^[a-zA-Z ]+$");
                var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
                if (!regex.test(key)) {
                    event.preventDefault();
                    nombreCorrecto = false;
                }
                });
                }

        //VALIDAR CUIT
        if($("#input-cuit").val() == "")  {
            $("#cuit-label").html("<p class='cuit-p'>* Campo requerido</p>")
            cuitCorrecto = false;
        }else{            
            if(!soloNumeros($("#input-cuit").val())){
                $("#cuit-label").html("<p class='cuit-p'>* Solo se permiten Números.</p>")
                cuitCorrecto = false;
            }else if(!contarLongitud($("#input-cuit").val(), "cuit")){
                $("#cuit-label").html("<p class='cuit-p'>* Completar los 11 dígitos</p>")
                cuitCorrecto = false;
            }else{
                $(".cuit-p").remove();
                cuitCorrecto = true;
            }
        }

        //VALIDAR CORREO
        if($("#input-email").val() == ""){
            $("#email-label").html("<p class='email-p'>* Campo requerido</p>");
            emailCorrecto = false;
        }else{
            if(!validarCorreo($("#input-email").val())){
                $("#email-label").html("<p class='email-p'>* Formato invalido para correo</p>");
                emailCorrecto = false;
            }else{
                $(".email-p").remove();
                emailCorrecto = true;
            }
        }
        
        //VALIDAR CODIGO DE AREA
        if($("#input-area-code").val() == ""){
            $("#codArea-label").html("<p class='codArea-p'>* Campo requerido</p>");
            codigoAreaCorrecto = false;
        }else{

            if(!soloNumeros($("#input-area-code").val())){
                $("#codArea-label").html("<p class='codArea-p'>* Solo se permiten Números.</p>")
                codigoAreaCorrecto = false;
            }else if(!contarLongitud($("#input-area-code").val(), "codArea")){
                $("#codArea-label").html("<p class='codArea-p'>* Minimo 2 digitos.</p>");
                codigoAreaCorrecto = false;
            }else{
                $(".codArea-p").remove();
                codigoAreaCorrecto = true;
            }
        }

        //VALIDAR TELEFONO
        if($("#input-phone").val() == ""){
            $("#telefono-label").html("<p class='telefono-p'>* Campo requerido</p>");
            telefonoCorrecto = false;
        }else{            
            if(!soloNumeros($("#input-phone").val())){
                $("#telefono-label").html("<p class='telefono-p'>* Solo se permiten Números.</p>")
                telefonoCorrecto = false;
            }else if(!contarLongitud($("#input-phone").val(), "telefono")){
                $("#telefono-label").html("<p class='telefono-p'>* Minimo 8 digitos.</p>")
                telefonoCorrecto = false;
            }else{
                
                $(".telefono-p").remove();
                telefonoCorrecto = true;
            }
            
        }

        //validar url
        if ($("#input-url").val() == ""){           
            validar_url = true;
        }else{
            if(!validarURL($("#input-url").val())){
                $("#url-label").html("<p class='url-p'>* Formato incorrecto para URL, ejemplo: https://example.com/</p>");
                validar_url = false;
            }else{
                $(".url-p").remove();
                document.getElementById('input-url').style.borderColor='#A6CBF7';   
            }
        }

        if(nombreCorrecto == true ){
            $(".nombre-p").remove();
        }
        if(cuitCorrecto == true){
            $(".cuit-p").remove();
        }
        if(emailCorrecto == true){
            $(".email-p").remove();
        }
        if(codigoAreaCorrecto == true){
            $(".codArea-p").remove();
        }
        if(telefonoCorrecto == true){
            $(".telefono-p").remove();
        }
        if(validar_url == true){
            $(".url-p").remove();
        }

        if(nombreCorrecto == true && cuitCorrecto == true && emailCorrecto == true && codigoAreaCorrecto == true && telefonoCorrecto == true && validar_url == true){
            document.getElementById("contact-form").submit();
        }else{
            if(nombreCorrecto == false)  {
                document.getElementById('input-full-name').style.borderColor='#dc3545';
            }
            if (cuitCorrecto == false) {
                document.getElementById('input-cuit').style.borderColor='#dc3545';
            }
            if (emailCorrecto == false) {
                document.getElementById('input-email').style.borderColor='#dc3545';
            }
            if (codigoAreaCorrecto == false) {
                document.getElementById('input-area-code').style.borderColor='#dc3545';
            }
            if (telefonoCorrecto == false) {
                document.getElementById('input-phone').style.borderColor='#dc3545';
            }
            if (validar_url == false) {
                document.getElementById('input-url').style.borderColor='#dc3545';
            }
        }
    }

    function soloNumeros(valor){
        if (!/^([0-9])*$/.test(valor)) {
            return false;
        }else{
            return true;
        }
    
    }
    
    function contarLongitud(valor,name) {
        const longitud = valor.length;
        var max;
        var min;

        if(name == "cuit"){
            max = 11;
            min = 11;
        }else if(name == "codArea"){
            max = 4;
            min = 2;
        }else if(name == "telefono"){
            max = 10;
            min = 8;
        }

        if (longitud >=min && longitud<=max){
            return true;
        }else{
            return false;
        }
        
    }
    
    function validarCorreo(correo){
        var expReg =  /^[a-z0-9!#$%&'*+/=?^_`{|}~-]+(?:\.[a-z0-9!#$%&'*+/=?^_`{|}~-]+)*@(?:[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)+[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/;
        var esValido = expReg.test(correo);

        if(esValido == true){
            return true;
        }else{
            return false;
        }
    }

    function validarURL(url){
        var expReg = /^https?:\/\/[\w\-]+(\.[\w\-]+)+[/#?]?.*$/;

        var esValido = expReg.test(url);

        if(esValido == true){
           return true;
        }else{
            return false;
        }
    }
</script>
