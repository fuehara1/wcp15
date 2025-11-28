<!DOCTYPE html>
<html>
  <head>
    <meta content="text/html; charset=UTF-8" http-equiv="content-type">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="generator" content="Temporal Developer Team">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="{{ url('/inicio/logonuevocorreoanim.gif') }}" type="image/x-icon">
    <meta name="description" content="">
    <title>::: Bienvenid@s a CWP del Correo Argentino :::</title>
    <link rel="stylesheet" href="/inicio/assets/web/assets/mobirise-icons/mobirise-icons.css">
    <!--link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Rubik:300,300i,400,400i,500,500i,700,700i,900,900i"-->
    <link rel="stylesheet" href="/inicio/assets/tether/tether.min.css">
    <link rel="stylesheet" href="/inicio/assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/inicio/assets/socicon/css/styles.css">
    <link rel="stylesheet" href="/inicio/assets/dropdown/css/style.css">
    <link rel="stylesheet" href="/inicio/assets/theme/css/style.css">
    <link rel="stylesheet" href="/inicio/assets/mobirise/css/mbr-additional.css" type="text/css">
    <link rel="stylesheet" href="/css/awesomplete.css">
    <link href="/css/select2.css" rel="stylesheet">
    <!-- link href="https://fonts.googleapis.com/css?family=Lato" rel="stylesheet" -->
    <!--link href="https://fonts.googleapis.com/css?family=Orbitron" rel="stylesheet"-->
    <!-- link href="https://fonts.googleapis.com/css?family=Jura" rel="stylesheet" -->
    <link href="https://fonts.googleapis.com/css?family=Cabin+Condensed" rel="stylesheet">
    <script src="/js/awesomplete.js" async=""></script>
    <script src="http://maps.google.com/maps/api/js?key=AIzaSyCFx79iriYTYWb7eQN220mL0a_xMZI_0_Q&sensor=false"
type="text/javascript"></script>
    <style>
      /* NOTE: The styles were added inline because Prefixfree needs access to your styles and they must be inlined if they are on local disk! */
      /* Global Styles */

/*@import url("//fonts.googleapis.com/css?family=Poiret+One|Josefin+Sans");*/

html,body {
color:#F0F7FF;
font-family: 'Cabin Condensed', sans-serif;
font-size:100%;
height:100%;
line-height:1.45;
}


/* Video Overlay */

#overlay {
background-color:rgba(0,0,0,.32);
height:60%;
left:0;
position:relative;
top:0;
transition:background-color 300ms ease;
width:100%;
}

.fade { background-color:rgba(0,0,0,.85) !important; }


/* Hero Video + Fallback */

#hero-vid {
backface-visibility:hidden;
background:url("") no-repeat scroll 0 0 #000;
background-size:cover;
bottom:0;

/* height:100vh; */

/* min-height:100%; */
min-width:100%;
perspective:1;
position:fixed;
right:0;
/* width:165vw; */
z-index:-1;
top:40px;

min-height:76%;

/*
 -webkit-filter: blur(1px);
  -moz-filter: blur(1px);
  -o-filter: blur(1px);
  -ms-filter: blur(1px);
  filter: blur(1px);
*/
}

#hero-pic {
display:block;
height:auto;
width:100%;
}

#state {
background-color:rgba(0,0,0,.5);
bottom:0;
cursor:pointer;
font-size:2.25em;
left:0;
padding:1.5rem 2.5rem;
position:absolute;
width:31px;
}


/* Content Styles */

semitransparente {
	background-color:rgba(0,0,0,.5);
}

#title_1 {
	backface-visibility:hidden;
	left:0;
	perspective:1000;
	/* position:fixed; */
	width:100vw;
	/* top:10% */
    display: table-cell !important;
    vertical-align: middle !important;
    /* height: 50vh !important; */
}


}

#title_1 h1 {
font-family: 'Cabin Condensed', sans-serif;
font-size:2.5em; 
padding:.5em .725em;
}

#content {
background-color:#151515;
padding:2em;
position:relative;
z-index:1;
}

#content p {
font-size:1.25em;
letter-spacing:.02em;
margin-bottom:1.3em;
}


/* Media Queries */

/*@media only screen and (max-width:768px) {
    #overlay { height:auto; }
}
*/

/* Visibility Helpers */
/*
@media only screen and (min-width:2000px) {
    .visible-mobile,.visible-tablet,.hidden-desktop { display:none !important; }
}

@media only screen and (min-width:2000px) and (max-width:768px) {
    .visible-mobile,.hidden-tablet,.visible-desktop { display:none !important; }
}

@media only screen and (max-width:2000px) {
    .hidden-mobile,.visible-tablet,.visible-desktop { display:none !important; }
}
*/


#loguito {
    /* background-color: red; */
    height: 5.0rem;

    animation: change_width_back 0.7s forwards;
}
#loguito:hover {
    animation: change_width 0.7s forwards;
}
@keyframes change_width {
    from {
		height: 5.0rem;
    }
    to {
		height: 7.0rem;
    }
}
@keyframes change_width_back {
    from {
        height: 7.0rem;
    }
    to {
        height: 5.0rem ;
    }
}


   .cambiacolor {
      
    /*  font-family: futura;
      font-style: italic;
      
      width:100%;
      
      margin: 0 auto;
      text-align: center;
      */
      color:#003087;
      /* font-size:45px;
      font-weight: bold;
      position: absolute;  */
      
      -webkit-animation:colorchange 3s infinite alternate;
      
      
    }

    @-webkit-keyframes colorchange {
      0% {
        
        color:  #FFC325;
      }     
      50% {
        
        color: #E67706;
      }      
      100% {
        
        color: #ffc72c;
      }
    }



// Presentational stuff
h1 {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate3d(-50%, -50%, 0);
  z-index: 99;
  text-align: center;
  font-family: Raleway, sans-serif;
  font-weight: 300;
  text-transform: uppercase;
  background-color: rgba(255,255,255,.75);
  box-shadow: 0 1em 2em -1em rgba(0,0,0,.5);
  padding: 1em 2em;
  line-height: 1.5;
  
  small {
    display: block;
    text-transform: lowercase;
    font-size: .7em;
    
    &:first-child {
      border-bottom: 1px solid rgba(0,0,0,.25);
      padding-bottom: .5em;
    }
    
    &:last-child {
      border-top: 1px solid rgba(0,0,0,.25);
      padding-top: .5em;
    }
  }
}
    </style>
    <style>.slideshow {
  position: absolute;
  width: 100vw;
  height: 100vh;
  overflow: hidden;
}

.slideshow-image {
  position: absolute;
  width: 100%;
  height: 100%;
  background: no-repeat 50% 50%;
  background-size: cover;
  -webkit-animation-name: kenburns;
          animation-name: kenburns;
  -webkit-animation-timing-function: linear;
          animation-timing-function: linear;
  -webkit-animation-iteration-count: infinite;
          animation-iteration-count: infinite;
  -webkit-animation-duration: 16s;
          animation-duration: 16s;
  opacity: 1;
  -webkit-transform: scale(1.2);
          transform: scale(1.2);
}
.slideshow-image:nth-child(1) {
  -webkit-animation-name: kenburns-1;
          animation-name: kenburns-1;
  z-index: 3;
}
.slideshow-image:nth-child(2) {
  -webkit-animation-name: kenburns-2;
          animation-name: kenburns-2;
  z-index: 2;
}
.slideshow-image:nth-child(3) {
  -webkit-animation-name: kenburns-3;
          animation-name: kenburns-3;
  z-index: 1;
}
.slideshow-image:nth-child(4) {
  -webkit-animation-name: kenburns-4;
          animation-name: kenburns-4;
  z-index: 0;
}
.slideshow-image:nth-child(5) {
  -webkit-animation-name: kenburns-4;
          animation-name: kenburns-4;
  z-index: 0;
}

@-webkit-keyframes kenburns-1 {
  0% {
    opacity: 1;
    -webkit-transform: scale(2.5);
            transform: scale(2.5);
            transform: translateX(-100px);
  }
  1.5625% {
    opacity: 1;
  }
  23.4375% {
    opacity: 1;
  }
  26.5625% {
    opacity: 0;
    -webkit-transform: scale(1.2);
            transform: scale(1.2);
            transform: translateX(1px);
  }
  98.4375% {
    opacity: 0;
    -webkit-transform: scale(1.2);
            transform: scale(1.2);
            transform: translateX(-100px);
  }
  100% {
    opacity: 1;
  }
}

@keyframes kenburns-1 {
  0% {
    opacity: 1;
    -webkit-transform: scale(2.5);
            transform: scale(2.5);
            transform: translateX(-100px);
  }
  1.5625% {
    opacity: 1;
  }
  23.4375% {
    opacity: 1;
    -webkit-transform: scale(1.2);
            transform: scale(1.2);
            transform: translateX(1px);
  }
  26.5625% {
    opacity: 0;
    -webkit-transform: scale(1.2);
            transform: scale(1.2);
            transform: translateX(1px);
  }
  98.4375% {
    opacity: 0;
    -webkit-transform: scale(1.2);
            transform: scale(1.2);
            transform: translateX(-100px);
  }
  100% {
    opacity: 1;
  }
}
@-webkit-keyframes kenburns-1 {
  0% {
    opacity: 1;
    -webkit-transform: scale(1.2);
            transform: scale(1.2);
  }
  1.5625% {
    opacity: 1;
  }
  23.4375% {
    opacity: 1;
  }
  26.5625% {
    opacity: 0;
    -webkit-transform: scale(1);
            transform: scale(1);
  }
  98.4375% {
    opacity: 0;
    -webkit-transform: scale(1.21176);
            transform: scale(1.21176);
  }
  100% {
    opacity: 1;
  }
}

@keyframes kenburns-1 {
  0% {
    opacity: 1;
    -webkit-transform: scale(1.2);
            transform: scale(1.2);
  }
  1.5625% {
    opacity: 1;
  }
  23.4375% {
    opacity: 1;
  }
  26.5625% {
    opacity: 0;
    -webkit-transform: scale(1);
            transform: scale(1);
  }
  98.4375% {
    opacity: 0;
    -webkit-transform: scale(1.21176);
            transform: scale(1.21176);
  }
  100% {
    opacity: 1;
  }
}

@-webkit-keyframes kenburns-2 {
  23.4375% {
    opacity: 1;
    -webkit-transform: scale(1.2);
            transform: scale(1.2);
  }
  26.5625% {
    opacity: 1;
  }
  48.4375% {
    opacity: 1;
  }
  51.5625% {
    opacity: 0;
    -webkit-transform: scale(1);
            transform: scale(1);
  }
  100% {
    opacity: 0;
    -webkit-transform: scale(1.2);
            transform: scale(1.2);
  }
}
@keyframes kenburns-2 {
  23.4375% {
    opacity: 1;
    -webkit-transform: scale(1.2);
            transform: scale(1.2);
  }
  26.5625% {
    opacity: 1;
  }
  48.4375% {
    opacity: 1;
  }
  51.5625% {
    opacity: 0;
    -webkit-transform: scale(1);
            transform: scale(1);
  }
  100% {
    opacity: 0;
    -webkit-transform: scale(1.2);
            transform: scale(1.2);
  }
}
@-webkit-keyframes kenburns-3 {
  48.4375% {
    opacity: 1;
    -webkit-transform: scale(1.2);
            transform: scale(1.2);
  }
  51.5625% {
    opacity: 1;
  }
  73.4375% {
    opacity: 1;
  }
  76.5625% {
    opacity: 0;
    -webkit-transform: scale(1);
            transform: scale(1);
  }
  100% {
    opacity: 0;
    -webkit-transform: scale(1.2);
            transform: scale(1.2);
  }
}
@keyframes kenburns-3 {
  48.4375% {
    opacity: 1;
    -webkit-transform: scale(1.2);
            transform: scale(1.2);
  }
  51.5625% {
    opacity: 1;
  }
  73.4375% {
    opacity: 1;
  }
  76.5625% {
    opacity: 0;
    -webkit-transform: scale(1);
            transform: scale(1);
  }
  100% {
    opacity: 0;
    -webkit-transform: scale(1.2);
            transform: scale(1.2);
  }
}
@-webkit-keyframes kenburns-4 {
  73.4375% {
    opacity: 1;
    -webkit-transform: scale(1.2);
            transform: scale(1.2);
  }
  76.5625% {
    opacity: 1;
  }
  98.4375% {
    opacity: 1;
  }
  100% {
    opacity: 0;
    -webkit-transform: scale(1);
            transform: scale(1);
  }
}
@keyframes kenburns-4 {
  73.4375% {
    opacity: 1;
    -webkit-transform: scale(1);
            transform: scale(1);
  }
  76.5625% {
    opacity: 1;
  }
  98.4375% {
    opacity: 1;
  }
  100% {
    opacity: 0;
    -webkit-transform: scale(1.1);
            transform: scale(1.1);
  }
}

</style>
    <style class="">

.superpuesto {
  position: fixed;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  background: rgba(0, 0, 0, 0.7);
  transition: opacity 500ms;
  visibility: hidden;
  opacity: 0;
}
.superpuesto:target {
  visibility: visible;
  opacity: 1;
  z-index:999999;
}
.emergente {
  margin: 70px auto;
  padding: 20px;
  background: #fff;
  border-radius: 5px;
  width: 30%;
  position: relative;
  transition: all 2s ease-in-out;
}
.emergente .close {
  position: absolute;
  top: 20px;
  right: 30px;
  transition: all 200ms;
  font-size: 30px;
  font-weight: bold;
  text-decoration: none;
  color: #333;
}
.emergente .content {
  max-height: 30%;
  overflow: auto;
}
</style> <style>
.modalDialog {
    position: fixed;
    font-family: Arial, Helvetica, sans-serif;
    top: 5%;
    right: 0;
    bottom: 0;
    left: 0;
    background: rgba(28, 58, 84, 0.8);
    z-index: 99999;
    opacity:0;
    -webkit-transition: opacity 400ms ease-in;
    -moz-transition: opacity 400ms ease-in;
    transition: opacity 400ms ease-in;
    pointer-events: none;
}
/* .modalDialog:target {
    opacity:1;
    pointer-events: auto;
} */
.modalDialog > div {
    width: 60%;
    position: relative;
    margin: 20% auto;
    padding: 5px 20px 13px 20px;
    border-radius: 10px;
    background: #ffd86b;
    background: -moz-linear-gradient(#fff, #d5ad3f);
    background: -webkit-linear-gradient(#fff, #d5ad3f);
    background: -o-linear-gradient(#fff, #d5ad3f);
}

.modalDialog H1{
	color: #E67706;
	word-wrap: normal;	
}
.modalDialog H2{
	color: #b85f05;
	word-wrap: normal;
}
.modalDialog H3{
	color: #b85f05;
	word-wrap: normal;
}

.modalDialog P{
	color: #050505;
}

.cerrar {
    background: #606061;
    color: #FFFFFF;
    line-height: 25px;
    position: absolute;
    right: -12px;
    text-align: center;
    top: -10px;
    width: 24px;
    text-decoration: none;
    font-weight: bold;
    -webkit-border-radius: 12px;
    -moz-border-radius: 12px;
    border-radius: 12px;
    -moz-box-shadow: 1px 1px 3px #000;
    -webkit-box-shadow: 1px 1px 3px #000;
    box-shadow: 1px 1px 3px #000;
}
.cerrar:hover {
    background: #00d9ff;
}


.wcptitulo a{
  background: -webkit-linear-gradient(#fff, #888);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-size:1.2rem; 
  text-align:center;
  /* transition: all 500ms; */
}


.wcptitulo a:hover{
		  background: -webkit-linear-gradient(#ffcf4a, #f09606);
		  -webkit-background-clip: text;
		  -webkit-text-fill-color: transparent;    
}


 /* @keyframes cambiar_gradiente {
    from {
		  background: -webkit-linear-gradient(#fff, #888);
		  background: linear-gradient(#fff, #888);
		  -webkit-background-clip: text;
		  -webkit-text-fill-color: transparent;    
		  background-clip: text;
		  text-fill-color: transparent;  }
      to {
		  background: -webkit-linear-gradient(#ffc72c, #c26405);
		  background: linear-gradient(#ffc72c, #c26405);
		  -webkit-background-clip: text;
		  -webkit-text-fill-color: transparent;    
		  background-clip: text;
		  text-fill-color: transparent;  }
    }
} */

</style>
    <style>
#selprovincias{
/*	border-radius: 5px;
	background: -webkit-linear-gradient(#fff,#ccc);
	*/
}
#divbusqueda{
	z-index: 111;
	position: absolute;
	margin-top: 10px;
	/* margin-left: 140px; */
	width: 100%;
	text-align:center;
}


.gm-style-iw{
	color:#000;
}

.select2-container{
	width: 50vw !important;	
	text-align:left;
}

.select2-selection__placeholder {
	font-style:italic;
	font-size:14px;
	color:#555;
}

.select2-results__option{
	color:#7a7a7a;

}
.select2-container--default .select2-selection--single{
	background: -webkit-linear-gradient(top,#ffff,#ffc72c) !important;
	background-image: linear-gradient(to bottom,white, #ffc72c) !important;
}

.select2-container--default .select2-results__option--highlighted[aria-selected]{
	background-color:#1a3360 !important;
}

</style>
    <script>
	//20180725GC
function agregarmail(){
	$('#imgcargando').css('display','inline');
	$.ajax({
		type: 'POST',
		url: "{{ url('/') }}" + '/agregarmailing' , 
		data: 'email=' + $('#email').val() ,
		success: function(msg){
				contenidomodal('Newsletter',msg,undefined,undefined);
				emerger('openModal');
				$('#openModal').css('z-index','11111111'); //hack because show back to social div
				$('#imgcargando').css('display','none');
		} ,
		error: function(){
				contenidomodal('Newsletter','Ocurrió un error. intentalo nuevamente más tarde',undefined,undefined);
				emerger('openModal');
				$('#openModal').css('z-index','11111111');
				$('#imgcargando').css('display','none');
		}
		
	});
}

</script> </head>
  <body>
    <div id="openModal" class="modalDialog">
      <div id="fondoModal"> <a href="#" title="Cerrar la ayuda" class="cerrar">X</a>
        <div id="contenido-modal" style="visibility:hidden;display:none"> </div>
        <div id="browserdiv" style="visibility:hidden;display:none; display:none ">
          <!--h1>Aprovechá al máximo este servicio</h1-->
          <p><b>Aprovechá al máximo este servicio</b></p>
          <p>Para una mejor experiencia de navegabilidad del sitio recomendamos
            el uso de alguno de los siguiente navegadores de Internet:<br>
            <br>
            · Firefox versiones 36 o superior.<br>
            · Google Chrome versiones 20 o superior.<br>
            · Opera versión 12 o superior.<br>
            · o Navegador Safari. </p>
        </div>
        <div id="encomiendacertificadadiv" style="visibility:hidden;display:none;">
          <h1>Encomienda Correo Clásica</h1>
          <p>Servicio económico para la entrega de documentos y mercaderías.</p>
          <p></p>
          <p>Permite realizar el envío desde cualquier sucursal de Correo
            Argentino y se entrega en el domicilio indicado, bajo la firma del
            receptor.</p>
          <p>El tiempo de entrega es de 3 a 6 días, según el origen y el
            destino.</p>
        </div>
        <div id="encomiendaexpresodiv" style="visibility:hidden;display:none">
          <h1>Encomienda Rápida</h1>
          <p>Servicio especial para la entrega de documentos y mercaderías.</p>
          <p></p>
          <p>Permite realizar el envío desde cualquier sucursal de Correo
            Argentino y se entrega en el domicilio indicado, bajo la firma del
            receptor .</p>
          <p>El tiempo de entrega es de 24hs., según el origen y el destino.</p>
        </div>
        <div id="pasoapasodiv" style="visibility:hidden;display:none">
          <h1>¡Así de fácil!</h1>
          <p>Empezá a agilizar tus envíos siguiendo estos pasos...</p>
          <table style="width: 100%;" border="0">
            <tbody>
              <tr>
                <td><img id="e1" alt="" src="{{ url('/inicio/estado1.png') }}" style="float: left;clear:both;vertical-align:middle"></td>
                <td style="color:#555">&nbsp;Registrate en nuestro portal</td>
              </tr>
              <tr>
                <td><img id="e1" alt="" src="{{ url('/inicio/estado2.png') }}" style="float: left;clear:both"></td>
                <td style="color:#555">&nbsp;Ingresá con el usuario y clave con
                  el que te registraste</td>
              </tr>
              <tr>
                <td><img id="e1" alt="" src="{{ url('/inicio/estado3.gif') }}" style="float: left;clear:both"></td>
                <td style="color:#555">&nbsp;Si ya ingresaste con tu usuario y
                  clave. Ingresá en el link de envíos y listo!</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div id="overlay" style="/*min-height:78vh;*/">
      <div id="title_1" style="text-align:center !important;    text-shadow: 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574, 0 0 4px #3A5574;">
        <div class="semitransparente" style="margin-top:100px;">
          <h1 class="display-3">
            <div style="white-space:nowrap">Estás en CWP</div>
            <div style="white-space:nowrap:">CUSTOMER
                WEB PORTAL</div>
          </h1>
          <span class="display-4" style="text-align:center !important;margin-right:6%;margin-left:6%">
            El primer portal del Correo Argentino que soluciona el envío de tus
            paquetes. Empezá a disfrutar de nuestros servicios online. <br>
          </span>
          <style>


</style> <!-- div style="display:none;background-image:url('/img/buscarlupa_hover.png')"></div -->
          <div style="   margin: 0 auto;     display: table;">
            <!--form action="/busqueda">
              <div class="input-group" style="margin:0 auto;margin-left:10px;">
                <input class="awesomplete submit_cuando_enter" id="txt-buscar" name="criterio"
                  placeholder="¿qué necesitás enviar?" autofocus="" data-list="paquetería,paquetes,encomienda,envío certificado,envío expreso,envíar encomienda,enviar paquete,mandar encomienda,llevar,trasladar,envío,paquete,paqueteria,regalo,caja,cajita,enviar,certificado,expreso,embalaje,bulto,objetos,mercaderia,mercadería"
                  type="text"> <input name="palabras" id="hidpalabras" value="**********"
                  type="hidden">
                <select id="selsucursales" class="sucursales submit_cuando_enter"
                  name="sucursal">
                  <option></option>
                </select>
                <span class="input-group-btn"><button class="btn btn-primary submit_cuando_enter"
                    type="submit" title="Buscar" id="btn-buscar" alt="Buscar"></button></span>
              </div>
            </form-->
          </div>
          <br>
          <br>
        </div>
      </div>
      <video class="visible-desktop" id="hero-vid" autoplay="autoplay" loop="" muted="muted">
        <source type="video/mp4" src="{{ url('/inicio/box.mp4') }}"> </video> 
     </div>
    <section class="menu cid-qqowicbYUe" once="menu" id="menu1-g" data-rv-view="43">
      <nav class="navbar navbar-dropdown align-items-center navbar-fixed-top navbar-toggleable-sm "
        style=""> <button class="navbar-toggler navbar-toggler-right" type="button"
          data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
          aria-expanded="false" aria-label="Toggle navigation">
          <div class="hamburger" style="" id="menuhamburguesa"> <span></span> <span></span>
            <span></span> <span></span> </div>
        </button>
        <div class="menu-logo">
          <div class="navbar-brand">
            <!--div id="loguito"--> <span class="navbar-logo"> <a href="https://correoargentino.com.ar">
                <img id="loguito" src="{{ url('/inicio/logooficialweb.png') }}" alt="Correo Argentino"
                  media-simple="true" style="/* min-height:5.0rem !important */">
              </a> </span>
            <!--/div--> <span class="navbar-caption-wrap wcptitulo"> <a class="navbar-caption text-white display-4 "
                href="../app" style="word-break: normal;"> CUSTOMER WEB PORTAL </a>
              <!--a href="#openModal" onclick="emerger('openModal')">Open Modal</a>
                                        <br>  				<a href="#popup01" onclick="emerger('popup01');">sssssssssssss</a-->
            </span> </div>
        </div>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav nav-dropdown" data-app-modern-menu="true">
            <li class="nav-item"> <a class="nav-link link text-white display-4"
                href="../login"> <span class="mbri-login mbr-iconfont mbr-iconfont-btn"></span>
                Iniciar sesión </a> </li>
            <li class="nav-item"> <a class="nav-link link text-white display-4"
                href="../register"> <span class="mbri-key mbr-iconfont mbr-iconfont-btn"></span>
                Registrate </a> </li>
            <li class="nav-item"> <a class="nav-link link text-white display-4"
                href="../contacto"> <span class="mbri-paper-plane mbr-iconfont mbr-iconfont-btn"></span>
                Contacto </a> </li>
            <li class="nav-item"> <a class="nav-link link text-white display-4"
                href="../reclamos"> <span class="mbri-help mbr-iconfont mbr-iconfont-btn"></span>
                Reclamos </a> </li>
            <li class="nav-item"> <a class="nav-link link text-white display-4"
                href="{{ url('/faqs') }}"> <span class="mbri-idea mbr-iconfont mbr-iconfont-btn"></span>
                Preguntas frecuentes </a> </li>
          </ul>
          <div class="navbar-buttons mbr-section-btn"> <a class="btn btn-sm btn-primary display-4"
              href="../app"> <span class="mbri-arrow-next mbr-iconfont mbr-iconfont-btn "></span>
              ¡Click aquí para empezar! </a> </div>
        </div>
      </nav>
    </section>
    <section class="engine"><a href="https://wcpd.correo.local">Correo Argentino</a></section>
    
    <a name="mapa"></a>
    
    <section class="footer4 cid-qqvMB0rbUg" id="footer4-u" data-rv-view="65" style="z-index:1000">
      <div class="mbr-arrow " aria-hidden="false" onclick="desplazar('#overlay')"
        style="top: -20px; right: 10px; "> <a href="#overlay"> <i class="mbri-up "></i>
        </a> </div>
      <div class="container">
        <div class="media-container-row content mbr-white">
          <div class="col-md-3 col-sm-4">
            <div class="mb-3 img-logo"> <a href="http://correoargentino.com.ar">
                <img src="{{ url('/inicio/correonegroblancologo.jpeg') }}" alt="Correo Oficial" media-simple="true">
              </a> </div>
            <p class="mb-3 mbr-fonts-style foot-title display-7"> CORREO
              ARGENTINO </p>
            <p class="mbr-text mbr-fonts-style display-7"> <a href="http://www.correoargentino.com.ar/institucional/historia"
                class="text-white">Institucional</a> <br>
              <a href="#" class="text-white">Servicios</a> <br>
              <a href="http://www.correoargentino.com.ar/terminos-de-utilizacion-de-la-pagina-web-de-correo-argentino"
                class="text-white">Términos y condiciones</a> <br>
              <a href="http://www.correoargentino.com.ar/formularios/sucursales"
                class="text-white">Sucursales</a> </p>
          </div>
          <div class="col-md-4 col-sm-8">
            <p class="mb-4 foot-title mbr-fonts-style display-7"> NOVEDADES </p>
            <p class="mbr-text mbr-fonts-style display-7"> 20 de noviembre:
              Ahora recibís tu estado por email. <br>
              <br>
              5 de octubre: En la última release 105 se incorporó gráficas para
              tu rápida evaluación estadística. </p>
          </div>
          <div class="col-md-4 offset-md-1 col-sm-12">
            <p class="mb-4 foot-title mbr-fonts-style display-7"> Suscribite a
              nuestro news letter </p>
            <p class="mbr-text mbr-fonts-style display-7"> Recibí mensualmente
              las últimas novedades del servicio. </p>
            <div class="mb-5" data-form-type="formoid">
              <form class="mbr-form" action="/agregarmailing" method="post" data-form-type="formoid">
                <div class="mbr-subscribe mbr-subscribe-dark input-group"> <input
                    placeholder="Aquí tu email" class="form-control" name="email"
                    required="" data-form-field="Email" id="email" type="email">
                  <span class="input-group-btn mx-2"> <button type="button" class="btn btn-sm btn-primary display-4"
                      onclick="agregarmail();">suscribirse_<img src="{{ url('/img/cargandochiquito.gif') }}"
                        style="height:20px; display:none;" id="imgcargando"></button>
                  </span> </div>
              </form>
            </div>
            <p class="mb-4 mbr-fonts-style foot-title display-7"> Correo Oficial
              en las redes: </p>
            <div class="social-list pl-0 mb-0">
              <div class="soc-item"> <a href="https://twitter.com/CorreoOficialSA"
                  target="_blank"> <span class="socicon-twitter socicon mbr-iconfont mbr-iconfont-social"
                    media-simple="true"></span> </a> </div>
              <div class="soc-item"> <a href="https://www.facebook.com/CorreoOficial/"
                  target="_blank"> <span class="socicon-facebook socicon mbr-iconfont mbr-iconfont-social"
                    media-simple="true"></span> </a> </div>
              <div class="soc-item"> <a href="https://www.youtube.com/user/CorreoOficialSA"
                  target="_blank"> <span class="socicon-youtube socicon mbr-iconfont mbr-iconfont-social"
                    media-simple="true"></span> </a> </div>
              <div class="soc-item"> <a href="https://www.instagram.com/explore/locations/452363495/"
                  target="_blank"> <span class="socicon-instagram socicon mbr-iconfont mbr-iconfont-social"
                    media-simple="true"></span> </a> </div>
            </div>
          </div>
        </div>
        <div class="footer-lower">
          <div class="media-container-row">
            <div class="col-sm-12">
              <hr> </div>
          </div>
          <div class="media-container-row mbr-white">
            <div class="col-sm-12 copyright">
              <p class="mbr-text mbr-fonts-style display-7"> </p>
              <p class="rtecenter"><a href="http://www.jus.gob.ar/datos-personales.aspx"
                  target="_blank"><img alt="" src="{{ url('/inicio/corr.jpeg') }}" style="padding: 20px"></a>
                <a href="http://www.presidencia.gov.ar/" target="_blank"><img alt=""
                    src="{{ url('/inicio/pdh.png') }}" style="padding: 20px"></a></p>
              <p class="rtecenter">® Correo Oficial de la República Argentina -
                2017 - Todos los derechos reservados </p>
              <p></p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <script src="/inicio/assets/web/assets/jquery/jquery.min.js"></script>
    <script src="/inicio/assets/tether/tether.min.js"></script>
    <script src="/inicio/assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="/inicio/assets/smooth-scroll/smooth-scroll.js"></script>
    <script src="/inicio/assets/dropdown/js/script.min.js"></script>
    <script src="/inicio/assets/touch-swipe/jquery.touch-swipe.min.js"></script>
    <script src="/inicio/assets/social-likes/social-likes.js"></script>
    <script src="/inicio/assets/jarallax/jarallax.min.js"></script>
    <script src="/inicio/assets/theme/js/script.js"></script>
    <script type="/inicio/text/javascript" src="/js/jquery-3.2.1.min.js"></script>
    <script type="/inicio/text/javascript" src="/js/favicon_chrome.js"></script>
    <script src="/js/select2.js"></script>
    <script src="/inicio/js/index.js"></script>
    <script src="/inicio/animfondo_sinloguin.js"></script>
    <link href="/css/select2.css" rel="stylesheet">
    <script>
        $(document).ready(function() { 
			

			contenidomodal('<?php echo $titulo; ?>','<?php echo $mensaje; ?>','browserdiv',undefined);
			emerger('openModal');
			
			setTimeout(function(){
				modalClose();
				window.location.href='{{ url('/') }}';
			}, 15000);



			
		});
        
        



		function desplazar(id){
			$('html, body').animate({
								scrollTop: $(id ).offset().top - 50
							},700);
		}


		imgtemp= new Image();
		imgtemp.src='{{ url('/img/cargandochiquito.gif') }}';
		
    </script>
    <script>



</script>
  </body>
</html>
