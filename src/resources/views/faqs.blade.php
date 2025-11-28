{{--@extends('layouts.app')--}}
{{--@section('content') --}}
@extends('mcr.menu_completo')
@section('contenido_pagina')

<style>
	/* RESPONSIVE */
	@media screen and (max-width: 980px) {
		/* .panel-bodya{width: 250px;} */


	}

	.linea li {
		position: relative;
		padding-left: 20px;
		/* Ajusta el espacio que deseas entre el marcador y el texto */
	}

	.linea li::before {
		content: "-";
		/* Utilizamos un guion (-) como contenido */
		position: absolute;
		left: 0;
	}
</style>


<script>
	/*
jroclaw -> 15/12/20 -> kb-191 - change
*/
	jQuery(document).ready(function() {

		jQuery(".col-md-7").show();
		jQuery(".col-md-3").show();


		jQuery('.menu-1').click(function() {
			mostrarMenu(this, "MiCorreo");
		});

		jQuery('.menu-2').click(function() { // 2,3,4,5
			mostrarMenu(this, "Configuración de cuenta ", 0, 1, 3, 55); // kb-185 - change
		});

		jQuery('.menu-3').click(function() { // 6,7,8,9,10,11,12,13
			mostrarMenu(this, "Servicios", 0, 2, 4, 55); // kb-185 - change
		});

		jQuery('.menu-4').click(function() { // 14,15,16,17,18,19,20,21,22
			mostrarMenu(this, "Precios", 0, 3, 5, 55); // kb-185 - change
		});

		jQuery('.menu-5').click(function() { // 23
			mostrarMenu(this, "Opciones de pago", 0, 4, 6, 55); // kb-185 - change
		});

		jQuery('.menu-6').click(function() { // 24,25,26,27
			mostrarMenu(this, "Punto Paq.ar ", 0, 5, 7, 55); // kb-185 - change
		});

		jQuery('.menu-7').click(function() { // 28,29,30,31,32,33,34,35,36,37,38
			console.log("HICE CLICK EN EL MENU 7");
			mostrarMenu(this, "Contacto", 0, 6, 8, 55); // kb-185 - change
		});

		jQuery('.menu-10').click(function() { // 42,43,44,45,46,47
			mostrarMenu(this, "Oficios judiciales", 0, 41, 47, 55); // kb-191 - change
		});

		jQuery('.menu-11').click(function() { // 48,49,50,51
			mostrarMenu(this, "Punto Paq.ar", 0, 47, 52, 55); // kb-191 - change
		});

		jQuery('.menu-12').click(function() { // 48,49,50,51
			mostrarMenu(this, "Generador de rotulos", 0, 51, 55, 55); // kb-191 - change
		});

		jQuery('.menu-8').click(function() { // 39,40
			mostrarMenu(this, "Soporte y atención al cliente", 0, 38, 41, 55);
		});

		jQuery('.menu-9').click(function() { // 41, kb-185 - add click
			mostrarMenu(this, "Imposición en Lockers", 0, 40, 42, 55);
		});

		//Verifico que ingreso desde el popup de PAQAR HOY
		var hash = window.location.hash;

		if (hash == "#c33") {
			$("a").attr("onclick", clickc33());
		} else {
			jQuery('.menu-1').click();
		}
	});

	function actualizaMenu() {
		for (var i = 1; i <= 12; i++) { // kb-185 - 8 x 9 y < x <=
			// jQuery('.menu-'+i).css("color","#245397");
			jQuery('.menu-' + i).css("color", "#191919");
			jQuery('.menu-' + i).css("font-size", "18px");
			jQuery('.menu-' + i).css("font-family", "Gilroy-SemiBold");
			//jQuery('.menu-'+i).css("font-weight","bold");
		}
	}

	function textoActivo(e) {
		// jQuery(e).css("color","black");
		jQuery(e).css("color", "#152663");
		jQuery(e).css("font-size", "18px");
		jQuery(e).css("font-family", "Gilroy-Bold");
		// jQuery(e).css("font-weight","bold");

	}

	function mostrar(min = 0, max = 55) {
		for (var i = min; i <= max; i++) { // kb-185 - < x <=
			jQuery(".grupo" + i).show();
			for (var y = 0; y <= 11; y++) { // kb-185 - < x <=
				jQuery(".grupo" + i + "-" + y).show();
				for (var x = 0; x <= 11; x++) { // kb-185 - < x <=
					jQuery(".grupo" + i + "-" + y + "-" + x).show();
				}
			}

		}
	}

	function ocultar(min = 0, max = 55) {
		for (var i = min; i <= max; i++) { // kb-185 - < x <=
			jQuery(".grupo" + i).hide();
			for (var y = 0; y <= 11; y++) { // kb-185 - < x <=
				jQuery(".grupo" + i + "-" + y).hide();
				for (var x = 0; x <= 11; x++) { // kb-185 - < x <=
					jQuery(".grupo" + i + "-" + y + "-" + x).hide();
				}

			}
		}
	}

	function mostrarMenu(obj, titulo = "", min1 = 2, max1 = 43, min2 = 6, max2 = 55) {
		mostrar();
		actualizaMenu();
		ocultar(min = min1, max = max1);
		ocultar(min = min2, max = max2);
		jQuery(".titulo-menu").text(titulo);
		textoActivo(obj);
	}

	function clickFaq31b() { // kb-185 - add fn
		jQuery('.menu-7').click();
		jQuery('.menu-7').click();
		setTimeout(function() {
			if (jQuery('#link31b').attr("class") == "accordion-toggle collapsed")
				jQuery('#link31b').click();
		}, 250);
	}

	function clickFaqc23a() {
		jQuery('.menu-5').click();
		jQuery('.menu-5').click();
		setTimeout(function() {
			if (jQuery('#linkc23a').attr("class") == "accordion-toggle collapsed")
				jQuery('#linkc23a').click();
		}, 250);
		window.scrollTo(0, 0);
	}

	function clickFaqc36() {
		jQuery('.menu-7').click();
		jQuery('.menu-7').click();
		setTimeout(function() {
			if (jQuery('#linkc36').attr("class") == "accordion-toggle collapsed")
				jQuery('#linkc36').click();
		}, 250);
	}

	function clickFaq2b() { // kb-191 - change
		jQuery('.menu-2').click();
	}

	function clickc33() {

		jQuery('.menu-7').click();

		setTimeout(function() {
			jQuery('#linkc33').click();
		}, 200);

		window.scrollTo(0, 0);
	}


	function clickFaqc3110() {
		jQuery('.menu-3').click();
		setTimeout(function() {
			jQuery('#grupo3-1-9').click();
		}, 200);

	}

	function clickFaqcRegistrarme() {
		jQuery('.menu-1').click();
		setTimeout(function() {
			jQuery('#grupo1-2').click();
		}, 200);

	}

	function clickFaqc42() {
		jQuery('.menu-4').click();
		setTimeout(function() {
			jQuery('#grupo4-2').click();
		}, 200);

	}

	const reload = document.getElementById("reload");
	reload.addEventListener("click", (_) => {
		// el _ es para indicar la ausencia de parametros
		location.reload();
	});
</script>

<script src="{{ asset('js/register.js') }}"></script>

<link rel="stylesheet" href="{{ asset('css/faqs.css') }}" type="text/css" media="all" />


<!-- <div>
	<h1 class="" style="text-align:left; text-align: left; 	line-height: 60px; 	padding-left: 50px; font-weight:bold;">
	<span class="fa fa-fw" style="float:left;font-size:2em;vertical-align:middle;color:#aaa;margin-top:-7px; "></span>
		Preguntas frecuentes
	</h1>
</div> -->
<div class="container-fluid bg-correo-very-light-grey">
	<div class="row ">
		<div class="col offset-0 ">
			<h3 class="fw-semibold mt-3 tituloPrincipal" style="margin-left: 35px;text-align:left; text-align: left; font-weight:bold;">
				<!-- <span class="fa fa-fw" style="float:left;font-size:2em;vertical-align:middle;color:#aaa;margin-top:-7px; "></span> -->
				Preguntas frecuentes
			</h3>
		</div>
	</div>
	<div class="row" style="min-height: 650px; margin-left: 10px;">
		<div class="col-md-12 col-sm-12 col-12 row mt-4">
			<!-- <div class="col-md-12"> -->
			<div class="col-md-3 offset-0  col" style="margin-bottom:3rem; ">
				<!-- <h3>Filtrar por categoría</h3>
				<hr> -->
				<!-- <a href="#" class=" text-white" data-bs-toggle="modal" data-bs-target="#register-modal">Registrarme</a> -->
				@if (Auth::check())
				<!-- seccion bienvenido -->
				@else
				<!--  login  -->

				<!--  register  -->
				@include('mcr.register')
				@endif
				<div style="padding-left:15px ">

					<!-- <h4 class="menu menuTexto"><a style="font-size:24px ; color:black;" class="menuTexto">Menú</a></h4> -->
					<div class="menu py-1">


						<h4 class="menu"><a style="cursor:pointer;color:black;" class="menu-accordion-activo menu-1">MiCorreo</a></h4>
						<h4 class="menu"><a style="cursor:pointer;color:black;" class="menu-accordion menu-2">Configuración de cuenta</a></h4>
						<h4 class="menu"><a style="cursor:pointer;color:black;" class="menu-accordion menu-3">Servicios</a></h4>
						<h4 class="menu"><a style="cursor:pointer;color:black;" class="menu-accordion menu-4">Precios</a></h4>
						<h4 class="menu"><a style="cursor:pointer;color:black;" class="menu-accordion menu-5">Opciones de pago </a></h4>
						<h4 class="menu"><a style="cursor:pointer;color:black;" class="menu-accordion menu-6">Punto Correo </a></h4>
						<h4 class="menu"><a style="cursor:pointer;color:black;" class="menu-accordion menu-7">Contacto</a></h4>
						<!-- <h4 class="menu"><a style="cursor:pointer;" class="menu-accordion menu-10">Oficios judiciales</a></h4>
				<h4 class="menu"><a style="cursor:pointer;" class="menu-accordion menu-11">Punto Paq.ar</a></h4>
				<h4 class="menu"><a style="cursor:pointer;" class="menu-accordion menu-12">Generador de rótulos</a></h4>
				<h4 class="menu"><a style="cursor:pointer;" class="menu-accordion menu-9">Imposición en Lockers</a></h4>  
				<h4 class="menu"><a style="cursor:pointer;" class="menu-accordion menu-8">Soporte y atención al cliente</a></h4> -->
					</div>
				</div>
			</div>
			<div class="col-md-1 offset-md-0">
			</div>
			<div class="col-md-7 offset-md-0">
				<!-- <h3 class="titulo-menu">MiCorreo</h3> -->

				<!-- <h4 class="menu menuTexto "><a  class="menuTexto subTitulos">MiCorreo</a></h4> -->

				<div class="panel-group" id="accordion">
					<div class="panel panel-default panel-padre grupo1  no-float">

						<div>
							<h4 class="menu menuTexto ">
								<a class="menuTexto subTitulos">
									MiCorreo
								</a>
							</h4>
						</div>

						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseOne">

							<!-- <span class="panel-title">
								¿Qué es MiCorreo?
								</span>
								-->

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Qué es MiCorreo?
								</span>

							</div>
						</button>
						<div id="collapseOne" class="panel-collapse collapse in" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								<div class="panel-bodya">
									Nuestro canal digital ofrece la posibilidad de autogestión, realizar envíos, el seguimiento de los mismos y pagar, todo de forma online los 365 días del año.
								</div>
							</div>
							<br />

						</div>
					</div>

					<div class="panel panel-default panel-padre grupo1-2  no-float">
						<button id="grupo1-2" class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseOneTwo">
							<!-- <span class="panel-title">
								¿Qué es MiCorreo?
						</span>
						<i class="fa fa-angle-up"></i> -->
							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Cómo registrarme?
								</span>

							</div>
						</button>
						<div id="collapseOneTwo" class="panel-collapse collapse " aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								Registrate en forma online ingresando <a href="#" data-bs-toggle="modal" data-bs-target="#register-modal"><u>aquí</u></a>. Al ingresar tu CUIT o DNI damos de alta tu cuenta en nuestros sistemas para poder realizar tu factura correctamente cuando compres en el sitio. Vas a recibir un email de confirmación para validar la cuenta, recordá revisar la bandeja de correo no deseado. Apenas valides tu cuenta estarás listo para comenzar a operar con Correo Argentino.

								<br />Si no recibiste el email contactate con nuestro centro de contacto ingresando <a href="{{url('/contacto')}}"><u>aquí</u></a>.
							</div>
							<br />

						</div>
					</div>
					<!-- <div class="panel panel-default panel-padre grupo1-2  no-float">
						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseOneTwo">
							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Cómo registrarme?

								</span>
								<i class="fa fa-angle-up"></i>

							</div>

						</button>
						<div id="collapseOneTwo" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body"></div>
							Registrate en forma online ingresando <a href="#" data-bs-toggle="modal" data-bs-target="#register-modal">aquí</a>. Al ingresar tu CUIT o DNI damos de alta tu cuenta en nuestros sistemas para poder realizar tu factura correctamente cuando compres en el sitio. Vas a recibir un email de confirmación para validar la cuenta, recordá revisar la bandeja de correo no deseado. Apenas valides tu cuenta estarás listo para comenzar a operar con Correo Argentino.

							Si no recibiste el email contactate con nuestro centro de contacto ingresando <a href="{{url('/contacto')}}">aquí</a>.
						</div>
						<br />
					</div> -->


					<div class="panel panel-default panel-padre grupo1-3  no-float">
						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseOnethree">
							<!-- <span class="panel-title">
								¿Qué es MiCorreo?
						</span>
						<i class="fa fa-angle-up"></i> -->
							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Cómo me integro?
								</span>

							</div>
						</button>

						<div id="collapseOnethree" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								Si vendés online o trabajás con plataformas eCommerce podés generar tus envíos, pagarlos o imprimir tus rótulos integrándote a nuestra plataforma online MiCorreo.<br>

								También, podés integrar tus propios sistemas (ERP) y resolver todo desde tu plataforma utilizando nuestras API’s de PAQ.AR.

								<a href="{{url('/primeros-pasos')}}"><u>Integráte</u></a>
								<div class="panel-group" id="collapsHijo">

									<div class="panel panel-default  grupo1-4  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo" href="#collapseOneThreeOne">
											<!-- <span class="panel-title">
													¿Qué es MiCorreo?
											</span>
											 -->
											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													¿Qué es una API?
												</span>

											</div>
										</button>
										<div id="collapseOneThreeOne" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body" style="width: 520px; text-align: justify;">
												Una API o interfaz de programación de aplicaciones es un conjunto de definiciones y protocolos que se usa para diseñar e integrar el software de las aplicaciones.
											</div>
											<div class="panel-body" style="width: 620px">
												Beneficios:
												<ul>
													<li>Optimizás tus tiempos de desarrollo.</li>
													<li>Simplificás tus procesos. </li>
													<li>Ampliás las funcionalidades y servicios de tu tienda. </li>
													<li>Mejorás la experiencia de compra de tus clientes. </li>
												</ul>
											</div>
											<br />
										</div>
									</div>
									<div class="panel panel-default  grupo1-5  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo" href="#collapseOneThreeTwo">
											<!-- <span class="panel-title">
													¿Qué es MiCorreo?
											</span>
											 -->
											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													¿Tengo que registrarme previamente?
												</span>

											</div>
										</button>
										<div id="collapseOneThreeTwo" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body" style="width: 520px; text-align: justify;">
												Sí. Nuestros ambientes requieren que cuentes con credenciales para conectar con las API´s que podrás gestionar con un ejecutivo comercial. Mientras avanzamos con el alta, podés descargarte todos los manuales y comenzar tus desarrollos.<br />
												¡Completá tus datos <a href="{{url('/contact')}}"><u>aquí</u></a> y nos comunicaremos con vos!
											</div>
											<br />
										</div>
									</div>

									<div class="panel panel-default  grupo1-6  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo" href="#collapseOneThreeThree">
											<!-- <span class="panel-title">
													¿Qué es MiCorreo?
											</span>
											<i class="fa fa-angle-up"></i> -->
											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													¿Tiene costo la integración?
												</span>

											</div>
										</button>
										<div id="collapseOneThreeThree" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body">
												No. La integración es gratuita y sólo pagás por cada envío que realices.
											</div>
											<br />
										</div>
									</div>


								</div>
							</div>
							<br />
							<br />
						</div>
					</div>
					<!-- <hr> -->

					<div class="panel panel-default panel-padre grupo2-1" style="display: none;">

						<div>
							<h4 class="menu menuTexto ">
								<a class="menuTexto subTitulos">
									Configuración de cuenta
								</a>
							</h4>
						</div>

						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="cerrado" data-parent="#accordion" href="#collapseTwo">
							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									Mis datos
								</span>

							</div>
						</button>
						<div class="panel-collapse collapse" id="collapseTwo">
							<div class="panel-body">

								<div id="collapsHijo2">
									<div class="panel panel-default  grupo2-1-1  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo2" href="#collapseTwoOOne">
											<!-- <span class="panel-title">
													¿Qué es MiCorreo?
											</span>
											<i class="fa fa-angle-up"></i> -->
											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													Mi ID de cliente
												</span>

											</div>
										</button>
										<div id="collapseTwoOOne" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body" style="width: 550px; text-align: justify;">
												<!-- Para conocer cuál es el tuyo, ingresá desde "Mi Cuenta" > "Mi Perfil" > "Información de la cuenta" > "Datos de facturación". También, lo tenés disponible en el margen superior izquierdo del panel. -->
												El ID de cliente es el número con el cual te identificamos como nuestro cliente. Te será
												útil en caso de que te comuniques con nosotros.
												Para conocer cuál es el tuyo, ingresá desde "Mi Cuenta">"Mi Perfil">"Información de la
												cuenta">"Datos de facturación". También, lo tenés disponible en el margen superior
												izquierdo del panel.
											</div>
											<br />
										</div>
									</div>
									<div class="panel panel-default  grupo2-1-2  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo2" href="#collapseTwoOTwo">
											<!-- <span class="panel-title">
													¿Qué es MiCorreo?
											</span>
											<i class="fa fa-angle-up"></i> -->
											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													Cambio de nombre de usuario
												</span>

											</div>
										</button>
										<div id="collapseTwoOTwo" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body" style="width: 550px; text-align: justify;">
												Podés cambiar el nombre y/o apellido de tu usuario desde “Mi Cuenta” > ”Mi perfil” > ”Información de cuenta”.
											</div>
											<br />
										</div>
									</div>

									<div class="panel panel-default  grupo2-1-3  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo2" href="#collapseTwoOThree">
											<!-- <span class="panel-title">
													¿Qué es MiCorreo?
											</span>
											<i class="fa fa-angle-up"></i> -->
											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													Cambio de contraseña
												</span>

											</div>
										</button>
										<div id="collapseTwoOThree" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body" style="width: 550px; text-align: justify;">
												Podés cambiar tu contraseña desde "Mi Cuenta" > "Mi Perfil" > "Contraseña".
												Recordá que debés ingresar tu contraseña actual. En caso de no recordarla, podés recuperarla seleccionando "¿Olvidaste tu contraseña?" antes de iniciar sesión.

											</div>
											<br />
										</div>
									</div>

									<div class="panel panel-default  grupo2-1-5  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo2" href="#collapseTwoOFour">
											<!-- <span class="panel-title">
													¿Qué es MiCorreo?
											</span>
											<i class="fa fa-angle-up"></i> -->
											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													Actualizar datos de facturación
												</span>

											</div>
										</button>
										<div id="collapseTwoOFour" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body" style="width: 550px; text-align: justify;">
												Los datos fiscales o impositivos utilizados para el alta como nuestro cliente y la realización de facturas, son provistos por AFIP. En caso de haber algún error deberás realizar los trámites correspondientes en dicha entidad.
												<br />Ante cambios o actualizaciones en alguno de los datos que figuran en AFIP, deberás
												actualizarlos en nuestros sistemas ingresando desde "Mi Cuenta">"Mi Perfil">
												"Información de la cuenta"> "Datos de facturación" y presionando el botón “Actualizar
												datos impositivos”.
											</div>
											<br />
										</div>
									</div>


									<div class="panel panel-default  grupo2-1-5  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo2" href="#collapseTwoOFive">
											<!-- <span class="panel-title">
													¿Qué es MiCorreo?
											</span>
											<i class="fa fa-angle-up"></i> -->
											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													Agregar dirección alternativa
												</span>

											</div>
										</button>
										<div id="collapseTwoOFive" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body" style="width: 550px;  text-align: justify;">
												Podés agregar direcciones alternativas desde "Mi Cuenta" > “Mi perfil” > “Configuraciones” > "Domicilios"; generar una dirección diferente a la fiscal y otra específica para pickup.

											</div>
											<br />
										</div>
									</div>

								</div>
							</div>
							<br />
						</div>
					</div>

					<div class="panel panel-default panel-padre grupo2-2" style="display: none;">
						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="cerrado" data-parent="#accordion" href="#collapseTwoTwo">
							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									Usuarios adicionales
								</span>

							</div>
						</button>
						<div class="panel-collapse collapse" id="collapseTwoTwo">
							<div class="panel-body">

								<div id="collapsHijo2-2">
									<div class="panel panel-default  grupo2-2-1  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo2-2" href="#collapseTwoTwoOne">
											<!-- <span class="panel-title">
														¿Qué es MiCorreo?
												</span>
												<i class="fa fa-angle-up"></i> -->
											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													Agregar/eliminar usuarios adicionales
												</span>

											</div>
										</button>
										<div id="collapseTwoTwoOne" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body" style="width: 550px; text-align: justify;">
												Podés agregar usuarios adicionales para que ellos mismos gestionen, carguen, paguen y hagan el seguimiento de los envíos sin necesidad de generar varias cuentas y que todo sea facturado a tu empresa.
												</br>
												<!-- Para generar nuevos usuarios adicionales o administrar los ya generados, debés desplegar el menú donde figura tu nombre y seleccionar la opción “Agregar usuarios”. En “Nuevo usuario” completá los datos necesarios, elegí el tipo de rol que deseás que tenga y se enviará un email al correo electrónico indicado para activarlo. -->
												Generá nuevos usuarios adicionales o
												administrá los ya generados, desde "Mi
												Cuenta">“Agregar usuarios”. En “Nuevo
												usuario” completá los datos necesarios, elegí el
												tipo de rol que deseás que tenga y se enviará
												un email al correo electrónico indicado para
												activarlo.
												<br />Los tipos de rol son:

												<br />- Operador con pago: posee todas las funcionalidades y puede pagar los envíos con saldo o tarjeta de crédito.
												<br />- Operador sin pago: posee todas las funcionalidades, pero no puede pagar los envíos.
											</div>
											<br />
										</div>
									</div>
									<div class="panel panel-default  grupo2-2-2  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo2-2" href="#collapseTwoTwoTwo">
											<!-- <span class="panel-title">
														¿Qué es MiCorreo?
												</span>
												<i class="fa fa-angle-up"></i> -->
											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													Cambiar rol de usuarios adicionales
												</span>

											</div>
										</button>
										<div id="collapseTwoTwoTwo" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body" style="width: 550px; text-align: justify;">
												Podés cambiar el rol de tus usuarios adicionales desde "Mi Cuenta" > “Agregar Usuarios” > ”Mis
												Usuarios”; en la columna "Cambiar Rol" eligí el que quieras otorgarle.
											</div>
											<br />
										</div>
									</div>

									<div class="panel panel-default  grupo2-2-3  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo2-2" href="#collapseTwoTwoThree">
											<!-- <span class="panel-title">
														¿Qué es MiCorreo?
												</span>
												<i class="fa fa-angle-up"></i> -->
											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													Desactivar/activar usuarios adicionales
												</span>

											</div>
										</button>
										<div id="collapseTwoTwoThree" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body" style="width: 550px; text-align: justify;">
												Desde "Mi Cuenta" > "Agregar usuarios" > "Mis Usuarios", en la columna "Acciones”
												podés activar o desactivar tus usuarios adicionales.
											</div>

										</div><br />
									</div>

								</div><br />
							</div>

						</div>
					</div>

					<!-- <div class="panel panel-default grupo3">
						<button data-toggle="collapse" data-parent="#accordion" data-estado="cerrado" href="#collapseThree" class="mi-boton panel-heading accordion-toggle">
							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Por qué debo ingresar mi CUIT / DNI para registrarme?
								</span>
								<i class="fa fa-angle-down"></i>
							</div>
							</span>
						</button>
						<div id="collapseThree" class="panel-collapse collapse">
							<div class="panel-body">
								Al ingresar tu CUIT o DNI damos de alta tu cuenta en nuestros sistemas para poder realizar tu factura correctamente cuando compres en el sitio.
							</div>
						</div>
					</div>

					<div class="panel panel-default grupo4">
						<button class="panel-heading mi-boton" data-toggle="collapse" data-parent="#accordion" href="#c4">
							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									No me llega el email de confirmación, ¿qué hago?

								</span>
								<i class="fa fa-angle-down"></i>

						</button>
						<div id="c4" class="panel-collapse collapse">
							<div class="panel-body">
								El envío del email de confirmación puede demorar unos minutos. Revisá la carpeta de Spam o Correo no deseado.
								En caso de no recibirlo contactate con nuestro centro de contacto ingresando <a href="{{ url('contacto') }}">aquí</a>.
							</div>
						</div>
					</div>

					<div class="panel panel-default grupo5">
						<button class="panel-heading mi-boton" data-toggle="collapse" data-parent="#accordion" href="#c5">
							<div style="display: flex; justify-content: space-between; align-items: center;">

								<span class="panel-title">
									Mi ID de cliente
								</span>
								<i class="fa fa-angle-down"></i>
							</div>
						</button>
						<div id="c5" class="panel-collapse collapse">
							<div class="panel-body">
								El ID de cliente es el número con el cual te identificamos como nuestro cliente. Te será útil en caso de que te comuniques con nosotros. <br />
								Para conocer cuál es el tuyo ingresá a “Mi perfil” y seleccioná la solapa “Datos adicionales”.
							</div>
						</div>
					</div> -->
					<div class="panel panel-default panel-padre grupo3-1" style="display: none;">

						<div>
							<h4 class="menu menuTexto ">
								<a class="menuTexto subTitulos">
									Servicios
								</a>
							</h4>
						</div>

						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="cerrado" data-parent="#accordion" href="#collapseThreeOne">
							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									PAQ.AR
								</span>

							</div>
						</button>
						<div class="panel-collapse collapse" id="collapseThreeOne">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								Es nuestro nuevo servicio de envíos eCommerce que potenciará tus ventas. Vendé sin distancias con información online durante todo el envío. Además, contás con la posibilidad de gestionar todos tus envíos desde donde quieras los 365 días del año.

							</div>

							<div class="panel-body">
								<div class="panel " id="collapsHijo3-1-1">
									<div class="panel panel-default  grupo3-1-1  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-1-1" href="#collapseThreeOneOne">

											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													Características 
												</span>

											</div>
										</button>
										<div id="collapseThreeOneOne" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body">
												<div class="panel " id="collapsHijo3-1-2">
													<div class="panel panel-default  grupo3-1-2  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-1-2" href="#collapseThreeOneTwo">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	Estándar de entrega
																</span>

															</div>
														</button>
														<div id="collapseThreeOneTwo" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 500px; text-align: justify;">
																PAQ.AR Clásico: Tu envío llegará al destinatario en 2 a 5 días hábiles desde su imposición, según origen y destino.
																<br />PAQ.AR Expreso: Tu envío llegará al destinatario en 1 a 3 días hábiles desde su imposición, según origen y destino.
																<br />PAQ.AR Hoy: Tu envío llegará al destinatario, en el mismo día de su imposición, de lunes a viernes hasta las 21 hs y según las zonas habilitadas para el servicio. Para más información, consultá<a href="{{url('/terminosycondiciones')}}"><u> Términos y Condiciones</u></a>
																<br />Para envíos PESADOS el estándar de entrega en el servicio podrá sufrir una ampliación de hasta 48hs. Para conocer qué envíos son considerados pesados, hacé <a href="{{url('/infopaqarpymes')}}"><u>click aquí.</u></a> 
															</div>
															<br />
														</div>
													</div>


													<div class="panel panel-default  grupo3-1-3  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-1-2" href="#collapseThreeOneThree">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	Modalidades de entrega
																</span>

															</div>
														</button>
														<div id="collapseThreeOneThree" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 500px; text-align: justify;">
																La entrega de paquetes se hace únicamente a través de nuestros más de 4000 puntos habilitados en todo el país, los cuales incluye nuestras sucursales, Puntos PAQ.AR y domicilio.
															</div>
															<br />
														</div>
													</div>

													<div class="panel panel-default  grupo3-1-4  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-1-2" href="#collapseThreeOneFor">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	Modalidades de admisión
																</span>

															</div>
														</button>
														<div id="collapseThreeOneFor" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 500px; text-align: justify;">
																Clásico y Expreso: La recepción de paquetes se hace únicamente a través de nuestros más de 2000 puntos habilitados en todo el país, los cuales incluye nuestras sucursales, lockers y Puntos PAQ.AR.
																<br />Hoy: La recepción de paquetes de hace únicamente a través de pickup a domicilio.
															</div>
															<br />
														</div>
													</div>

													<div class="panel panel-default  grupo3-1-5  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-1-2" href="#collapseThreeOneFive">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	¿Cómo imponer en locker?
																</span>

															</div>
														</button>
														<div id="collapseThreeOneFive" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 500px; text-align: justify;">
																Paso a paso imposición de envíos en SmartLockers:<br />

																<ol class="m-0">
																	<li>Imprimí el rótulo del envío y pegalo en el paquete de forma prolija. Si tenés dudas de cómo embalar el paquete ingresá <a href="https://www.correoargentino.com.ar/servicios/paqueteria/condiciones-de-embalaje"><u>aquí</u></a>.</li>


																	<li>Acercate, con el envío listo para su entrega, al locker seleccionado para el despacho del envío.</li>
																	<li>Una vez que estás frente a la pantalla del locker para comenzar podés:
																		<ol type="a">
																			<li>Escanear el código de barras que está impreso en el rótulo.</li>
																			<li>En caso de que el lector del locker NO reconozca el código de barras, ingresá de forma manual los números del código de barras.</li>
																		</ol>
																	</li>
																	<li>Depositá el paquete en el box, donde la puerta del locker deberá estar abierta.</li>
																	<li>Cerrá la puerta del box y finalizá el proceso. </li>
																</ol>

																Observaciones:
																<ul class="linea">
																	<li>Recordá ingresar sólo 1(un) envío en cada box. </li>
																	<li>No te olvides que tenés 24hs para depositar tus envíos en el Locker seleccionado.</li>
																	<li>Tus envíos deben contar con su rótulo correspondiente, de lo contrario serán RECHAZADOS.</li>
																	<li>En caso de no poder realizar el envío desde el locker seleccionado, podés acercarte a la sucursal más cercana para realizarlo. </li>
																	<li>Tamaños de lockers disponibles: </li>
																</ul>
																<table border="1" borderColor="silver" width="100%" class="tablaFaqs">
																	<tr>
																		<th class="colFaqs" style="padding:2px;">Tamaño</th>
																		<th class="colFaqs" style="padding:2px;">Alto</th>
																		<th class="colFaqs" style="padding:2px;">Largo</th>
																		<th class="colFaqs" style="padding:2px;">Ancho</th>
																	</tr>
																	<tr>
																		<td class="colFaqs" style="padding:2px;">XS</td>
																		<td class="colFaqs" style="padding:2px;text-align:right;">8,50</td>
																		<td class="colFaqs" style="padding:2px;text-align:right;">52,00</td>
																		<td class="colFaqs" style="padding:2px;text-align:right;">14,00</td>
																	</tr>
																	<tr>
																		<td class="colFaqs" style="padding:2px;">S</td>
																		<td class="colFaqs" style="padding:2px;text-align:right;">5,50</td>
																		<td class="colFaqs" style="padding:2px;text-align:right;">52,00</td>
																		<td class="colFaqs" style="padding:2px;text-align:right;">32,00</td>
																	</tr>
																	<tr>
																		<td class="colFaqs" style="padding:2px;">M</td>
																		<td class="colFaqs" style="padding:2px;text-align:right;">14,00</td>
																		<td class="colFaqs" style="padding:2px;text-align:right;">52,00</td>
																		<td class="colFaqs" style="padding:2px;text-align:right;">32,00</td>
																	</tr>
																	<tr>
																		<td class="colFaqs" style="padding:2px;">L</td>
																		<td class="colFaqs" style="padding:2px;text-align:right;">31,00</td>
																		<td class="colFaqs" style="padding:2px;text-align:right;">52,00</td>
																		<td class="colFaqs" style="padding:2px;text-align:right;">32,00</td>
																	</tr>
																	<tr>
																		<td class="colFaqs" style="padding:2px;">XL</td>
																		<td class="colFaqs" style="padding:2px;text-align:right;">68,00</td>
																		<td class="colFaqs" style="padding:2px;text-align:right;">52,00</td>
																		<td class="colFaqs" style="padding:2px;text-align:right;">32,00</td>
																	</tr>
																</table>
																<!-- <div style="color: red">*Servicio no disponible momentáneamente.</div> -->
																<div>*Servicio no disponible momentáneamente.</div>
															</div>
															<br />
														</div>
													</div>


													<div class="panel panel-default  grupo3-1-6  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-1-2" href="#collapseThreeOneSix">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	Pickup – Colecta
																</span>

															</div>
														</button>
														<div id="collapseThreeOneSix" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 500px; text-align: justify;">
																Si querés que pasemos a retirar tus envíos podrás gestionarlo desde “Mi Cuenta” > “Mi perfil” > “Configuraciones” > “Domicilios”. Acá tenés que cargar tu dirección y franja horaria que más te convenga (por la mañana o por la tarde). Los días de pickup son de lunes a viernes. Una vez que avances, revisaremos si tu dirección se encuentra dentro de las zonas alcanzadas por Correo Argentino y te informaremos si es factible brindarte este servicio. En caso de que no sea posible y contás con otra dirección, podes probar cambiándola y comenzará el proceso nuevamente.
																<br />Una vez confirmado y abonado, un transporte pasa a buscar tus envíos por la dirección cargada.<br /> <!-- Redireccionamiento a otro acordeon -->
																Consultá el precio del servicio y las bonificaciones vigentes desde <a href="#collapseFourTwo" onclick="clickFaqc42();"> aquí</a>.
																<br /><!-- (hipervínculo: FAQs 4.2 Precio Pickup)  -->
																Los días de pickup de PAQ.AR hoy, son de lunes a viernes desde las 13 hs y sin costo adicional.
															</div>
															<br />
														</div>
													</div>


													<div class="panel panel-default  grupo3-1-7  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-1-2" href="#collapseThreeOneSeven">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	Alcance
																</span>

															</div>
														</button>
														<div id="collapseThreeOneSeven" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 500px; text-align: justify;">
																Clásico y Expreso: El alcance es nacional. Podés realizar tus envíos desde y hacia cualquier parte de Argentina.<br />
																Hoy: El alcance es CABA y AMBA.<br />
																*Puede sufrir modificaciones según disponibilidad del servicio, para más información, consultá términos y condiciones, apartado <a href="{{url('/infopaqarpymes')}}"><u>"Descripción del producto"</u></a>.
															</div>
															<br />
														</div>
													</div>


													<div class="panel panel-default  grupo3-1-8  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-1-2" href="#collapseThreeOneEight">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	Promociones
																</span>

															</div>
														</button>
														<div id="collapseThreeOneEight" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 500px; text-align: justify;">
																Las promociones se canjean previo a la carga
																de un envío. Ingresá tu cupón desde “Mi
																Cuenta”>"Mi Perfil"> "Mis promociones".
																<br />
																La carga del cupón se realiza una única vez por promoción y aplica sobre la fecha de vigencia establecida en los términos y condiciones.
															</div>
															<br />
														</div>
													</div>

													<div class="panel panel-default  grupo3-1-9  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-1-2" href="#collapseThreeOneNine">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	Peso y medidas máximas permitidas
																</span>

															</div>
														</button>
														<div id="collapseThreeOneNine" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 490px; text-align: justify;">
																Tu envío puede pesar hasta 50 kilos para ser admitido.
																Las medidas máximas permitidas son hasta 300 cm sumando
																largo, ancho y alto (ninguno mayor a 200 cm).<br />
																Si querés conocer las condiciones de embalaje ingresa <a href="https://www.correoargentino.com.ar/servicios/paqueteria/condiciones-de-embalaje"><u>aquí</u></a>.
																<br />
																Nota: Es importante que peses cuidadosamente tu paquete antes de llevarlo a la sucursal dado que podría ser rechazado por  <a href="#collapseThreeOneTen" onclick="clickFaqc3110();"><u>Diferencia de peso</u></a>.
																<br />
																Para envíos que cumplan con alguna de estas características el estándar de entrega podría sufrir un agregado de hasta 48 hs. por tratarse de envíos voluminosos(*):
																<ul class="linea m-0">
																	<li>Mayores a 30 kg reales y menores a 50 kg reales.</li>
																	<li>Más de 120 cm alguno de sus lados.</li>
																	<li>Más de 200 cm sumadas las tres dimensiones (largo, ancho y alto).</li>
																</ul>
																(*) Te aconsejamos seleccionar sucursales de Correo como puntos de admisión y/o entrega para estos envíos.
																</br>En estos casos, para el cálculo de peso volumétrico se tomarán en cuenta dichos factores para aforar de distinta manera que a un envío de medidas y pesos menores a los mencionados anteriormente.
																</br>Si no se informaron correctamente los valores de las dimensiones, Correo puede verificar las dimensiones y pesos reales en cualquier etapa del proceso y facturar los kg adicionales que surgen del control para que sean abonados.
															</div>
															<br />
														</div>
													</div>


													<div class="panel panel-default  grupo3-1-10  no-float ml-4" style="margin-left: 4em;">
														<button id="grupo3-1-9" class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-1-2" href="#collapseThreeOneTen">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	Diferencia de peso </span>

															</div>
														</button>
														<div id="collapseThreeOneTen" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 490px; text-align: justify;">
																Para aquellos casos donde el peso informado del paquete no coincida con el peso real podrás:

																<br>
																<ul>
																	<li>Reacondicionar tu paquete.</li>
																	<li>Cancelar la preimposición y generar un nuevo envío con el peso correcto. Al cancelar la preimposición te reintegraremos el importe en tu saldo.</li>
																	<li>Abonar la diferencia por kg excedente en las sucursales al momento de la admisión.</li>
																</ul>
															</div>
															<br />
														</div>
													</div>


													<div class="panel panel-default  grupo3-1-11  no-float ml-4" style="margin-left: 4em;">
														<button id="grupo3-1-9" class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-1-2" href="#collapseThreeOneEleven">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	Condiciones de entrega y plazo de guarda </span>

															</div>
														</button>
														<div id="collapseThreeOneEleven" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 490px; text-align: justify;">
																<!-- Entregas a domicilio: se realiza a cualquier persona mayor de 16 años, que se encuentre en el domicilio del destinatario. La entrega es bajo firma del receptor o persona autorizada consignando fecha y hora.
																<br />
																<br />
																<b><u>PAQ.AR Clásico:</u></b> realizaremos una visita. De no concretarse la entrega, el envío aguardará en sucursal 5 días hábiles (ver condiciones de entrega para Sucursal)
																<br />
																<br />
																<b><u>PAQ.AR Expreso:</u></b> realizaremos dos visitas. De no concretarse la entrega, el envío aguardará en sucursal 5 días hábiles (ver condiciones de entrega para Sucursal)
																<br />
																<br />
																<b><u>PAQ.AR Hoy:</u></b> realizaremos una visita el mismo día de la imposición del envío. De no concretarse la entrega, realizaremos otro intento de entrega al día siguiente, y de no ser efectiva esta última, el envío aguardará en sucursal 5 días hábiles (ver condiciones de entrega para sucursal).
																<br />
																<br />
																Entregas en sucursales o Puntos PAQ.AR:Deberá presentar la autorización completa y junto con la siguiente documentación:
																<br />
																<br />
																<ol type="a">
																	<li>Al destinatario: con su documento de identidad</li>
																	<li>A representantes legales: con documento de identidad, o Acta de escribano público.</li>
																	<li>Personal autorizado por el destinatario: documento propio y una copia del documento del destinatario.</li>
																	<li>A persona autorizada para retirar envíos consignados a empresa: con autorización para retirar correspondencia de la empresa y documento de identidad propio, o registro de firma. </li>
																</ol>
																Con esta modalidad de entrega, el cliente tendrá 5 días hábiles para retirar su envío. Caso contrario, será devuelto al remitente.
																<br />
																<br />
 																Para entrega en Lockers:
																<br />
																<br />
																El cliente que elija recibir su compra por este medio, recibirá por mail un código QR o alfanumérico que usara para poder obtener su paquete. Este código deberá colocarlo en la pantalla del locker, y automáticamente se abrirá la puerta del box que contiene su producto.
																<br />
																<br />
																Con esta modalidad de entrega, el cliente tendrá los siguientes plazos para retirar su envío (según producto):
																<br />
																<br />
																Paq.ar Clásico: 48hs.
																<br />
																Paq.ar Expreso: 96hs.
																<br />
																<br />
																En caso de no retirarlo, el paquete volverá al remitente
																<br />
																<br />
 																Para facilitarle la información al destinatario, incorporamos una Guía para retirar los envíos.
																<br />
																<br />
																<center>
																	<a {{--href="guia-para-retiro-de-envios"--}} href="https://www.correoargentino.com.ar/MiCorreo/public/files/guia-para-retiro-de-envios.pdf?20230811130919" target="_blank"><img style="width:50px;height:50px;margin-bottom:4px;" src="data:image/png;base64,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" /><br />Descargar Guia</a>
																</center>
																<br />

															</div>
															<br /> -->

																Entrega a domicilio
																</br>
																Puede recibir el envío cualquier persona mayor de 16 años con documento de identidad.

																<ul class="linea m-0">
																	<li>PAQ.AR Clásico: Realizaremos 1 visita. De no concretarse la entrega, el envío aguardará en sucursal 5 días hábiles (ver condiciones de entrega para sucursal).</li>
																	<li>PAQ.AR Expreso: Realizaremos 2 visitas. De no concretarse la entrega, el envío aguardará en sucursal 5 días hábiles (ver condiciones de entrega para sucursal)</li>
																	<li>PAQ.AR Hoy: Realizaremos 1 visita el mismo día de la imposición del envío. De no concretarse la entrega, realizaremos otro intento de entrega al día siguiente y, de no ser efectiva esta última, el envío aguardará en sucursal 5 días hábiles (ver condiciones de entrega para sucursal).</li>
																</ul>

																</br>
																Entrega en sucursales o puntos PAQ.AR
																</br>
																Presentar la autorización completa junto con la siguiente documentación:
																<ol type="a" class="m-0">
																	<li>Al destinatario: con su documento de identidad</li>
																	<li>A representantes legales: con documento de identidad, o Acta de escribano público.</li>
																	<li>Personal autorizado por el destinatario: documento propio y una copia del documento del destinatario.</li>
																	<li>A persona autorizada para retirar envíos consignados a empresa: con autorización para retirar correspondencia de la empresa y documento de identidad propio, o registro de firma. </li>
																</ol>
																Con esta modalidad de entrega, tenés 5 días hábiles para retirar tu envío. Caso contrario, será devuelto al remitente.
																</br>
																</br>
																Entrega en lockers(*):
																</br>
																Recbirás por mail un código QR o alfanumérico para poder obtener su paquete. Deberás colocar el código en la pantalla del locker, y automáticamente se abrirá la puerta del box que contiene su producto.
																</br>
																Con esta modalidad de entrega, tenés los siguientes plazos para retirar su envío (según producto):
																<ul class="linea m-0">
																	<li> PAQ.AR Clásico: 48 hs</li>
																	<li>PAQ.AR Expreso: 96 hs.</li>
																</ul>
																En caso de no retirarlo, el paquete volverá al remitente
																</br>
																(*) Servicio no disponible momentáneamente.

																<br />
																Para facilitarte la información incorporamos una guía para retiro de envíos:
																<br />
																<br />

																<center>
																	<a {{--href="guia-para-retiro-de-envios"--}} href="https://www.correoargentino.com.ar/MiCorreo/public/files/guia-para-retiro-de-envios.pdf?20230811130919" target="_blank"><img style="width:50px;height:50px;margin-bottom:4px;" src="data:image/png;base64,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" /><br />Descargar Guia</a>
																</center> <br />
															</div>

														</div>
													</div>

													<div class="panel panel-default  grupo3-1-12  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-1-2" href="#collapseThreeOneTwelve">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	Peso volumétrico </span>

															</div>
														</button>
														<div id="collapseThreeOneTwelve" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 490px; text-align: justify;">
																Se define como peso volumétrico a la referencia que se utiliza para calcular el rango de peso de los envíos cuando el mismo es voluminoso, a pesar de ser liviano. <br />
																Para establecer el rango de peso de los envíos se debe comparar el peso volumétrico y el peso real, tomando el mayor de los dos para determinar el rango tarifario al que pertenece el envío. <br />
																El peso volumétrico se calcula multiplicando las dimensiones del paquete y dividiéndolas por el coeficiente de aforo.<br />
																En el caso de cajas o paquetes con bordes irregulares, se considerarán a los mismos como si estuvieran dentro de una caja o paquete con forma de prisma y se aforará con dichas medidas, ya que son cálculos automáticos en los que no intervienen personas para definir la tarifa.
															</div>
															<br />
														</div>
													</div>
												</div>
											</div>
											<br />
										</div>
									</div>


									<div class="panel panel-default  grupo3-2-0  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-1-1" href="#collapseThreeTwoCero">

											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													Gestión y seguimiento de envíos
												</span>

											</div>
										</button>
										<div id="collapseThreeTwoCero" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body">
												<div class="panel " id="collapsHijo3-2-1">
													<div class="panel panel-default  grupo3-2-1  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-2-1" href="#collapseThreeTwoOne">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	¿Cómo genero un envío?
																</span>

															</div>
														</button>
														<div id="collapseThreeTwoOne" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 490px; text-align: justify;">
																Seleccioná “Nuevo envío” desde el menú superior.
																Los datos del remitente están precargados pero, si necesitás, podés editarlos desde el resumen. Si es la primera vez que realizás un envío, tenés que completar los datos solicitados para el remitente.
																<br />Ingresá las medidas, peso y contenido del paquete.
																<br />Por último, cargá los datos del destino para que el paquete llegue al destinatario correctamente y seleccioná el tipo de entrega que preferís.
																Presioná “Guardar” para poder pagarlo luego.
															</div>
															<br />
														</div>
													</div>


													<div class="panel panel-default  grupo3-2-2  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-2-1" href="#collapseThreeTwoTwo">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	¿Qué son los envíos pendientes?
																</span>

															</div>
														</button>
														<div id="collapseThreeTwoTwo" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 490px; text-align: justify;">
																Los envíos pendientes son aquellos que cargaste y todavía no fueron pagados. Estos envíos pueden duplicarse o modificarse todas las veces que sea necesario.
																<br />Para pagarlos sólo tenés que seleccionar el envío y hacer click en “Cotizar”.
															</div>
															<br />
														</div>
													</div>

													<div class="panel panel-default  grupo3-2-3  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-2-1" href="#collapseThreeTwoThree">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	¿Qué hago luego de pagar un envío?
																</span>

															</div>
														</button>
														<div id="collapseThreeTwoThree" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 490px; text-align: justify;">
																En la confirmación de pago, tenés un acceso rápido para imprimir las etiquetas de los envíos abonados.
																<br />Desde “Mis envíos>Pagados” tenés la opción para imprimir la etiqueta que debés pegar en el paquete para que sea admitido por Correo Argentino. Seleccioná el o los envíos que necesitás y presioná el botón “Generar rótulo”.
																<br />Nota: Es importante que utilices la etiqueta que te proporcionamos luego del pago, dado que de otra forma no será admitido en la sucursal.
															</div>
															<br />
														</div>
													</div>

													<div class="panel panel-default  grupo3-3-4  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-2-1" href="#collapseThreeTwoFour">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	¿Qué es una pre imposición?
																</span>

															</div>
														</button>
														<div id="collapseThreeTwoFour" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 490px; text-align: justify;">
																Las preimposiciones se generan una vez que pagaste el envío y se generó el TN (Tracking Number o número de seguimiento).
																<br />Como su nombre lo indica, es un estado previo a la imposición o a la admisión del paquete para su envío. Gracias a la preimposición nosotros sabemos las características del envío antes de que lo despaches en la sucursal o lo pasemos a retirar.
																<br />Los envíos permanecen en este estado 30 días como máximo. Una vez que caducan, se cancelan automáticamente y el dinero pagado por el envío es devuelto a tu saldo.
															</div>
															<br />
														</div>
													</div>


													<div class="panel panel-default  grupo3-2-5  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-2-1" href="#collapseThreeTwoFive">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	Seguimiento de envíos
																</span>

															</div>
														</button>
														<div id="collapseThreeTwoFive" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 490px; text-align: justify;">
																Podés consultar el estado de tus envíos desde “Mis envíos”>”Pagados” presionando el ícono de “acciones” y seleccionando la opción “Seguimiento”.
															</div>
															<br />
														</div>
													</div>


													<div class="panel panel-default  grupo3-2-6  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-2-1" href="#collapseThreeTwoSix">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	¿Cómo ver más envíos?
																</span>

															</div>
														</button>
														<div id="collapseThreeTwoSix" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 490px; text-align: justify;">
																Para ver la totalidad de tus envíos pendientes utilizá la barra lateral para deslizarte sobre el listado.<br />
																Tus envíos pagados y los envíos de usuarios se encuentran paginados. Debajo del listado tenés las opciones para ir cambiando de página. También, tenés disponibles filtros de visualización para agilizar la búsqueda de tus envíos.

															</div>
															<br />
														</div>
													</div>


													<div class="panel panel-default  grupo3-2-7  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-2-1" href="#collapseThreeTwoSeven">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	Carga masiva de envíos
																</span>

															</div>
														</button>
														<div id="collapseThreeTwoSeven" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 490px; text-align: justify;">
																Para realizar cargas masivas mediante un archivo .csv tenés que seleccionar “Nuevo Envío” > ”solapa Masivo” y seguir las instrucciones detalladas.
															</div>
															<br />
														</div>
													</div>

													<div class="panel panel-default  grupo3-2-8  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-2-1" href="#collapseThreeTwoEight">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	Envíos cargados por usuarios adicionales
																</span>

															</div>
														</button>
														<div id="collapseThreeTwoEight" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 490px; text-align: justify;">
																Los usuarios adicionales pueden cargar y/o pagar envíos de acuerdo al perfil asignado. La cuenta principal puede gestionar y tomar control de los envíos generados por los usuarios adicionales desde “Mis envíos”>“Envíos de usuarios”.
															</div>
															<br />
														</div>
													</div>


													<div class="panel panel-default  grupo3-2-9  no-float ml-4" style="margin-left: 4em;">
														<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-2-1" href="#collapseThreeTwoNine">

															<div style="display: flex; justify-content: space-between; align-items: center;">
																<span class="panel-title">
																	¿Cómo cancelo un envío?
																</span>

															</div>
														</button>
														<div id="collapseThreeTwoNine" class="panel-collapse collapse" aria-expanded="true">
															<div class="panel-body" style="width: 490px; text-align: justify;">
																Para cancelar un envío o pedir un rescate del mismo, se debe hacer click en el ícono que se encuentra en la columna “Acciones”.
																<br />Sólo se considera que un envío fue cancelado cuando el mismo no ha sido despachado o impuesto. De lo contrario, se considera que es un rescate.
																<br />El monto pagado por el envío sólo se devolverá en caso de cancelaciones a tu saldo para que puedas volver a utilizarlo.
															</div>
															<br />
														</div>
													</div>





												</div>
											</div>
											<br />
										</div>
									</div>




								</div>

							</div><br>
						</div>

					</div>


					<div class="panel panel-default panel-padre grupo3-2  " style="display: none;">
						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseThreeTwo">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									Oficios judiciales
								</span>

							</div>
						</button>
						<div id="collapseThreeTwo" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								Es el servicio de Correo Argentino que permite el pago online de oficios judiciales. Finalizado el pago, los mismos se gestionan a través de la plataforma virtual donde se tramita el expediente judicial.
								<br />
								<div class="panel" id="collapsHijo3-3-1">
									<div class="panel panel-default  grupo3-3-1  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-3-1" href="#collapseThreeThreeOne">

											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													¿Cómo ingresar un oficio judicial?
												</span>

											</div>
										</button>
										<div id="collapseThreeThreeOne" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body" style="width: 490px; text-align: justify;">
												Si no tenés usuario de MiCorreo, debés crear tu cuenta. Para más información, hacé <a href="#collapseOneTwo" onclick="clickFaqcRegistrarme()"><u>click aquí.</u></a>
												<!-- (hipervínculo: FAQ 1.2 ¿cómo me registro?) -->
												<br />Una vez generado tu usuario, iniciá el pago desde el menú “Servicios”>“Oficios judiciales”. Seleccioná la Cámara, ingresá número de expediente, año del mismo y la cantidad de gestiones indicando el número de copias y/o información de entrega de envíos que necesitás. Se abona un oficio judicial por trámite. Descargá el comprobante de pago en formato PDF desde “Mi Saldo”>“Comprobantes”.



											</div>
											<br />
										</div>
									</div>


									<div class="panel panel-default  grupo3-3-2  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-3-1" href="#collapseThreeThreeTwo">

											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													¿Cómo puedo pagar un oficio judicial?
												</span>

											</div>
										</button>
										<div id="collapseThreeThreeTwo" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body" style="width: 490px; text-align: justify;">
												El pago de los oficios judiciales se puede realizar de diferentes maneras:

												<ul class="linea">
													<li>
														Realizando una carga de saldo (con tarjeta de crédito o a través de Mercado Pago) en tu cuenta e ir consumiendo el mismo con cada pago. Si cargás saldo en tu cuenta, puede ser utilizado por tus usuarios adicionales con perfil con pago.


													</li>
													<li>
														Realizar el pago con tarjeta de crédito, ante cada oficio cargado.
													</li>
													<li>
														Realizar el pago mediante Mercado Pago, ante cada oficio cargado.
													</li>
												</ul>

											</div>
											<br />
										</div>
									</div>

									<div class="panel panel-default  grupo3-3-3  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-3-1" href="#collapseThreeThreeThree">

											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													Consultas o reclamos
												</span>

											</div>
										</button>
										<div id="collapseThreeThreeThree" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body" style="width: 490px; text-align: justify;">
												En caso de encontrar alguna discrepancia en los datos, por favor, contactános por medio de atención al cliente. Podés contarnos lo sucedido desde “Mi cuenta” > <a href="{{ url('reclamosform') }}"><u>"Ingresar Reclamos"</u></a>.​
												<br />
												Los reclamos referidos al expediente, debés canalizarlos a través de la plataforma virtual donde se tramita el expediente judicial.
											</div>
											<br />
										</div>
									</div>


								</div>
							</div>
							<br />
						</div>
					</div>

					<div class="panel panel-default panel-padre grupo3-3  " style="display: none;">
						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseThreeThree">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									Generador de rótulos
								</span>

							</div>
						</button>
						<div id="collapseThreeThree" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 550px; text-align: justify;">
								Es nuestro servicio que te permite crear de manera rápida, simple y prolija, el rótulo con los datos básicos que necesitamos para llevar tu envío nacional a donde necesites.
								<br />Para completar el envío podés adherir una etiqueta PREPAQ o abonarlo desde una sucursal.

								<div class="panel " id="collapsHijo3-3-3">
									<div class="panel panel-default  grupo3-4-1  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-3-3" href="#collapseThreeFourOne">

											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													¿Cómo genero mi rótulo?
												</span>

											</div>
										</button>
										<div id="collapseThreeFourOne" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body" style="width: 450px; text-align: justify;">
												Es muy simple, solo necesitas 3 pasos:
												<br>
												<ol class="m-0">
													<li> Cargá los datos del remitente.</li>
													<li> Cargá los datos del destinatario. </li>
													<li> Indicá el peso estimado.</li>
												</ol>
												Recordá que tenés que abonar los envíos en la sucursal o adhiriendo una etiqueta PREPAQ.
											</div>
										</div>
									</div>


									<div class="panel panel-default  grupo3-3-2  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-3-3" href="#collapseThreeFourTwo">

											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title" style="width: 450px; text-align: justify">
													¿Cómo preparo el paquete para llevarlo a la sucursal o entregárselo al transportista?
												</span>

											</div>
										</button>
										<div id="collapseThreeFourTwo" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body" style="width: 450px; text-align: justify;">
												Una vez generado el rótulo, imprimilo y pegalo en el paquete de forma prolija.
												<br />Para conocer las condiciones y recomendaciones de embalaje, podés acceder <a href="https://www.correoargentino.com.ar/servicios/paqueteria/condiciones-de-embalaje"><u>​aquí</u></a>.
											</div>
										</div>
									</div>


								</div>
							</div>
							<br />
						</div>
					</div>
					<div class="panel panel-default panel-padre grupo3-4  " style="display: none;">
						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseThreeFour">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									Servicios postales
								</span>

							</div>
						</button>
						<div id="collapseThreeFour" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 550px; text-align: justify;">
								Tus envíos postales, como la Carta Documento, se generan y/o editan a través de la plataforma <a href="https://sie.correoargentino.com.ar/" target="_blank"> SIE </a> . Allí también podrás consultar el seguimiento e historial de tus envíos postales y todo lo asociado a tu personería jurídica.

								</br>Desde MiCorreo podrás realizar el pago y consultar los comprobantes asociados (en MiSaldo> Comprobantes).
								<div class="panel " id="collapsHijo3-3-4">
									<div class="panel panel-default  grupo3-5-1  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-3-4" href="#collapseThreeFiveOne">

											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title">
													Consultas o reclamos
												</span>

											</div>
										</button>
										<div id="collapseThreeFiveOne" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body" style="width: 450px; text-align: justify;">
												Por consultas o reclamos referidos a tus envíos postales, personería jurídica o uso de la plataforma SIE, contactate a atencionsieonline@correoargentino.com.ar

												</br></br>Las consultas o reclamos relacionados a pagos efectuados en MiCorreo podés canalizalos desde Mi cuenta > <a href="{{url('/reclamosform')}}" > "Ingresar Reclamos"</a>.
											</div>
										</div>
									</div>


									<div class="panel panel-default  grupo3-5-2  no-float ml-4" style="margin-left: 4em;">
										<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#collapsHijo3-3-4" href="#collapseThreeFiveTwo">

											<div style="display: flex; justify-content: space-between; align-items: center;">
												<span class="panel-title" style="width: 450px; text-align: justify">
													¿Cómo cancelo un envío postal?
												</span>

											</div>
										</button>
										<div id="collapseThreeFiveTwo" class="panel-collapse collapse" aria-expanded="true">
											<div class="panel-body" style="width: 450px; text-align: justify;">
												Un envío postal sólo puede ser cancelado mientras se encuentre pendiente de pago en MiCorreo, presionando los 3 puntitos y seleccionando "Cancelar". Este envío cancelado retorna automáticamente al carrito de SIE donde podrás editarlo o eliminarlo definitivamente.
												</br>
												Los envíos postales pagados no podrán ser cancelados.
											</div>
										</div>
									</div>


								</div>
							</div>
							<br />
						</div>
					</div>

					<div class="panel panel-default panel-padre grupo4-1  no-float ml-4" style="display: none;">

						<div>
							<h4 class="menu menuTexto ">
								<a class="menuTexto subTitulos">
									Precios
								</a>
							</h4>
						</div>


						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseFourOne">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									PAQ.AR
								</span>

							</div>
						</button>
						<div id="collapseFourOne" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body">
								<!-- Los precios son establecidos de acuerdo a tres variables: distancia (según origen y destino), peso del paquete (el mayor entre peso real y peso volumétrico) y tipo de entrega.
											<br /><br />Para este servicio elaboramos una lógica compuesta de zonas radiales y móviles determinadas de acuerdo al punto de admisión del paquete y su destino.
											<br /><br />El resultado de combinar la zona, el tipo de entrega y el peso (el mayor entre peso real y peso volumétrico) del paquete es lo que permite obtener el precio del servicio.
								<br />Para mayor información, consultar la lista de precios en:
								<br /><br /> -->

								<div class="panel-body" style="width: 620px; text-align: justify;">
									Los precios son establecidos de acuerdo a tres variables: distancia (según origen y destino), peso del paquete (el mayor entre peso real y peso volumétrico) y tipo de entrega.<br />
									Para este servicio elaboramos una lógica compuesta de zonas radiales y móviles determinadas de acuerdo al punto de admisión del paquete y su destino.
									El resultado de combinar la zona, el tipo de entrega y el peso (el mayor entre peso real y peso volumétrico) del paquete es lo que permite obtener el precio del servicio.
									<br />Para mayor información, consultá aquí: <!-- kb-155 -->
									<br /><br />
									<table class="table bg-correo-very-light-grey">
										<tr>
											<td class="text-center" style="border:0px;">
												<a {{--href="lista-precios-py"--}} href="{{ url('files/como_cotizar_un_envio_en_mi_correo_version_ene_24.pdf') }}?" target="_blank"><img style="width:50px;height:50px;" src="data:image/png;base64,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" /></a>
											</td>

										</tr>
										<tr>
											<td class="text-center" style="border:0px;">
												<a {{--href="lista-precios-py"--}} href="{{ url('files/como_cotizar_un_envio_en_mi_correo_version_ene_24.pdf') }}?" target="_blank">PAQ.AR</a> <!-- public/files/Lista de precios PY MiCorreo Enero 2020.pdf -->
											</td>

										</tr>
									</table>
								</div>

							</div>
							<br />
						</div>
					</div>

					<div class="panel panel-default panel-padre grupo4-2  no-float ml-4" style="display: none;">
						<button id="grupo4-2" class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseFourTwo">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									Pickup
								</span>

							</div>
						</button>
						<div id="collapseFourTwo" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								El precio unitario es de ${{ number_format(App\Http\Controllers\ParametroController::getParametro('PRECIO_RETIRO_PICKUP') ?: 1000, 0, ',', '.') }} IVA Incluido.
								<br /> Los días de pickup son de lunes a viernes. <!--(sábado solo por la mañana) -->
								<br /> Escalas de bonificaciones de pickup – colecta:
								<br />
								<ul class="m-0">
									<li>15 o más paquetes: 100% de bonificación. </li>
									<li>10 a 14 paquetes: 40% de bonificación. </li>
									<li>1 a 9 paquetes: 0% de bonificación. </li>
								</ul>
								Es importante que sepas que para aplicar la bonificación del pickup se contabilizaran los paquetes que abones en una misma operación. Recordá también que podrás despachar tus paquetes en la sucursal que elegiste aunque tengas habilitado el servicio de pickup.
							</div>
						</div>
					</div>

					<div class="panel panel-default panel-padre grupo4-3  no-float ml-4" style="display: none;">
						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseFourThree">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									Oficios judiciales
								</span>

							</div>
						</button>
						<div id="collapseFourThree" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								El precio unitario es de ${{ number_format(App\Http\Controllers\ParametroController::getParametro('precio_oficio') ?: 1000, 0, ',', '.') }} IVA Incluido.
								<br />El monto puede variar según condición fiscal.
							</div>
						</div>
					</div>

					<div class="panel panel-default panel-padre grupo4-4  no-float ml-4" style="display: none;">
						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseFourFour">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									Servicios postales
								</span>

							</div>
						</button>
						<div id="collapseFourFour" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								El precio unitario de la Carta Documento es de ${{ number_format(App\Http\Controllers\ParametroController::getParametro('precio_servicios_postales') ?: 1000, 0, ',', '.') }}.
							</div>
						</div>
					</div>

					<div class="panel panel-default panel-padre grupo5-1  no-float ml-4" style="display: none;">

						<div>
							<h4 class="menu menuTexto ">
								<a class="menuTexto subTitulos">
									Opciones de pago
								</a>
							</h4>
						</div>

						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseFiveOne">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Cómo puedo pagar mis envíos?
								</span>

							</div>
						</button>
						<div id="collapseFiveOne" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								Existe la posibilidad de realizar el pago de los envíos de diferentes maneras, ya sea realizando una carga de saldo con tarjeta de crédito o a través de Mercado Pago en tu cuenta e ir consumiendo el mismo con cada envío, o bien, realizar el pago, también mediante tarjeta de crédito o Mercado Pago, ante cada envío generado. Si cargás saldo en tu cuenta, este podrá ser utilizado por aquellos usuarios adicionales con perfil con pago.
							</div>
							<br />
						</div>
					</div>

					<div class="panel panel-default panel-padre grupo5-2  no-float ml-4" style="display: none;">
						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseFiveTwo">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Cómo recargo saldo?
								</span>

							</div>
						</button>
						<div id="collapseFiveTwo" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								Para recargar tu saldo tenés que seleccionar la opción “Mi Saldo”>”Recargar saldo” y seguir el proceso. Podés usar las tarjetas de crédito Visa o MasterCard de cualquier entidad bancaria o a través de Mercado Pago.
							</div>
							<br />
						</div>
					</div>


					<div class="panel panel-default panel-padre grupo5-3  no-float ml-4" style="display: none;">
						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseFiveThree">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Puedo pagar en sucursales de Correo Argentino?
								</span>

							</div>
						</button>
						<div id="collapseFiveThree" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								No, el pago de los envíos se realiza únicamente de forma online desde el sitio.
							</div>
							<br />

						</div>
					</div>

					<div class="panel panel-default panel-padre grupo5-4  no-float ml-4" style="display: none;">
						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseFiveFour">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Cómo obtengo mi comprobante?
								</span>

							</div>
						</button>
						<div id="collapseFiveFour" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								Los comprobantes estarán disponibles para tu control en “Mi Saldo”>“Comprobantes”. Allí podrás verlos, descargarlos e imprimirlos. En caso de querer visualizar comprobantes más antiguos
								que los que se muestran, debés utilizar el filtro de fechas y seleccionar el rango deseado.
							</div>
							<br />
						</div>
					</div>


					<div class="panel panel-default panel-padre grupo6-1  no-float ml-4" style="display: none;">

						<div>
							<h4 class="menu menuTexto ">
								<a class="menuTexto subTitulos">
									Punto Correo
								</a>
							</h4>
						</div>

						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseFSixOne">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Qué es un Punto Punto Correo?
								</span>

							</div>
						</button>

						<div id="collapseFSixOne" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								<!-- Con ayuda de nuestra plataforma podrás entregar y admitir paquetes.
								<br />Te asignaremos un transporte diario. -->
								Son agentes oficiales/representantes de Correo Argentino que funcionan en comercios de diferentes rubros y organismos públicos como Municipalidades, etc.
							</div>
							<br />

						</div>
					</div>


					<div class="panel panel-default panel-padre grupo6-2  no-float ml-4" style="display: none;">
						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseSixTwo">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Qué tipos de servicios voy a ofrecer como franquicia?
								</span>

							</div>
						</button>
						<div id="collapseSixTwo" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								Los servicios a ofrecer son postales (cartas y encomiendas) y paquetería de comercio electrónico.
							</div>
							<br />

						</div>
					</div>


					<div class="panel panel-default panel-padre grupo6-3  no-float ml-4" style="display: none;">
						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseSixThree">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Cuál es el peso máximo de los envíos?
								</span>

							</div>
						</button>
						<div id="collapseSixThree" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								<!-- Necesitás una computadora o tablet con acceso a internet, balanza de 50 kg, espacio
								de guarda de 2 m 2, estar abierto de lunes a viernes (8 hs diarias) y seguro de responsabilidad civil.

								<br />Quiero ser punto <a href="{{url('/puntopaqar')}}"><u>PAQ.AR</u></a> -->
								Hasta 50 kg.
							</div>
							<br />

						</div>
					</div>

					<div class="panel panel-default panel-padre grupo6-4  no-float ml-4" style="display: none;">

						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseSixFour">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Cuáles son los requisitos para ser Punto Correo?
								</span>

							</div>
						</button>
						<div id="collapseSixFour" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								Necesitás una computadora o tablet con acceso a internet, balanza de 50 kg, espacio de guarda de 2 m2, estar abierto de lunes a viernes (8 hs diarias) y seguro de responsabilidad civil.
							</div>
							<br />

						</div>
					</div>


					<div class="panel panel-default panel-padre grupo6-5  no-float ml-4" style="display: none;">

						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseSixFive">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Cual es la inversión que tengo que hacer?
								</span>

							</div>
						</button>
						<div id="collapseSixFive" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								No necesitas realizar inversión para ser un Punto Correo.
							</div>
							<br />

						</div>
					</div>

					<div class="panel panel-default panel-padre grupo6-6  no-float ml-4" style="display: none;">

						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseSixSix">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Qué métodos de pago tengo que tener?
								</span>

							</div>
						</button>
						<div id="collapseSixSix" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								Para facturarle al Correo solo necesitas un CBU de una cuenta bancaria. Para la compra de sellos podés utilizar Mercado Pago, Tarjeta de crédito o saldo.
							</div>
							<br />

						</div>
					</div>

					<div class="panel panel-default panel-padre grupo6-7  no-float ml-4" style="display: none;">

						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseSixSeven">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Qué elementos me otorga Correo Argentino?
								</span>

							</div>
						</button>
						<div id="collapseSixSeven" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								Te entregaremos una impresora de sellos digitales, una pistola lectora de códigos de barras en consignación y un kit de apertura con los elementos necesarios.
							</div>
							<br />

						</div>
					</div>

					<div class="panel panel-default panel-padre grupo6-8  no-float ml-4" style="display: none;">

						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseSixEight">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Cual es el tiempo mínimo obligatorio y plazos para cancelar?
								</span>

							</div>
						</button>
						<div id="collapseSixEight" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								El contrato tiene una vigencia por 4 años, el franquiciado puede realizar la cancelación del mismo con un aviso anticipado de 120 días.
							</div>
							<br />

						</div>
					</div>

					<div class="panel panel-default panel-padre grupo6-9  no-float ml-4" style="display: none;">

						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseSixNine">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Cuanta ganancia recibo?
								</span>

							</div>
						</button>
						<div id="collapseSixNine" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								Tendrás una comisión por paquete recibido o entregado y un porcentaje de bonficacion por la compra de los sellos digitales que usaras imposiciones postales y encomiendas.
							</div>
							<br />

						</div>
					</div>

					<div class="panel panel-default panel-padre grupo6-10  no-float ml-4" style="display: none;">

						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseSixTen">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Qué debo hacer si el cliente no busca sus envíos?
								</span>

							</div>
						</button>
						<div id="collapseSixTen" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								Los paquetes tienen un tiempo de entrega de 5 días hábiles, una vez vencidos los mismos serán devueltos por medio del transportista.
							</div>
							<br />

						</div>
					</div>

					<div class="panel panel-default panel-padre grupo6-11 no-float ml-4" style="display: none;">

						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseSixEleven">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									¿Cómo me inscribo?
								</span>

							</div>
						</button>
						<div id="collapseSixEleven" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: left;">
								Podes hacerlo desde nuestra pagina de adhesión:
								<a style="color:#0d6efd; text-decoration: underline;" href="{{url('/')}}/puntopaqar">https://www.correoargentino.com.ar/MiCorreo/public/puntopaqar</a>

							</div>
							<br />

						</div>
					</div>
					<div class="panel panel-default panel-padre  grupo7-1  no-float ml-4" style="display: none;">
						<div>
							<h4 class="menu menuTexto ">
								<a class="menuTexto subTitulos">
									Contacto
								</a>
							</h4>
						</div>
						<div class="panel-body">
							Tu opinión es muy valiosa para nosotros. Comunicate ingresando <a href="{{url('/contacto')}}"><u>aquí</u></a>.
							Te responderemos a la mayor brevedad posible.
							<br />No dudes en comunicarte, también, por nuestra vía telefónica desde Capital y GBA al (011) 4891-9191 o desde el interior del país al 0810 – 777 – 7787 de lunes a viernes de 8 a 20 hs.

						</div>

						<button class="panel-heading mi-boton" data-toggle="collapse" data-estado="abierto" data-parent="#accordion" href="#collapseSEvenOne">

							<div style="display: flex; justify-content: space-between; align-items: center;">
								<span class="panel-title">
									Reclamos
								</span>

							</div>
						</button>
						<div id="collapseSEvenOne" class="panel-collapse collapse" aria-expanded="true">
							<div class="panel-body" style="width: 620px; text-align: justify;">
								En caso de tener algún problema con nuestro servicio ingresá <a href="{{url('/reclamosform')}}"><u>aquí</u></a>  para reclamar presuntas faltas de entrega al destinatario y/o recepción por parte del remitente de envíos, problemas administrativos, con la cuenta o con tu saldo.
								<br />Por favor, antes de hacernos tu consulta, verificá que haya transcurrido el tiempo correspondiente al plazo de entrega según el servicio que hayas elegido para el envío.
							</div>
						</div>
					</div>
				</div>
				<div class="panel panel-default grupo9" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c6">
								Cambio de nombre de usuario
							</a>
						</h4>
					</div>
					<div id="c6" class="panel-collapse collapse">
						<div class="panel-body" style="width: 620px; text-align: justify;">
							Podés cambiar el nombre y/o apellido de tu usuario desde “Mi Cuenta” > ”Mi perfil” > ”Información de cuenta”.
							1) El texto justificado no debe superar la línea de los </div>
					</div>
				</div>

				<div class="panel panel-default grupo9" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c7">
								Cambio de contraseña
							</a>
						</h4>
					</div>
					<div id="c7" class="panel-collapse collapse">
						<div class="panel-body">
							Para cambiar la contraseña seleccioná <strong>“Mi perfil”>”Contraseña”</strong>. Recordá que para hacerlo debes ingresar tu contraseña actual.
							En caso de no recordarla deberás realizar una recuperación de la misma antes de iniciar sesión.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo8" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c8">
								Actualización de datos fiscales o impositivos
							</a>
						</h4>
					</div>
					<div id="c8" class="panel-collapse collapse">
						<div class="panel-body">
							Los datos fiscales o impositivos utilizados para el alta como nuestro cliente y la realización de facturas, son proveídos por AFIP. En caso de haber algún error deberás realizar los trámites correspondientes en dicha entidad.<br />
							Ante cambios o actualizaciones en alguno de los datos que figuran en AFIP, deberás actualizarlos en nuestros sistemas expandiendo el menú donde figura tu nombre y seleccionando la opción <strong>“Actualizar datos impositivos”</strong>.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo9" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c9">
								Agregar usuarios adicionales
							</a>
						</h4>
					</div>
					<div id="c9" class="panel-collapse collapse">
						<div class="panel-body">
							Podés agregar usuarios adicionales para que ellos mismos gestionen, carguen, paguen y hagan el seguimiento de los envíos sin necesidad de generar varias cuentas y que todo sea facturado a tu empresa.<br />
							Para generar nuevos usuarios adicionales o administrar los ya generados, debés desplegar el menú donde figura tu nombre y seleccionar la opción <strong>“Agregar usuarios”</strong>. En <strong>“Nuevo usuario”</strong> debés completar los datos necesarios, elegir el tipo de rol que deseás que tenga y se enviará un email al correo electrónico indicado para activarlo.
							<p>Los tipos de rol son:</p>
							<p>- <strong>Operador con pago</strong>: posee todas las funcionalidades y puede pagar los envíos con saldo o tarjeta de crédito.</p>
							<p>- <strong>Operador sin pago</strong>: posee todas las funcionalidades pero no puede pagar los envíos.</p>
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo10" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c10">
								Cambiar el rol de mis usuarios adicionales
							</a>
						</h4>
					</div>
					<div id="c10" class="panel-collapse collapse">
						<div class="panel-body">
							Para cambiarle el tipo de rol a los usuarios adicionales tenés que expandir el menú donde figura tu nombre y seleccionar <strong>“Agregar usuario”>”Mis usuarios”</strong>.
						</div>
					</div>
				</div>


				<div class="panel panel-default grupo11" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c11">
								Agregar direcciones alternativas
							</a>
						</h4>
					</div>
					<div id="c11" class="panel-collapse collapse">
						<div class="panel-body">
							Para agregar direcciones alternativas tenés que seleccionar <strong>“Mi perfil”>“Domicilios”</strong>. Acá podrás generar una dirección diferente a la fiscal y una específica para pick up.
						</div>
					</div>
				</div>
				<div class="panel panel-default grupo12" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c12">
								Agregar email alternativo
							</a>
						</h4>
					</div>
					<div id="c12" class="panel-collapse collapse">
						<div class="panel-body">
							Para agregar un email alternativo tenés que seleccionar <strong>“Mi perfil”>“Domicilios”</strong>. Dentro de “Domicilio Remitente” podrá generar un email alternativo para que te lleguen las notificaciones de MiCorreo.
						</div>
					</div>
				</div>


				<div class="panel panel-default grupo13" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c13">
								Desactivar o activar usuarios adicionales
							</a>
						</h4>
					</div>
					<div id="c13" class="panel-collapse collapse">
						<div class="panel-body">
							Para desactivar o activar usuarios adicionales tenés que expandir el menú donde figura tu nombre y seleccionar <strong>“Agregar usuario”>”Mis usuarios”</strong>.
							En la columna <strong>“Operaciones”</strong> podés activarlo o desactivarlo haciendo clic en el switch.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo14" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c14">
								¿Cómo genero un nuevo envío?
							</a>
						</h4>
					</div>
					<div id="c14" class="panel-collapse collapse">
						<div class="panel-body">
							Para generar un nuevo envío seleccioná <strong>“Envío de paquete”>”Nuevo envío”</strong>.<br />
							En la sección <strong>origen</strong> se ingresan los datos del remitente y la sucursal a la que vas a llevar tu paquete (recordá que si o si tenés que llevarlo a la sucursal elegida).<br />
							En la sección <strong>destino</strong> se ingresan los datos necesarios para que el paquete llegue al destinatario correctamente. Además, podés seleccionar si el envío será a domicilio o a una sucursal.<br />
							En la sección <strong>paquete</strong> se ingresan los datos relacionados con el paquete como las medidas y el peso.<br />
							Una vez completos estos tres pasos, seleccionas “Guardar envío” para que luego puedas pagarlo.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo15" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c15">
								¿Qué son los envíos pendientes?
							</a>
						</h4>
					</div>
					<div id="c15" class="panel-collapse collapse">
						<div class="panel-body">
							Los envíos pendientes son aquellos que cargaste y todavía no fueron pagados. Estos envíos pueden duplicarse o modificarse todas las veces que sea necesario.<br />
							Para pagarlos sólo tenés que seleccionar el envío y hacer clic en “Cotizar”.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo16" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c16">
								¿Qué hago una vez que pagué el envío?
							</a>
						</h4>
					</div>
					<div id="c16" class="panel-collapse collapse">
						<div class="panel-body">
							Una vez pagado el envío, lo podrás ver en la página principal. Allí tendrás la opción para imprimir la etiqueta (en la columna “rótulo”) que debés pegar en el paquete para que sea admitido en la sucursal elegida.<br />
							<strong>Nota: Es importante que utilices la etiqueta que te proporcionamos luego del pago, dado que de otra forma no será admitido en la sucursal.</strong>
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo17" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c17">
								¿Qué es una “preimposición”?
							</a>
						</h4>
					</div>
					<div id="c17" class="panel-collapse collapse">
						<div class="panel-body">
							Las preimposiciones se generan una vez que pagaste el envío y se generó el TN (Tracking Number o número de seguimiento). <br />
							Como su nombre lo indica, es un estado previo a la imposición o a la admisión del paquete para su envío. Gracias a la preimposición nosotros sabemos las características del envío antes de que lo despaches en la sucursal.<br />
							Los envíos permanecen en este estado 30 días como máximo. Una vez que caducan, se cancelan automáticamente y el dinero pagado por el envío es devuelto a tu saldo.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo18" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c18">
								Seguimiento de envíos
							</a>
						</h4>
					</div>
					<div id="c18" class="panel-collapse collapse">
						<div class="panel-body">
							Para saber el estado de tus envíos debés hacer clic en el ícono que se encuentra en la columna “Seguimientos” .
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo19" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c19">
								¿Cómo ver más envíos que los que se muestran en la página principal?
							</a>
						</h4>
					</div>
					<div id="c19" class="panel-collapse collapse">
						<div class="panel-body">
							En la página principal o dash board solo se muestran los últimos 10 envíos. Para ver más podes utilizar los filtros y buscar por fecha, TN, destinatario, provincia o sucursal.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo20" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c20">
								Cancelación de envíos
							</a>
						</h4>
					</div>
					<div id="c20" class="panel-collapse collapse">
						<div class="panel-body">
							Para cancelar un envío o pedir un rescate del mismo, se debe hacer clic en el ícono que se encuentra en la columna “Cancelar” .<br />
							Solo se considera que un envío fue cancelado cuando el mismo no ha sido despachado o impuesto. De lo contrario, se considera que es un rescate.<br />
							El monto pagado por el envío sólo se devolverá en caso de cancelaciones a tu saldo para que puedas volver a utilizarlo.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo21" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c21">
								Cargas masivas de envíos
							</a>
						</h4>
					</div>
					<div id="c21" class="panel-collapse collapse">
						<div class="panel-body">
							Para realizar cargas masivas mediante un archivo .csv tenés que seleccionar <strong>“Envío de paquete”>”Envío masivo”</strong> y seguir las instrucciones detalladas.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo22" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c22">
								Envíos cargados por usuarios adicionales
							</a>
						</h4>
					</div>
					<div id="c22" class="panel-collapse collapse">
						<div class="panel-body">
							Los usuarios adicionales pueden cargar y/o cargar envíos de acuerdo al perfil asignado. La cuenta “madre” o principal puede gestionar y tomar control de los envíos generados por estos usuarios adicionales seleccionando la opción <strong>“Mis envíos”>”Envíos de usuarios”</strong>.
						</div>
					</div>
				</div>


				<div class="panel panel-default grupo23" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c23">
								¿Cuál es el precio de mis envíos?
							</a>
						</h4>
					</div>
					<div id="c23" class="panel-collapse collapse">
						<div class="panel-body">
							Precios para..<br /><br /> <?php $f = date("YmdHis");   ?>
							<table class="table">
								<tr>
									<td class="text-center" style="border:0px;">
										<a {{--href="lista-precios-py"--}} href="{{ url('files/lista-de-precios-PY-MiCorreo.pdf') }}?<?php echo $f; ?>" target="_blank"><img style="width:50px;height:50px;" src="data:image/png;base64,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" /></a>
									</td>
									<td class="text-center" style="border:0px;">
										<a {{--href="lista-precios-cf"--}} href="{{ url('files/lista-de-precios-CF-MiCorreo.pdf') }}?<?php echo $f; ?>" target="_blank"><img style="width:50px;height:50px;" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAQAAAAEACAMAAABrrFhUAAAC/VBMVEUAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAICAgAAAAAAABVVVXKysrPz8+WlpaDg4N7e3vW1tbNzc3Z2dnS0tLLy8usrKzNzc3FxcWkpKRDQ0Pg4ODFxcXDw8PKysrLy8vAwMC0tLTKysr////7+/v4+Pj19fXy8vL/AADv7+8xNjP77+/t7e3h4eHn5+f98fHk5ORiAADY2Njp6enf39/b29vS0tLU1NS7AAC3AADd3d3MzMzKysrCAAC/AAD+8/PPz8+rAACoAAClAAC9vb2iAADSCQm0AACuAACfAACysrLKAgKxAADgGhp0AACZAQHFAADAwMCcAABwAADiHh7oJyfDw8N4AACVAACZmpntLi7UCwvPBQXIyMjkISHGxsbnNDRsAADcFhbRBwfZERG7u7vvMTHrKirWDQ3NBATHAQGOAAD1OzvzNzfmIyO4uLjxNDTXDw+1tbV8AADqNjb/Dw+SAABpAADkMTKMjY32zc36Rkb+Tk6LAADHHR3bExPsODn8S0v40NCvr6+lpqaenp5laGbfLi7XKCi2FBTIAQHeGBisrKyXl5e8FhaGAADxy8vBGhqoqKj+Pj72PT3bKyv56emvEBCAgoHTJSWpDQ3iMDCjCgqqqqqhoaHLISH/Hx/8fHz7SEj/Ly+dBgZmAAD5Q0P83d34QkJjAADFxcWSkpLPIyP8zc1ydXP3QED97e2BAAD+np771tb8vb2Hh4dYXFlLT00+Q0DMAgKjo6P3Pz/0eHn+bm79ra2urq6xsbHvOzv5u7v1p6hlAAD60tL8jIz1tbWxs7L+fn58fHy1Dg7PHh7EFhb5mpqUlJR4eHj7a2v11dXolJT54uPvnJz+Xl7/YGD1wsPpRlOvBwf8PDzvhItxcXHjWl/9XV38LS3mBATwAgJ+fn7na234WlraAADxkpd+gX/KXFzSRUXchYXjtrZsbGy9MjLclJTBg4O3b2/LNjbhCB600HnUAAAALnRSTlMABQsbEzVVKESBD2MlcWs/FiIeLUw4O/b1WlNJ7Obdzsh2vZxoScazpqGQi4t+ogCjHQAAHnBJREFUeNrsnHlwnGMAxtETRdq67/u+mmTYNLY5yK5aRMsqtY4lWOvoUufqOhtHSdpxpVSGOhPH0JIaZcofoiMhtDNUS8VMneNoGfcx43nf93n3/T5vPt9usto147dI1rc7k+f3Pe/xbbK73v/8z//8Tz9Zfy2zXlGxvmCDtcb6GxSZA5V+o402Grx22GgjoaF4FMj8CF8yaG1RUgIJRaNA5h9cUhnIhSpJHah2EAS1pCZLBIQkYZBIJJPJjng8FouHItsfAAfFokDlH7WWBMBAfX0qHNl+m0Elg4vDgMo/ggL8FQSMgjojANQGPRRQgFAQlwZSqVRt3Z6jBokSrHMDKMBGyD8aAvLvABUEacBfQIccBClBdd12RVECCBg8aOToLSAgZ6QCYjrAFlCBLcHdgXS6pnpfUYJ1bQAFGDxq2JDNAoHKnG4cBgFLAA3kLCCTSVbvOHJQyboeBmIEoADDA3lhGmB3wBIAssMg2SENSAGZWDC45SgMg3VmgALECNicDfC/GQO2gFrxr7+AmBIQjaaCwd3XtQExBYwYstnmlXmQ30xABZJwQq+FqTQERGO1tbuNXHcTAedATAHDhwZIf3cDjE7s8GGJboAQEO3ubm5O1EZ2Gsn1sKBXNrneNlBrwPChdXlgQhvs2AhO0H2QFHTI+LIAGeTv6qqtiew4opBTIS9scmUw8g/DCNi4Nk88Sw4SJEnikpgkBdIAA6C7uaWlpau6NrL9ME4Ehcl/x2OSGzXne8NHyMffoXlQcafiEcULkifIrZr7NfeSuzQPaR4lj5NnyORoc3NLW1trfbAmUrsdDRRkX8fsJvm1feF0QAV5G7AF3JWHAPQf+WfODMJAzTaYCGhgwKu6TGRlv83wNwk0IHALoAJbgMl/K+OLm0Cnxz8+8SdPbsMAEAKi1bUwsAsXgwIsajq+M/mbzG6wDZgOqPju/I+4BDxhNUDlv9enAEDGFwJmtkkBne21MBCK7EcDAxVQMorxmV7ld2AZsAS4R8Cddn5z/k165md8UwBiFQACWjEFtkFAS50wENqnEAbWx76W+Rmf+Q0++YFrBHjPAMaAGQAa7wkgW4CzOpWA9vb2oDQQ3pUGBihghBLwNLhdcLPmdgX+/01g3rx5zz23cOHC1x8AV4ArJVeDi8HZgksEZ0iuAueB0wUnCe6550LBjBlTwLRpU6dOPeeccyZMmHDRRRede+mll54I7r7slFOOBOPHjz8cHCGYOHHiJJlfCOiSAmalA3VBGEhiS1TCTWH/BQyCAIElwEiAAYEw8BwMvC4NgH4ZmGEZgAAauNsyoASI/GhAW1dzd1drZ/usWZUB2YEktkQ0MBABag64yQjwM8AOUED+BqbQAAQYA6yAMjDebUDmh4DmaLeowKyGSKXoQCSc3H7EKG4KByBArQIIaClgfiNgnlUBCvAwcJ7LwD1OA9NoYILbAATQwOHGgBwB18+EgGhz28xZDQ1t42QHYGDrYTQwMAFgHhLSgRtOAmyALeBKCuh3BfwHAeILAS1KQHvD7NkV4yqr6rAhCndsPYBtMQWojfBzOL8ISQsGpGd8rzkgXwH5V+AsS0Dw0IrKQDUMoAP9f42EAu4Ajz22cCHizaMFA8Or9Ii/5I1Vixa9dJRk7qK3lt/kyL+45xV1bOzYsfPfWfr9JxwDFNDT5KKxsbGHAvxmARH/egjojmaaW1oxB8xOl4+rqKySBjoGZIACwAOvv75QSKAGA7MjvDj7i5DPxao12fPPY8hP5n9/vqMBTWOzHKJozGUMAORXAnBJ3CUFzC4VBgLaAC8M+ingQcEdVzwAYAEaAFUwuMouZ3+GdLKc+S0BoPfzvgXgRgHI7y2ABkT8yy9vbY5m0pnm1k4IWHBoqepALQzEB2CAAsAVEqWBKgjuEBxHSIse5KcA5nfwFvNbDRibhwDEFwIyUsBMIaDqYBpABxLxcP8MUMCdkisBArpgaIMUYLPkbApgfMsABZj8bIDHHGAJuFzQhgJIAe0QEDp4TOmh7EAoEd9qOxrov4Crr76S2CqAPtCngJfU/L9I5Ld5Q+R3CyCNegrwEXA5BaRTENAmBUQPUgYCNJDYlgb6IeARcOcjV2uwsnuBoxQw/2KwJGtj+SWCRSr+O2IF/KSnN5t3tVoDKaD34yyfOwtgLYOcBCnglluUgO4WbAVnL2g4kAbkpjicjCe34aVRvwSAiwk1eMHMi9S8t5QCFsnV/52xSgA3AG9lZ0KZXwto0psA7gL8CzAR8UELBOC14S4pYPpBxgA2xaF+GaCAF15YtmzZC2dLLvZDCzhb0UsDYu9jBJwnOT1rYLHcBWsBdn5TgMvcBaCAWyRdmTR+Uy6XAQgYcyAN6MuCWP4GKGCZBKfwbAsT/GxiBMjW93DeW+0UoOKD+RSwSmwBKeCQJo/8ngWggPu0gDYpYNyB0kC57AANbEsD/RVgoAwbjHPTebR+sT7HYtwbAacrVo8ld1xIAZj5mkR8r/Ov87svhkT8+yAgBQHpaAvWwQXTAwdKA6XlsgNyQ5S3AQq4VXJGFgTzRAkQE53ECBDDngKaEJ0rX68+LK4AmhAfNJr4OeafiPQuAe0QEER+PQqwGNKAWQ3zFoAEZ/hias7rnc+Z8JPzgBbA9KCHhz+eAZq49nnE985PAc3pevEroqi4GlgxPXIQ8nMU6A1RvgYo4H2JSHCVwU8AH6bnOTno9Synwt8DdEGaxPWfFuCK7zr9Hvknifgvv6wFdEkBiYMOkgJgwFwYwYDeE+Yt4PTznFCHhRnnkvNfMifdCFDhLwRfjnXM/I0UYMX3yz8J8UE0VR+PQ4BaBmJKABS4NsWxrbSBvAU4Oc8L9zg/f76uuHOr14TsZAb3fXOnAQqY25jlR5/4zD8J6Y2ATLdcBlIHH+TsADfF+RmggHslCECQzJsmI+DLj+eOJTfKzutjKrt89fMQMhU08hLA8KU7vp0f8cHxSkAmFYvHY0LATCFgDA2YDZEyUJ+PAQp4D7d7FCf5gJA2H6vGawEqO4AAhhbzHhvgFCCXfu/4zC8EXHPNNUpAfTra1op1MD1m4AYo4D3JhQ7uceMnYD6fZrZ6gmkCHVUM+z4E2PHt0w+ukWQwApIdahZsWJEpHXOw00B5dlMMA6NpIB8BU2YoLvSEIS0W3aGeOQXHDlE7HTBVwqS9E/oWgPSA6d3xAeMffXRWQIcQkJHLQKp0jDRgtgPKADogDZTQQE4CPoWAaVOczPDCFtDz4BTSaBZ6cA54jEkbxZTfhwCPk2/ii/xSwJlnngkByWRHTF4NQEC5baBSdyC1lXitOFcBn0qmCqZppnih9rOGVavxaJ5ys87plf5LLeBcwMO9H2X580jvk6/jg2OQXgtAwdNyGYiVlxoD1oVR/Q4wwE1xjgLOUUx1Mc1Cr2VyPev5/M6pGjxXC0ByLvQfUcBHWO9e04cvA6cAK71H/GO0gFgykUiIdUBcDcQPhYFSlwHnZUFqpxE04C/gaMkEB+cQW4o5y074tEbTdzResIoCVp8IeHiOCW+n1/GZHvHBsWeeeTKAgLAS0IxZMDHONlBKA6IDqZ1pwF/AMRL8uBdpJnhjzrKbi0Cj6bva4y07hCy7G9P9HAo4UsLwHul58mX8Y49FegoII5raCoUqYICjwL4sCMPTXiN4aegn4FjJpeBcFxBi4zzL5FyNPib6/tprOOd6BKyUndcC9Jn3Sc/44DgR/7TThIBQGJOAvCAM11VVVlRUBCrGQUSfF0b1u9GAn4DjJCeS18ClmnMt3GeZZ5roYycCvL5997K5FPCT7LwWYIXnuPdID06TpGOJUCSEZNkXRV59+NsPPnjxi19++eWLhtb6mnEHuzfF9fvz5QEfASdILlPcLaALGnGhQ76m4aOcg/wyTnN6Bph7q6y8FsDsOrx3esY/4QSZ/wIpIMIKtLbTwLsfvPjiF5rp0UglDUSwHYj5/CUVBZwqwc94ShbaoBEDQlKA8/9eRnTCUwRH3or8XAPGAyPAZLfD2+kFp10gSMUTEQiQ06D8LfmK6TDw8LvvogWSDwTvTk9XswMw4PPXdErAZMl4AAmEOmxMSBvnLHfrT706/0r2XR92Z/cOz/Q4ORc4BHAW6GrrhAF04FXRAkgA4j/49tuHp8eraSC+LQ34CzhcMF5DHTYmpOexuXPmzFnJ8OLujyy8fqoruzu8nR5MnnzBBTeAVDwcqalRFRCDAAYwCoQC9ODhb6EBID8MvPpqaw0MQFWHdWFkCzhLcsQRh1uMtzEzmdcxYvLrwuunqujM7hMe6cENgmdTHaEagAooA/gVERSgBeBVpYFAwPTpnSFeGPGywE/AxCMMkGHrcPfY65idfyKZpJ/qld0OL8HPdsOz4O36ZKimFrNbKCENYBSgBFAwe8ECSKAGgPxCwIIFrXJDtAMvC7wFXC/BWZloOMILncLzmJuf752kyQo4Wke3sjO8hOElz7799tvPPy8FBOUgwJmVvyUTfzcKB5CwYsUKakB2ClgxOxMSW0JeFngKuFxyPJhkoA4LtwDrmIu5P/8qu06yApic0XV268wTnJznwWGHxZKRWvkOo1A40SE6kIniz8ehAA5gAYgyUIMS0NCewIXR3twU/7OAoyXHa+jDwgxkm4+d4ef8tppV1+inMjmjO7Pb4dWfRhwmiSWEgCAGgTJQLxWoP6DuhIZ2lmE2yiBZsaJh1qx0IhbbhVtCDwG3SI6RHK2hj3y56wfJr3w+m04Q3E7O6HZ2hgdaQLgmGKyGATEKwkmlQDho7hLvIxB00gI0CPDNrPbuRCxpL4a2gGPJMRoayRdGtmMzOJPb0ZHdDq9+MW4EVEMADMgSSAWiBpkM3kwiQBnYhlmSBvzb3tqSiPE1Mg8B90mO0xxLtJA8YWI7tR2cye3oJrvAJaCuWnUACmQLpAMUQb6rrhtdaFEWZrYDkb+zFQbs10dsAaeekOU4Yivxh4Ht0MxtJ7ezMzzBz/Z3ATQQkm8xhwMhgRbEiBDzghwTmCA7Z7a2trWEY7saA5aAlyWTJ59q0DYsKX4wrh2asa3gTG5HZ3agBcRDtdV1ePddNYACEBE1CPM91kJDfbYLsgzSAvK3RMOx3UdwEHgJOAtMNhgf3lq8w9qhmdsOzuR2dg1+NiOgCgKEAf2G0wiQTYAF/QZDSACYFzgkQHc0rHaEqIAt4JqcONODk//GaS4ucHKD5lmB2t2Aw3IkHqmtqwo4FABVBDZBVEFJAGmQnR2jmVSS+yFfAXZc/9TM7Z/cP7q/gEAABqQCoAywCebNxnpakMukIJNOhrESiArYAhgq78yMbef2T87o+QoI1qn3Ylc5FeCmLYSALEJSSgBypwDSqVRkD1bAesuMb1o7tXduBreSDyQ66aAAIAeC9UkUnBE4L0KAQK4PyF8f3wMV6EvASObyS+wfm7kZ3JxzJh8oyZpgVSD7XnSWwNkDSqADISHJHtSnYrH48CEj5Biw3jbnk9XK7JObwQuYnIRrqp0CAByYHtCAa1bktAgwJDbfAmMAK6H9aQCjh2yxWc4MH7750I033WTDaOFo+ePX8YL7/4i6wWpOoun6pBwBFfZnEpgesAl6UpTAgtgmdCQTm28xeqQ1CfAjYUYPyRW4UgbqC8bv8s8kfs88ceKJf2ZcR1KSNIZwfSwZQgEqKcDqgVFgeuD8JAoQHroZJwHrQ3EGjRo5IleGDRs9ZLPhQzfeJFwofvpO8GM4HL9TfLHBKUyEQxHsglAASSUxCoCzB8AsDJAgCA3dTE0C9tvHB5eUlAzKlVHi4wPQgWCBiHwt+Q3f/oyvPwUJ5zVGwQsBIr+nAO6OgF0DDgYjoDAfoFBVID76RjKnCqzGN+6jLDhujE/szyepA1RQTQO6BWTo8CHDbAEwkBf8CI3Nh1YUiDVlEnXnybKyjypsmNXcNx2wBCiyLSDeAigh95tYOIfhM0QOLRBfyfxfqTuLy8qeth4xzgUdWD0wjTEOMHAcEiigEJ84ID5FprxAlEk+U3d6rysrcx2lg3L8CjgrwDgwPbAFwAAVKIpVwEolYA3vLqYAhwJKGIfbP3fA/rge92xanAKWKgGLtQ9bgDbg0QHlIOAhQEmAgf+KgPKvIMBS4OgAybUDpgf/FQGLKcBjFNjDAB3wEMCt0X9MwNLryoF3B/pU0OdqANwdKE4BPX8TsArrgXcHGJ8zgd2B/6AA0wDyIb/69ID498CIKLSA0kLcjADeL1/e58MowJ4NfXtgBPxHGrCy3BvLQC67AlL0DTDnujSnDlCBx65gLQgoLQyrKKDUF+XG3QTg3YMAcA6GQgsoTAVKeS2Q28OJDO8aCzK4ulkCAhRQnA3ICiBLS71xK0B8vxXB/ZGeRdoAdTn8JOLJuz346n3zXBGMAHcHKh0CirQBn5VJeK/XdzLIb0UIkCJuwIdKwEoVrwcCfJ7ADjC9NEDsmcB0IFC0DVisBHDsf+jfgDw7YFpQpA3gRmCJivfVct8G+HaALbAEFGkD+JLQh2oKQBNyhC0wWC0gFFG0AlzrYE9uAvRcAAs6PIeCUwC7UPQC1DJwnZoC8mgAW6AVWPsiqwPFKmCNYxl4El9yjc8WmPTmFZO/daDIBSxRAnrUfFCaD8jPYUCsgWAoXgFLzeXQ8nwEcEUw+c31gS2gsogFOGbBNdgS949y4NeDQgsYU6AbrgYkcgr4LL+nAi4HwK8HRdsAzoKrSlfKHhSgA3TAF02KvgGcBZeIb9bk+2SiO2BqYFpQ9A3gLHh76e1lZU+V2vR3b0gD4N8RULgKKAHX9ZZBQP7PZ3ojoNzuAG5F3AD9ksAa7gZIQVYDMxMUcwP+Is+MdVOHoTD8SHHwC3qpWO4zWPIcK0OmSIhmTYYgccWCRAeWO9CXuE3z246CAy05kQ7tl7ZKoI04vz8fG2ql5697lGA1COvBIgGkdOykx6SPMe4EMROoA1iRHUY6VPrgLbwJ0c8N+wD4GpC+S/AvfZDVyIKYA3wNSE8SnB42ABasnAV+RQgfHDE2wDeBXUpA1ATeAZi5PRCEfhD+j9DRicA6ANcEMlzOjiFMBgfzAFwTeCMoH7MAFnQ/niCAnW+CgCKDsQWcAzCScg6gE6xCJ2AfQKool4HQED3cA9hJcKEqH5PArwcr3gH8kQBtkL4T8A7gTQK0QdpOkPIPwEqPMimgmwqAcQCZDBypy+++mAdwlAOydCnIAxBER6p7+YMCgvD4AO2ArQEvff1viypAbwDdEF3Q/i9eAUF5LBWAoOJVfvLqTmQm6FkiAKIBElZ2vAshnAIW9yY92BpgVO99OJXKiCUgDoBUANS8hwKXJRQQTA3I+hboLnpeBBH8DTi6FvhJiwDef48B/Zivu9P04/vk+yA9LFcBCNB2d+swfhL8EgO07MgFwCTAQ6TwDADlHoUjTIJazId/AHgbJIbkSKARs2EfQBvreC9uOzR3LXyCAHR049e4NmDEPNgHcCUAONEkwD+AqAB4AtuDGfAPAAKcxBUm928KHuYJAsA4F+KKsB86k80C+gCSmUfrBjnynCjVoA8kFAc/AyYEACGBUpBAHwCZACK56YA6ih9pQBAgEVfAgTmNgHsP8ALAgLgDICt/ngF3BcBq+OjnA9x7wHAPMD1mBjGhF46eHfNUBoRNYLwWFCRq6bFGDCnatrUDjm1rhId7D2hQ0+2R6zgq6ciaj+uuaq1zGUdf9jBleQOSOWQQILlPOSgWp7fJ6iKJQh3ADAO2EOD+PTrW8rtcTOxWjAz4sgBFY7WS3yc3yxuwqAAdrV1P1660PltrmyqwtVZnPoGEswH9y8ySSUxT35zudtKdTVP3d98mIxgFcJB4id8oXumzGl6i0UVpujV2zTcAo6YFqGx+XXq9rzbd4B6UHHAuk0lKLRXfAKYEKLbjOZ+vD1Ux9Pssh+htMslZsg0AAujRmI2GPj/vq9iqgAjuz4QD2wBQQjWsvs5kIFuj9igFJoIj38cz2HANoIC+8ep13RTJHTYH/IFjvTUR0bgGgG1deVW90ocq+SJbLQHIbTn6jYZpABVa+KcM+9wV/59cK1h1E4iifzSCwVXI1i77A1m66V8IFd6iFHHXVaAI3eSRhatICEFdNNk8mpp9aRoIXRVe96XOzBmv8Zk802eMocfU6IymnnPP3Llje7eenmmkXDkS8H6Rh33d6+oQQOgyn69UiY/In43Vd7uqQLy/X47srBLspgCqCA7uUQ0uyarNaADMuynAR/hW+uAOCfxFmD6pG5FjOynAhrz6faU1hdlqU1oyLqnzogKwMz+B3YPxkfJYAx8gWGw2I4GyseR1nXAAaqAVPVcDOPozD392u5/vqb9pAc4P1QJ1Cx67EQNIekxsh9j/ev8jCN4GHXIATYGsGMBG9pCBpAjearuvu4cfPy+WA+pFCN+zWT4FbmhYsobo0w8RHvfa7sfnr9obfnJtB8w2q2xny/Q/o4emgwb2RdkhwD4bAJ/Qf61ZgGM+5mXJkioUdJAEL9zTF+H9Tttp+8dADgF2mSRYL/VNBOkpKhR1G+2a1IA27fPjg/btYfeFOpoXoMYW3CHok3wVyC6xPW3S9rv953cF/tcQQNvY4L/OSzR2ka2qSfvyDca4jgPkv2rZgn+QZ0DW3gb2V3IA0p4tPK/dUQZk19qaFqBO+HsTyX+FDNg25ys6QJvbnP9MXDWzqQa80NY1B8y458E/HwCbf+PP8Vxn1xyQ2Z/irwbA+NQdx5n0P3AcuZc6n99adMDCLvJXA2Bx4o5Xgsirqsd+ZXAcuQ+dHXPAvFfkrxaBy1NG9gQRTzuXYxcFAP+x4r/u4fzUsxkSN+UAdgRLWfJMcTpVA4CdwAACDCr6TNHDgOrOemhaAI1VfNj8kP9sggHAT7QjH+ZCgPRpJzjirF5n9Ye14oA5Sj4GbOX5RNA/it8Q4PdNOaBK5RXFm59DDxii2gN8F2cs+J/oySU35oCpfRjvaU8ZAkyr0RfR57vbcsBTkSdY8zEJVQFs2WkDvOYsTLFjN50DNnjvD7IqAU5meIZjcHgNIGYC66YcUJY4wHt/xJptKQGcNADzRP7jVELqYqmXGJ5LHEVj3/EysZw+TlWnGcZGlLXS7XoaJkYcpm06YIsBQKdkiJMOkLGPeCakvBAZAtHrQpB1xwCcAwdgFklMskaMCz29tRwQFBMe8V8T9VMD2WQh/+qrACYGIIWQjfIYMyYJkMuSDPCXpXRhpOOBLu0AlICjUvy37FlYRgZdfg3R5hEDckBYbLFIAEJ0WFmSWVoQAFPA4kz+4BWDjAUHg0+YFAQYiqPQTGVjvyBA7EvLQ0BxEg76IS5sRwC55pHz36gWfyAR2Y/pYsgWDZCS64kWzw9CAR8C4NA30I0BEOW/Y7UpwFrUP+Nz+GP+A0GqjAyHDo3c1/180CS5ALEOfXB/hJIC/VGbQ2CahX/ZA5asDlL1uF6+IHQL1g0VL0dGmFQZKgFcRonPRG9M7jL0NgTAOoDR/+S056wG4F1dxTVFEwKHVqNk5xjHZmEVrRtodHP74CazHQHYYpTlgJ7CaMpqgeb/IYYzHtspFXsIMPHyqJNUcYR8EBK2SVsRABIA45rhR+BCGBtxJ2MTxz6CLWCVBSBV8O2aAj5c0YIAkGA7zthva9NH3C0asOww2OBY4mpVNfoQIDEKaFeA8wEuvsURg/c/CUC2MG5LAK/8tP+bAEYJ4csFgKd8Dxh2WYCBUUJcW4CkMgfQ3YQuC+CK1G9JoP55ySzgMBbdlABhsVpPUOBFteqAsKoOsA4rpu4LEBMtevSwqhKMalWCJu4ImUDnBeiD3qGzraq1gF9eC5hVawEdlQXu7rwAQ4o12R2Z0TpcDQ6PrwZhHyVQQlJ1XgBH1v+ArhwdI8Sn3gdYB+8D4JqURo2vY57ptAARnhqIceqCmENvhFSjN0zFVYkOAeQ0EpEX1AvFxLEsK0yiTgtASYwGvA8lAMEGagGQCQJ41DikgUXosgCmYFiuCrhvEwPwfZBAZAGHrh9CLYwlJESC2WEBVNovZ0FSwMdLY6mAp1yRFu43BwmJAgzIFnGXBRhaGcyiIhx9QdbyksjnUx2aBEw/a/VcqQf6dKY7nuH5uAYYuHwt4LiDbs8Cl0bnp8G/7dRJDsMgEERRyYwh2NAM18j9j5dqsYyUjXvhlvj2AagnwZ82wAbYABvgqQDZFY0AxWU5gPFR15ACSIb6HP59nS81ndfbj9nJJAmACoDoWUAJwcn7fQRAFQGwLeAOsAAIrsd/+Hk/bkBoVgCAHwHqEwIgUJLn/bMTPwECAKm2DIE4hlfSGBH7c6vpPgDuwGFZwM1ZSlRRKXM63m8P3IDbAEuAQu9OTb0HWvsFAJaAaUQ5BxXlTNTM2g8AEYFkYaCoam0S2r8EQJCSVRMOe4jthwB3KAtHXvuFDBT2M+ILnPzBpEIk3YgAAAAASUVORK5CYII=" /></a>
									</td>
								</tr>
								<tr>
									<td class="text-center" style="border:0px;">
										<a {{--href="lista-precios-py"--}} href="{{ url('files/lista-de-precios-PY-MiCorreo.pdf') }}?<?php echo $f; ?>" target="_blank">Responsable Inscripto</a> <!-- public/files/Lista de precios PY MiCorreo Enero 2020.pdf -->
									</td>
									<td class="text-center" style="border:0px;">
										<a {{--href="lista-precios-cf"--}} href="{{ url('files/lista-de-precios-CF-MiCorreo.pdf') }}?<?php echo $f; ?>" target="_blank">Monotributista y Consumidor Final</a> <!-- public/files/Lista de precios CF MiCorreo Enero 2020.pdf -->
									</td>
								</tr>
							</table>
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo23" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" id="linkc23a" data-toggle="collapse" data-parent="#accordion" href="#c23a">
								¿Cuál es el precio de Pickup?
							</a>
						</h4>
					</div>
					<div id="c23a" class="panel-collapse collapse">
						<div class="panel-body" style="width: 620px; text-align: justify;">
							El precio unitario es de ${{ number_format(App\Http\Controllers\ParametroController::getParametro('PRECIO_RETIRO_PICKUP') ?: 1000, 0, ',', '.') }} IVA Incluido.
							<br>
							Los días de Pickup son de lunes a viernes <!--(sábado solo por la mañana) -->
							<br>
							Escalas de bonificaciones de Pickup – Colecta:
							<ul>
								<li>15 o más paquetes: 100% de bonificación</li>
								<li>10 a 14 paquetes: 40% de bonificación</li>
								<li>1 a 9 paquetes: 0% de bonificación</li>
							</ul>
							Es importante que sepas que para aplicar la bonificación del Pick up se contabilizaran los paquetes que abones en una misma operación. Recordá también que podrás despachar tus paquetes en la sucursal que elegiste aunque tengas habilitado el servicio de Pick up.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo24" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c24">
								¿Cómo puedo pagar mis envíos?
							</a>
						</h4>
					</div>
					<div id="c24" class="panel-collapse collapse">
						<div class="panel-body" style="width: 620px; text-align: justify;">
							Existe la posibilidad de realizar el pago de los envíos de diferentes maneras, ya sea realizando una carga de saldo con tarjeta de crédito o a trav&eacute;s de Mercado Pago en tu cuenta e ir consumiendo el mismo con cada envío, o bien, realizar el pago, tambi&eacute;n mediante tarjeta de cr&eacute;dito o Mercado Pago, ante cada envío generado. Si cargás saldo en tu cuenta, este podrá ser utilizado por aquellos usuarios adicionales con perfil con pago.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo25" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c25">
								¿Cómo recargo mi saldo?
							</a>
						</h4>
					</div>
					<div id="c25" class="panel-collapse collapse">
						<div class="panel-body" style="width: 620px; text-align: justify;">
							Para recargar tu saldo tenés que seleccionar la opción “Mi Saldo”>”Recargar saldo” y seguir el proceso. <br />
							Podés usar las tarjetas de crédito Visa o MasterCard de cualquier entidad bancaria o a través de Mercado Pago.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo26" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c26">
								¿Puedo pagar en sucursales de Correo Argentino?
							</a>
						</h4>
					</div>
					<div id="c26" class="panel-collapse collapse">
						<div class="panel-body" style="width: 620px; text-align: justify;">
							No, el pago de los envíos se realiza únicamente de forma online desde el sitio.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo27" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c27">
								¿Cómo obtengo mi comprobante de pago?
							</a>
						</h4>
					</div>
					<div id="c27" class="panel-collapse collapse">
						<div class="panel-body" style="width: 620px; text-align: justify;">
							Los comprobantes estarán disponibles en la plataforma en la sección “Comprobantes” para tu control. Allí podrás verlos, descargarlos e imprimirlos.<br />
							En caso de querer visualizar comprobantes más antiguos que los que se muestran, debés utilizar el filtro de fechas y seleccionar el rango deseado.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo28" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c28">
								Paq.ar
							</a>
						</h4>
					</div>
					<div id="c28" class="panel-collapse collapse">
						<div class="panel-body">
							Paq.ar es nuestro nuevo servicio de envíos e-commerce que potenciará tus ventas.<br />
							Vendé sin distancias con información online durante todo el envío. Además, contás con la posibilidad de gestionar todos tus envíos desde donde quieras los 365 días del año.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo29" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c29">
								Estándar de entrega
							</a>
						</h4>
					</div>
					<div id="c29" class="panel-collapse collapse">
						<div class="panel-body">
							Paq.ar Clásico: Tu envío llegará al destinatario en 2 a 5 días hábiles desde su imposición, según origen y destino.<br />
							Paq.ar Expreso: Tu envío llegará al destinatario en 1 a 3 días hábiles desde su imposición, según origen y destino.<br />
							Paq.ar Hoy: Tu envío llegará al destinatario, en el mismo día de su imposición, de lunes a viernes hasta las 21 hs y según las zonas habilitadas para el servicio. * <br><br>
							* Para más información, consultar términos y condiciones
							<br>
							Para envíos PESADOS el estándar de entrega en el servicio podrá sufrir una ampliación de hasta 48hs. Para conocer que envíos son considerados pesados, hace click aquí. -> direccionar a PESO Y MEDIDAS MAXIMAS PERMITIDAS.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo30" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c30">
								Modalidades de entrega
							</a>
						</h4>
					</div>
					<div id="c30" class="panel-collapse collapse">
						<div class="panel-body"> <!-- kb-185 - change text -->
							<!--Las entregas pueden ser en nuestros más de 500 puntos habilitados para entrega de paquetes, a domicilio del destinatario en cualquier parte del país o a dentro de la red propia de lockers mibox.<br/>
							Lockers mibox: el cliente que elija recibir su compra por este medio, recibirá por mail un código QR o alfanumérico que usara para poder obtener su paquete. Este código deberá colocarlo en la pantalla del locker, firmar y automáticamente se abrirá la puerta del box que contiene su producto.
							Con esta modalidad de entrega, el cliente tiene 48hs para ir a retirar su compra sino volverá al remitente.-->
							La entrega de paquetes se hace únicamente a través de nuestros más de 4000 puntos habilitados en todo el país, los cuales incluye nuestras sucursales, Puntos PAQ.AR y domicilio.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo31" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c31">
								Modalidades de admisión
							</a>
						</h4>
					</div>
					<div id="c31" class="panel-collapse collapse">
						<div class="panel-body"> <!-- kb-185 - change text -->
							Clásico y Expreso: La recepción de paquetes se hace únicamente a través de nuestros más de 4000 puntos habilitados en todo el país, los cuales incluye nuestras sucursales, lockers y Puntos PAQ.AR. <br>
							Hoy: la recepción de paquetes de hace únicamente a través de pick up a domicilio.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo31" style="display: none;"> <?php /* kb-185 - add panel */ ?>
					<div class="panel-heading">
						<h4 class="panel-title">
							<a id="link31b" class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c31b">
								¿Como imponer en locker?
							</a>
						</h4>
					</div>
					<div id="c31b" class="panel-collapse collapse">
						<div class="panel-body">
							Paso a paso imposición de envíos en SmartLockers:<br /><br />
							<ol class="m-0">
								<li>Imprimí el rótulo del envío y pegalo en el paquete de forma prolija. Si tenés dudas de cómo embalar el paquete ingresá al siguiente link: <a href="https://www.correoargentino.com.ar/servicios/paqueteria/condiciones-de-embalaje" target="_blank"><u>aquí</u></a>.</li>
								<li>Acercate, con el envío listo para su entrega, al locker seleccionado para el despacho del envío.</li>
								<li>
									Una vez que estas frente a la pantalla del locker para comenzar podés:
									<ol type="a">
										<li>Escanear el código de barras que está impreso en el rótulo.</li>
										<li>En caso de que el lector del locker NO reconozca el código de barras, ingresá de forma manual los números del código de barras.</li>
									</ol>
								</li>
								<li>Depositá el paquete en el box, donde la puerta del locker deberá estar abierta.</li>
								<li>Cerrá la puerta del box y finalizá el proceso.</li>
							</ol>
							Observaciones:
							<br />
							- Recordá ingresar sólo 1(un) envío en cada box.<br />
							- No te olvides que tenes 24hs para depositar tus env&iacute;os en el Locker seleccionado<br /><!--// kb-191 - change-->
							- Tus envíos deben contar con su rótulo correspondiente, de lo contrario serán RECHAZADOS.<br />
							- En caso de no poder realizar el envío desde el locker seleccionado, podés acercarte a la sucursal más cercana para realizarlo.<br />
							- Tamaños de lockers disponibles:<br />
							<br />
							<table border="1" borderColor="silver" width="100%">
								<tr>
									<th style="padding:2px;">Tamaño</th>
									<th style="padding:2px;">Alto</th>
									<th style="padding:2px;">Largo</th>
									<th style="padding:2px;">Ancho</th>
								</tr>
								<tr>
									<td style="padding:2px;">XS</td>
									<td style="padding:2px;text-align:right;">8,50</td>
									<td style="padding:2px;text-align:right;">52,00</td>
									<td style="padding:2px;text-align:right;">14,00</td>
								</tr>
								<tr>
									<td style="padding:2px;">S</td>
									<td style="padding:2px;text-align:right;">5,50</td>
									<td style="padding:2px;text-align:right;">52,00</td>
									<td style="padding:2px;text-align:right;">32,00</td>
								</tr>
								<tr>
									<td style="padding:2px;">M</td>
									<td style="padding:2px;text-align:right;">14,00</td>
									<td style="padding:2px;text-align:right;">52,00</td>
									<td style="padding:2px;text-align:right;">32,00</td>
								</tr>
								<tr>
									<td style="padding:2px;">L</td>
									<td style="padding:2px;text-align:right;">31,00</td>
									<td style="padding:2px;text-align:right;">52,00</td>
									<td style="padding:2px;text-align:right;">32,00</td>
								</tr>
								<tr>
									<td style="padding:2px;">XL</td>
									<td style="padding:2px;text-align:right;">68,00</td>
									<td style="padding:2px;text-align:right;">52,00</td>
									<td style="padding:2px;text-align:right;">32,00</td>
								</tr>
							</table>
							<br>
							*Servicio no disponible momentáneamente.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo32" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c32">
								Pick up – Colecta
							</a>
						</h4>
					</div>
					<div id="c32" class="panel-collapse collapse">
						<div class="panel-body">
							Si querés que pasemos a retirar tus envíos podrás gestionarlo desde <strong>“Mi perfil”>“Domicilios”</strong>. Acá tendrás que cargar tu dirección y franja horaria que más te convenga (por la mañana o por la tarde). Los días de pick up son de lunes a sábado (Sábado solo por la mañana). Una vez que avances, revisaremos si tu dirección se encuentra dentro de las zonas alcanzadas por Correo Argentino y te informaremos si es factible brindarte este servicio.
							En caso de que no sea posible y contás con otra dirección, podes probar cambiándola y comenzará el proceso nuevamente.<br />
							Una vez confirmado y abonado, un transporte pasara a buscar tus envíos por la dirección cargada.
							<br />
							Consultá el precio del servicio y las bonificaciones vigentes desde <a href="#c23a" onclick="clickFaqc23a();" style="color:#184ec9;"><u>aquí</u></a>.
							<br>
							Los días de Pick up de Paq.ar hoy, son de lunes a viernes desde las 13 hs y sin costo adicional.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo33" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" id="linkc33" data-toggle="collapse" data-parent="#accordion" href="#c33">
								Alcance
							</a>
						</h4>
					</div>
					<div id="c33" class="panel-collapse collapse">
						<div class="panel-body">
							Clásico y Expreso: El alcance es nacional. Podés realizar tus envíos desde y hacia cualquier parte de Argentina. <br />
							Hoy: El alcance es CABA y AMBA.<br />
							*Puede sufrir modificaciones según disponibilidad del servicio, para más información, consultar términos y condiciones, apartado "Descripción del producto".
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo33" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c55">
								Promociones
							</a>
						</h4>
					</div>
					<div id="c55" class="panel-collapse collapse">
						<div class="panel-body">
							Las promociones se canjean previo a la carga de un envió. Para canjear tu cupón tenés que dirigirte la opción "Mi Perfil"> "Mis promociones" e ingresar el cupón.<br /><br />
							La carga del cupón se realiza una única vez por promoción y aplica sobre la fecha de vigencia establecida en los términos y condiciones.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo34" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c34">
								Peso y medidas máximas permitidas
							</a>
						</h4>
					</div>
					<div id="c34" class="panel-collapse collapse">
						<div class="panel-body">
							Tu envío puede pesar hasta 50 kilos para ser admitido.<br />
							<br />
							Las medidas máximas permitidas son hasta 300 cm sumando largo, ancho y alto (ninguno mayor a 200 cm).</br>
							Si querés conocer las condiciones de embalaje ingresa <a href="https://www.correoargentino.com.ar/servicios/paqueteria/condiciones-de-embalaje0"><u>aquí</u></a>.<br />
							Nota: Es importante que peses cuidadosamente tu paquete antes de llevarlo a la sucursal dado que podría ser rechazado por <a href="#c36" onclick="clickFaqc36();" style="color:#184ec9;"><u>Diferencia de peso</u></a>.
							<br>
							Para envíos que cumplan con alguna de estas características el estándar de entrega podría sufrir un agregado de hasta 48hs por tratarse de envíos voluminosos *:
							<br>
							-Mayores a 30kg reales y menores a 50 kg reales.<br>
							-Más de 120cm alguno de sus lados.<br>
							-Más de 200cm sumadas las tres dimensiones (largo, ancho y alto).<br>
							<br><br>
							*Te aconsejamos para estos envíos seleccionar Sucursales de Correo como Puntos de Admisión y/o entrega.<br>
							En estos casos para el cálculo de peso volumétrico se tomarán en cuenta dichos factores para aforar de distinta manera que a un envío de medidas y pesos menores a los mencionados anteriormente.
							<br><br>
							Si no informo correctamente los valores de las dimensiones, el Correo puede verificar las dimensiones y pesos reales en cualquier etapa del proceso y facturar los kg adicionales que surgen del control para que sean abonados.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo35" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c35">
								Precios del envío
							</a>
						</h4>
					</div>
					<div id="c35" class="panel-collapse collapse">
						<div class="panel-body">
							Los precios son establecidos de acuerdo a tres variables: distancia (según origen y destino), peso del paquete (el mayor entre peso real y peso volumétrico) y tipo de entrega.<br />
							Para este servicio elaboramos una lógica compuesta de zonas radiales y móviles determinadas de acuerdo al punto de admisión del paquete y su destino.
							El resultado de combinar la zona, el tipo de entrega y el peso (el mayor entre peso real y peso volumétrico) del paquete es lo que permite obtener el precio del servicio.
							<br />Para mayor información, consultar la lista de precios en: <!-- kb-155 -->
							<br /><br />
							<table class="table">
								<tr>
									<td class="text-center" style="border:0px;">
										<a {{--href="lista-precios-py"--}} href="{{ url('files/lista-de-precios-PY-MiCorreo.pdf') }}?<?php echo $f; ?>" target="_blank"><img style="width:50px;height:50px;" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAQAAAAEACAMAAABrrFhUAAAC/VBMVEUAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAICAgAAAAAAABVVVXKysrPz8+WlpaDg4N7e3vW1tbNzc3Z2dnS0tLLy8usrKzNzc3FxcWkpKRDQ0Pg4ODFxcXDw8PKysrLy8vAwMC0tLTKysr////7+/v4+Pj19fXy8vL/AADv7+8xNjP77+/t7e3h4eHn5+f98fHk5ORiAADY2Njp6enf39/b29vS0tLU1NS7AAC3AADd3d3MzMzKysrCAAC/AAD+8/PPz8+rAACoAAClAAC9vb2iAADSCQm0AACuAACfAACysrLKAgKxAADgGhp0AACZAQHFAADAwMCcAABwAADiHh7oJyfDw8N4AACVAACZmpntLi7UCwvPBQXIyMjkISHGxsbnNDRsAADcFhbRBwfZERG7u7vvMTHrKirWDQ3NBATHAQGOAAD1OzvzNzfmIyO4uLjxNDTXDw+1tbV8AADqNjb/Dw+SAABpAADkMTKMjY32zc36Rkb+Tk6LAADHHR3bExPsODn8S0v40NCvr6+lpqaenp5laGbfLi7XKCi2FBTIAQHeGBisrKyXl5e8FhaGAADxy8vBGhqoqKj+Pj72PT3bKyv56emvEBCAgoHTJSWpDQ3iMDCjCgqqqqqhoaHLISH/Hx/8fHz7SEj/Ly+dBgZmAAD5Q0P83d34QkJjAADFxcWSkpLPIyP8zc1ydXP3QED97e2BAAD+np771tb8vb2Hh4dYXFlLT00+Q0DMAgKjo6P3Pz/0eHn+bm79ra2urq6xsbHvOzv5u7v1p6hlAAD60tL8jIz1tbWxs7L+fn58fHy1Dg7PHh7EFhb5mpqUlJR4eHj7a2v11dXolJT54uPvnJz+Xl7/YGD1wsPpRlOvBwf8PDzvhItxcXHjWl/9XV38LS3mBATwAgJ+fn7na234WlraAADxkpd+gX/KXFzSRUXchYXjtrZsbGy9MjLclJTBg4O3b2/LNjbhCB600HnUAAAALnRSTlMABQsbEzVVKESBD2MlcWs/FiIeLUw4O/b1WlNJ7Obdzsh2vZxoScazpqGQi4t+ogCjHQAAHnBJREFUeNrsnHlwnGMAxtETRdq67/u+mmTYNLY5yK5aRMsqtY4lWOvoUufqOhtHSdpxpVSGOhPH0JIaZcofoiMhtDNUS8VMneNoGfcx43nf93n3/T5vPt9usto147dI1rc7k+f3Pe/xbbK73v/8z//8Tz9Zfy2zXlGxvmCDtcb6GxSZA5V+o402Grx22GgjoaF4FMj8CF8yaG1RUgIJRaNA5h9cUhnIhSpJHah2EAS1pCZLBIQkYZBIJJPJjng8FouHItsfAAfFokDlH7WWBMBAfX0qHNl+m0Elg4vDgMo/ggL8FQSMgjojANQGPRRQgFAQlwZSqVRt3Z6jBokSrHMDKMBGyD8aAvLvABUEacBfQIccBClBdd12RVECCBg8aOToLSAgZ6QCYjrAFlCBLcHdgXS6pnpfUYJ1bQAFGDxq2JDNAoHKnG4cBgFLAA3kLCCTSVbvOHJQyboeBmIEoADDA3lhGmB3wBIAssMg2SENSAGZWDC45SgMg3VmgALECNicDfC/GQO2gFrxr7+AmBIQjaaCwd3XtQExBYwYstnmlXmQ30xABZJwQq+FqTQERGO1tbuNXHcTAedATAHDhwZIf3cDjE7s8GGJboAQEO3ubm5O1EZ2Gsn1sKBXNrneNlBrwPChdXlgQhvs2AhO0H2QFHTI+LIAGeTv6qqtiew4opBTIS9scmUw8g/DCNi4Nk88Sw4SJEnikpgkBdIAA6C7uaWlpau6NrL9ME4Ehcl/x2OSGzXne8NHyMffoXlQcafiEcULkifIrZr7NfeSuzQPaR4lj5NnyORoc3NLW1trfbAmUrsdDRRkX8fsJvm1feF0QAV5G7AF3JWHAPQf+WfODMJAzTaYCGhgwKu6TGRlv83wNwk0IHALoAJbgMl/K+OLm0Cnxz8+8SdPbsMAEAKi1bUwsAsXgwIsajq+M/mbzG6wDZgOqPju/I+4BDxhNUDlv9enAEDGFwJmtkkBne21MBCK7EcDAxVQMorxmV7ld2AZsAS4R8Cddn5z/k165md8UwBiFQACWjEFtkFAS50wENqnEAbWx76W+Rmf+Q0++YFrBHjPAMaAGQAa7wkgW4CzOpWA9vb2oDQQ3pUGBihghBLwNLhdcLPmdgX+/01g3rx5zz23cOHC1x8AV4ArJVeDi8HZgksEZ0iuAueB0wUnCe6550LBjBlTwLRpU6dOPeeccyZMmHDRRRede+mll54I7r7slFOOBOPHjz8cHCGYOHHiJJlfCOiSAmalA3VBGEhiS1TCTWH/BQyCAIElwEiAAYEw8BwMvC4NgH4ZmGEZgAAauNsyoASI/GhAW1dzd1drZ/usWZUB2YEktkQ0MBABag64yQjwM8AOUED+BqbQAAQYA6yAMjDebUDmh4DmaLeowKyGSKXoQCSc3H7EKG4KByBArQIIaClgfiNgnlUBCvAwcJ7LwD1OA9NoYILbAATQwOHGgBwB18+EgGhz28xZDQ1t42QHYGDrYTQwMAFgHhLSgRtOAmyALeBKCuh3BfwHAeILAS1KQHvD7NkV4yqr6rAhCndsPYBtMQWojfBzOL8ISQsGpGd8rzkgXwH5V+AsS0Dw0IrKQDUMoAP9f42EAu4Ajz22cCHizaMFA8Or9Ii/5I1Vixa9dJRk7qK3lt/kyL+45xV1bOzYsfPfWfr9JxwDFNDT5KKxsbGHAvxmARH/egjojmaaW1oxB8xOl4+rqKySBjoGZIACwAOvv75QSKAGA7MjvDj7i5DPxao12fPPY8hP5n9/vqMBTWOzHKJozGUMAORXAnBJ3CUFzC4VBgLaAC8M+ingQcEdVzwAYAEaAFUwuMouZ3+GdLKc+S0BoPfzvgXgRgHI7y2ABkT8yy9vbY5m0pnm1k4IWHBoqepALQzEB2CAAsAVEqWBKgjuEBxHSIse5KcA5nfwFvNbDRibhwDEFwIyUsBMIaDqYBpABxLxcP8MUMCdkisBArpgaIMUYLPkbApgfMsABZj8bIDHHGAJuFzQhgJIAe0QEDp4TOmh7EAoEd9qOxrov4Crr76S2CqAPtCngJfU/L9I5Ld5Q+R3CyCNegrwEXA5BaRTENAmBUQPUgYCNJDYlgb6IeARcOcjV2uwsnuBoxQw/2KwJGtj+SWCRSr+O2IF/KSnN5t3tVoDKaD34yyfOwtgLYOcBCnglluUgO4WbAVnL2g4kAbkpjicjCe34aVRvwSAiwk1eMHMi9S8t5QCFsnV/52xSgA3AG9lZ0KZXwto0psA7gL8CzAR8UELBOC14S4pYPpBxgA2xaF+GaCAF15YtmzZC2dLLvZDCzhb0UsDYu9jBJwnOT1rYLHcBWsBdn5TgMvcBaCAWyRdmTR+Uy6XAQgYcyAN6MuCWP4GKGCZBKfwbAsT/GxiBMjW93DeW+0UoOKD+RSwSmwBKeCQJo/8ngWggPu0gDYpYNyB0kC57AANbEsD/RVgoAwbjHPTebR+sT7HYtwbAacrVo8ld1xIAZj5mkR8r/Ov87svhkT8+yAgBQHpaAvWwQXTAwdKA6XlsgNyQ5S3AQq4VXJGFgTzRAkQE53ECBDDngKaEJ0rX68+LK4AmhAfNJr4OeafiPQuAe0QEER+PQqwGNKAWQ3zFoAEZ/hias7rnc+Z8JPzgBbA9KCHhz+eAZq49nnE985PAc3pevEroqi4GlgxPXIQ8nMU6A1RvgYo4H2JSHCVwU8AH6bnOTno9Synwt8DdEGaxPWfFuCK7zr9Hvknifgvv6wFdEkBiYMOkgJgwFwYwYDeE+Yt4PTznFCHhRnnkvNfMifdCFDhLwRfjnXM/I0UYMX3yz8J8UE0VR+PQ4BaBmJKABS4NsWxrbSBvAU4Oc8L9zg/f76uuHOr14TsZAb3fXOnAQqY25jlR5/4zD8J6Y2ATLdcBlIHH+TsADfF+RmggHslCECQzJsmI+DLj+eOJTfKzutjKrt89fMQMhU08hLA8KU7vp0f8cHxSkAmFYvHY0LATCFgDA2YDZEyUJ+PAQp4D7d7FCf5gJA2H6vGawEqO4AAhhbzHhvgFCCXfu/4zC8EXHPNNUpAfTra1op1MD1m4AYo4D3JhQ7uceMnYD6fZrZ6gmkCHVUM+z4E2PHt0w+ukWQwApIdahZsWJEpHXOw00B5dlMMA6NpIB8BU2YoLvSEIS0W3aGeOQXHDlE7HTBVwqS9E/oWgPSA6d3xAeMffXRWQIcQkJHLQKp0jDRgtgPKADogDZTQQE4CPoWAaVOczPDCFtDz4BTSaBZ6cA54jEkbxZTfhwCPk2/ii/xSwJlnngkByWRHTF4NQEC5baBSdyC1lXitOFcBn0qmCqZppnih9rOGVavxaJ5ys87plf5LLeBcwMO9H2X580jvk6/jg2OQXgtAwdNyGYiVlxoD1oVR/Q4wwE1xjgLOUUx1Mc1Cr2VyPev5/M6pGjxXC0ByLvQfUcBHWO9e04cvA6cAK71H/GO0gFgykUiIdUBcDcQPhYFSlwHnZUFqpxE04C/gaMkEB+cQW4o5y074tEbTdzResIoCVp8IeHiOCW+n1/GZHvHBsWeeeTKAgLAS0IxZMDHONlBKA6IDqZ1pwF/AMRL8uBdpJnhjzrKbi0Cj6bva4y07hCy7G9P9HAo4UsLwHul58mX8Y49FegoII5raCoUqYICjwL4sCMPTXiN4aegn4FjJpeBcFxBi4zzL5FyNPib6/tprOOd6BKyUndcC9Jn3Sc/44DgR/7TThIBQGJOAvCAM11VVVlRUBCrGQUSfF0b1u9GAn4DjJCeS18ClmnMt3GeZZ5roYycCvL5997K5FPCT7LwWYIXnuPdID06TpGOJUCSEZNkXRV59+NsPPnjxi19++eWLhtb6mnEHuzfF9fvz5QEfASdILlPcLaALGnGhQ76m4aOcg/wyTnN6Bph7q6y8FsDsOrx3esY/4QSZ/wIpIMIKtLbTwLsfvPjiF5rp0UglDUSwHYj5/CUVBZwqwc94ShbaoBEDQlKA8/9eRnTCUwRH3or8XAPGAyPAZLfD2+kFp10gSMUTEQiQ06D8LfmK6TDw8LvvogWSDwTvTk9XswMw4PPXdErAZMl4AAmEOmxMSBvnLHfrT706/0r2XR92Z/cOz/Q4ORc4BHAW6GrrhAF04FXRAkgA4j/49tuHp8eraSC+LQ34CzhcMF5DHTYmpOexuXPmzFnJ8OLujyy8fqoruzu8nR5MnnzBBTeAVDwcqalRFRCDAAYwCoQC9ODhb6EBID8MvPpqaw0MQFWHdWFkCzhLcsQRh1uMtzEzmdcxYvLrwuunqujM7hMe6cENgmdTHaEagAooA/gVERSgBeBVpYFAwPTpnSFeGPGywE/AxCMMkGHrcPfY65idfyKZpJ/qld0OL8HPdsOz4O36ZKimFrNbKCENYBSgBFAwe8ECSKAGgPxCwIIFrXJDtAMvC7wFXC/BWZloOMILncLzmJuf752kyQo4Wke3sjO8hOElz7799tvPPy8FBOUgwJmVvyUTfzcKB5CwYsUKakB2ClgxOxMSW0JeFngKuFxyPJhkoA4LtwDrmIu5P/8qu06yApic0XV268wTnJznwWGHxZKRWvkOo1A40SE6kIniz8ehAA5gAYgyUIMS0NCewIXR3twU/7OAoyXHa+jDwgxkm4+d4ef8tppV1+inMjmjO7Pb4dWfRhwmiSWEgCAGgTJQLxWoP6DuhIZ2lmE2yiBZsaJh1qx0IhbbhVtCDwG3SI6RHK2hj3y56wfJr3w+m04Q3E7O6HZ2hgdaQLgmGKyGATEKwkmlQDho7hLvIxB00gI0CPDNrPbuRCxpL4a2gGPJMRoayRdGtmMzOJPb0ZHdDq9+MW4EVEMADMgSSAWiBpkM3kwiQBnYhlmSBvzb3tqSiPE1Mg8B90mO0xxLtJA8YWI7tR2cye3oJrvAJaCuWnUACmQLpAMUQb6rrhtdaFEWZrYDkb+zFQbs10dsAaeekOU4Yivxh4Ht0MxtJ7ezMzzBz/Z3ATQQkm8xhwMhgRbEiBDzghwTmCA7Z7a2trWEY7saA5aAlyWTJ59q0DYsKX4wrh2asa3gTG5HZ3agBcRDtdV1ePddNYACEBE1CPM91kJDfbYLsgzSAvK3RMOx3UdwEHgJOAtMNhgf3lq8w9qhmdsOzuR2dg1+NiOgCgKEAf2G0wiQTYAF/QZDSACYFzgkQHc0rHaEqIAt4JqcONODk//GaS4ucHKD5lmB2t2Aw3IkHqmtqwo4FABVBDZBVEFJAGmQnR2jmVSS+yFfAXZc/9TM7Z/cP7q/gEAABqQCoAywCebNxnpakMukIJNOhrESiArYAhgq78yMbef2T87o+QoI1qn3Ylc5FeCmLYSALEJSSgBypwDSqVRkD1bAesuMb1o7tXduBreSDyQ66aAAIAeC9UkUnBE4L0KAQK4PyF8f3wMV6EvASObyS+wfm7kZ3JxzJh8oyZpgVSD7XnSWwNkDSqADISHJHtSnYrH48CEj5Biw3jbnk9XK7JObwQuYnIRrqp0CAByYHtCAa1bktAgwJDbfAmMAK6H9aQCjh2yxWc4MH7750I033WTDaOFo+ePX8YL7/4i6wWpOoun6pBwBFfZnEpgesAl6UpTAgtgmdCQTm28xeqQ1CfAjYUYPyRW4UgbqC8bv8s8kfs88ceKJf2ZcR1KSNIZwfSwZQgEqKcDqgVFgeuD8JAoQHroZJwHrQ3EGjRo5IleGDRs9ZLPhQzfeJFwofvpO8GM4HL9TfLHBKUyEQxHsglAASSUxCoCzB8AsDJAgCA3dTE0C9tvHB5eUlAzKlVHi4wPQgWCBiHwt+Q3f/oyvPwUJ5zVGwQsBIr+nAO6OgF0DDgYjoDAfoFBVID76RjKnCqzGN+6jLDhujE/szyepA1RQTQO6BWTo8CHDbAEwkBf8CI3Nh1YUiDVlEnXnybKyjypsmNXcNx2wBCiyLSDeAigh95tYOIfhM0QOLRBfyfxfqTuLy8qeth4xzgUdWD0wjTEOMHAcEiigEJ84ID5FprxAlEk+U3d6rysrcx2lg3L8CjgrwDgwPbAFwAAVKIpVwEolYA3vLqYAhwJKGIfbP3fA/rge92xanAKWKgGLtQ9bgDbg0QHlIOAhQEmAgf+KgPKvIMBS4OgAybUDpgf/FQGLKcBjFNjDAB3wEMCt0X9MwNLryoF3B/pU0OdqANwdKE4BPX8TsArrgXcHGJ8zgd2B/6AA0wDyIb/69ID498CIKLSA0kLcjADeL1/e58MowJ4NfXtgBPxHGrCy3BvLQC67AlL0DTDnujSnDlCBx65gLQgoLQyrKKDUF+XG3QTg3YMAcA6GQgsoTAVKeS2Q28OJDO8aCzK4ulkCAhRQnA3ICiBLS71xK0B8vxXB/ZGeRdoAdTn8JOLJuz346n3zXBGMAHcHKh0CirQBn5VJeK/XdzLIb0UIkCJuwIdKwEoVrwcCfJ7ADjC9NEDsmcB0IFC0DVisBHDsf+jfgDw7YFpQpA3gRmCJivfVct8G+HaALbAEFGkD+JLQh2oKQBNyhC0wWC0gFFG0AlzrYE9uAvRcAAs6PIeCUwC7UPQC1DJwnZoC8mgAW6AVWPsiqwPFKmCNYxl4El9yjc8WmPTmFZO/daDIBSxRAnrUfFCaD8jPYUCsgWAoXgFLzeXQ8nwEcEUw+c31gS2gsogFOGbBNdgS949y4NeDQgsYU6AbrgYkcgr4LL+nAi4HwK8HRdsAzoKrSlfKHhSgA3TAF02KvgGcBZeIb9bk+2SiO2BqYFpQ9A3gLHh76e1lZU+V2vR3b0gD4N8RULgKKAHX9ZZBQP7PZ3ojoNzuAG5F3AD9ksAa7gZIQVYDMxMUcwP+Is+MdVOHoTD8SHHwC3qpWO4zWPIcK0OmSIhmTYYgccWCRAeWO9CXuE3z246CAy05kQ7tl7ZKoI04vz8fG2ql5697lGA1COvBIgGkdOykx6SPMe4EMROoA1iRHUY6VPrgLbwJ0c8N+wD4GpC+S/AvfZDVyIKYA3wNSE8SnB42ABasnAV+RQgfHDE2wDeBXUpA1ATeAZi5PRCEfhD+j9DRicA6ANcEMlzOjiFMBgfzAFwTeCMoH7MAFnQ/niCAnW+CgCKDsQWcAzCScg6gE6xCJ2AfQKool4HQED3cA9hJcKEqH5PArwcr3gH8kQBtkL4T8A7gTQK0QdpOkPIPwEqPMimgmwqAcQCZDBypy+++mAdwlAOydCnIAxBER6p7+YMCgvD4AO2ArQEvff1viypAbwDdEF3Q/i9eAUF5LBWAoOJVfvLqTmQm6FkiAKIBElZ2vAshnAIW9yY92BpgVO99OJXKiCUgDoBUANS8hwKXJRQQTA3I+hboLnpeBBH8DTi6FvhJiwDef48B/Zivu9P04/vk+yA9LFcBCNB2d+swfhL8EgO07MgFwCTAQ6TwDADlHoUjTIJazId/AHgbJIbkSKARs2EfQBvreC9uOzR3LXyCAHR049e4NmDEPNgHcCUAONEkwD+AqAB4AtuDGfAPAAKcxBUm928KHuYJAsA4F+KKsB86k80C+gCSmUfrBjnynCjVoA8kFAc/AyYEACGBUpBAHwCZACK56YA6ih9pQBAgEVfAgTmNgHsP8ALAgLgDICt/ngF3BcBq+OjnA9x7wHAPMD1mBjGhF46eHfNUBoRNYLwWFCRq6bFGDCnatrUDjm1rhId7D2hQ0+2R6zgq6ciaj+uuaq1zGUdf9jBleQOSOWQQILlPOSgWp7fJ6iKJQh3ADAO2EOD+PTrW8rtcTOxWjAz4sgBFY7WS3yc3yxuwqAAdrV1P1660PltrmyqwtVZnPoGEswH9y8ySSUxT35zudtKdTVP3d98mIxgFcJB4id8oXumzGl6i0UVpujV2zTcAo6YFqGx+XXq9rzbd4B6UHHAuk0lKLRXfAKYEKLbjOZ+vD1Ux9Pssh+htMslZsg0AAujRmI2GPj/vq9iqgAjuz4QD2wBQQjWsvs5kIFuj9igFJoIj38cz2HANoIC+8ep13RTJHTYH/IFjvTUR0bgGgG1deVW90ocq+SJbLQHIbTn6jYZpABVa+KcM+9wV/59cK1h1E4iifzSCwVXI1i77A1m66V8IFd6iFHHXVaAI3eSRhatICEFdNNk8mpp9aRoIXRVe96XOzBmv8Zk802eMocfU6IymnnPP3Llje7eenmmkXDkS8H6Rh33d6+oQQOgyn69UiY/In43Vd7uqQLy/X47srBLspgCqCA7uUQ0uyarNaADMuynAR/hW+uAOCfxFmD6pG5FjOynAhrz6faU1hdlqU1oyLqnzogKwMz+B3YPxkfJYAx8gWGw2I4GyseR1nXAAaqAVPVcDOPozD392u5/vqb9pAc4P1QJ1Cx67EQNIekxsh9j/ev8jCN4GHXIATYGsGMBG9pCBpAjearuvu4cfPy+WA+pFCN+zWT4FbmhYsobo0w8RHvfa7sfnr9obfnJtB8w2q2xny/Q/o4emgwb2RdkhwD4bAJ/Qf61ZgGM+5mXJkioUdJAEL9zTF+H9Tttp+8dADgF2mSRYL/VNBOkpKhR1G+2a1IA27fPjg/btYfeFOpoXoMYW3CHok3wVyC6xPW3S9rv953cF/tcQQNvY4L/OSzR2ka2qSfvyDca4jgPkv2rZgn+QZ0DW3gb2V3IA0p4tPK/dUQZk19qaFqBO+HsTyX+FDNg25ys6QJvbnP9MXDWzqQa80NY1B8y458E/HwCbf+PP8Vxn1xyQ2Z/irwbA+NQdx5n0P3AcuZc6n99adMDCLvJXA2Bx4o5Xgsirqsd+ZXAcuQ+dHXPAvFfkrxaBy1NG9gQRTzuXYxcFAP+x4r/u4fzUsxkSN+UAdgRLWfJMcTpVA4CdwAACDCr6TNHDgOrOemhaAI1VfNj8kP9sggHAT7QjH+ZCgPRpJzjirF5n9Ye14oA5Sj4GbOX5RNA/it8Q4PdNOaBK5RXFm59DDxii2gN8F2cs+J/oySU35oCpfRjvaU8ZAkyr0RfR57vbcsBTkSdY8zEJVQFs2WkDvOYsTLFjN50DNnjvD7IqAU5meIZjcHgNIGYC66YcUJY4wHt/xJptKQGcNADzRP7jVELqYqmXGJ5LHEVj3/EysZw+TlWnGcZGlLXS7XoaJkYcpm06YIsBQKdkiJMOkLGPeCakvBAZAtHrQpB1xwCcAwdgFklMskaMCz29tRwQFBMe8V8T9VMD2WQh/+qrACYGIIWQjfIYMyYJkMuSDPCXpXRhpOOBLu0AlICjUvy37FlYRgZdfg3R5hEDckBYbLFIAEJ0WFmSWVoQAFPA4kz+4BWDjAUHg0+YFAQYiqPQTGVjvyBA7EvLQ0BxEg76IS5sRwC55pHz36gWfyAR2Y/pYsgWDZCS64kWzw9CAR8C4NA30I0BEOW/Y7UpwFrUP+Nz+GP+A0GqjAyHDo3c1/180CS5ALEOfXB/hJIC/VGbQ2CahX/ZA5asDlL1uF6+IHQL1g0VL0dGmFQZKgFcRonPRG9M7jL0NgTAOoDR/+S056wG4F1dxTVFEwKHVqNk5xjHZmEVrRtodHP74CazHQHYYpTlgJ7CaMpqgeb/IYYzHtspFXsIMPHyqJNUcYR8EBK2SVsRABIA45rhR+BCGBtxJ2MTxz6CLWCVBSBV8O2aAj5c0YIAkGA7zthva9NH3C0asOww2OBY4mpVNfoQIDEKaFeA8wEuvsURg/c/CUC2MG5LAK/8tP+bAEYJ4csFgKd8Dxh2WYCBUUJcW4CkMgfQ3YQuC+CK1G9JoP55ySzgMBbdlABhsVpPUOBFteqAsKoOsA4rpu4LEBMtevSwqhKMalWCJu4ImUDnBeiD3qGzraq1gF9eC5hVawEdlQXu7rwAQ4o12R2Z0TpcDQ6PrwZhHyVQQlJ1XgBH1v+ArhwdI8Sn3gdYB+8D4JqURo2vY57ptAARnhqIceqCmENvhFSjN0zFVYkOAeQ0EpEX1AvFxLEsK0yiTgtASYwGvA8lAMEGagGQCQJ41DikgUXosgCmYFiuCrhvEwPwfZBAZAGHrh9CLYwlJESC2WEBVNovZ0FSwMdLY6mAp1yRFu43BwmJAgzIFnGXBRhaGcyiIhx9QdbyksjnUx2aBEw/a/VcqQf6dKY7nuH5uAYYuHwt4LiDbs8Cl0bnp8G/7dRJDsMgEERRyYwh2NAM18j9j5dqsYyUjXvhlvj2AagnwZ82wAbYABvgqQDZFY0AxWU5gPFR15ACSIb6HP59nS81ndfbj9nJJAmACoDoWUAJwcn7fQRAFQGwLeAOsAAIrsd/+Hk/bkBoVgCAHwHqEwIgUJLn/bMTPwECAKm2DIE4hlfSGBH7c6vpPgDuwGFZwM1ZSlRRKXM63m8P3IDbAEuAQu9OTb0HWvsFAJaAaUQ5BxXlTNTM2g8AEYFkYaCoam0S2r8EQJCSVRMOe4jthwB3KAtHXvuFDBT2M+ILnPzBpEIk3YgAAAAASUVORK5CYII=" /></a>
									</td>
									<td class="text-center" style="border:0px;">
										<a {{--href="lista-precios-cf"--}} href="{{ url('files/lista-de-precios-CF-MiCorreo.pdf') }}?<?php echo $f; ?>" target="_blank"><img style="width:50px;height:50px;" src="data:image/png;base64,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" /></a>
									</td>
								</tr>
								<tr>
									<td class="text-center" style="border:0px;">
										<a {{--href="lista-precios-py"--}} href="{{ url('files/lista-de-precios-PY-MiCorreo.pdf') }}?<?php echo $f; ?>" target="_blank">Responsable Inscripto</a> <!-- public/files/Lista de precios PY MiCorreo Enero 2020.pdf -->
									</td>
									<td class="text-center" style="border:0px;">
										<a {{--href="lista-precios-cf"--}} href="{{ url('files/lista-de-precios-CF-MiCorreo.pdf') }}?<?php echo $f; ?>" target="_blank">Monotributista y Consumidor Final</a> <!-- public/files/Lista de precios CF MiCorreo Enero 2020.pdf -->
									</td>
								</tr>
							</table>
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo36" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" id="linkc36" data-toggle="collapse" data-parent="#accordion" href="#c36">
								Diferencia de peso
							</a>
						</h4>
					</div>
					<div id="c36" class="panel-collapse collapse">
						<div class="panel-body">
							Para aquellos casos donde el peso informado del paquete no coincida con el peso real podras:
							<br>
							<br>
							<ul>
								<li>Reacondicionar tu paquete.</li>
								<li>Cancelar la preimposición y generar un nuevo envío con el peso correcto. Al cancelar la preimposición te reintegraremos el importe en tu saldo.</li>
								<li>Abonar la diferencia por kg excedente en las sucursales al momento de la admisión.</li>
							</ul>
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo37" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c37">
								<!-- Condiciones de entrega --><!-- kb-185 - change text -->
								Condiciones de entrega y plazo de guarda
							</a>
						</h4>
					</div>
					<div id="c37" class="panel-collapse collapse">
						<div class="panel-body"> <!-- kb-185 - change text -->
							<!--p><strong>Entregas a domicilio:</strong> se realiza a cualquier persona mayor de 16 años, que se encuentre en el domicilio del destinatario. La entrega es bajo firma del receptor o persona autorizada consignando fecha y hora.</p>
							<p><strong>Entrega en sucursal:</strong> la persona que retire el paquete debe ser mayor de 16 años. Cuando el destinatario del paquete se presenta a retirarlo debe hacerlo con un documento para acreditar su identidad. Si autoriza a otra persona, esta se debe presentar con la Autorización de Retiro, con una copia del documento del destinatario y el documento propio.</p>
							<p><strong>Entrega en locker:</strong> la persona que retire el paquete debe tener un código QR o alfanumérico que debe haber recibido anteriormente vía email.<br/>En caso de que el envío no pueda ser entregado y pasado el tiempo de guarda, el paquete será devuelto al remitente, a la dirección que cargaste en MiCorreo (Fiscal o alternativa, según corresponda)</p-->
							<strong>Entregas a domicilio</strong>: se realiza a cualquier persona mayor de 16 años, que se encuentre en el domicilio del destinatario. La entrega es bajo firma del receptor o persona autorizada consignando fecha y hora.
							<br />
							<br />
							<strong>Para entregas en sucursales o Puntos PAQ.AR.</strong>
							<br />
							<br />
							Deberá presentar la autorización completa y junto con la siguiente documentación:
							<br />
							<ol type="a">
								<li><strong>Al destinatario</strong>: con su documento de identidad</li>
								<li><strong>A representantes legales</strong>: con documento de identidad, o Acta de escribano público.</li>
								<li><strong>Personal autorizado por el destinatario</strong>: documento propio y una copia del documento del destinatario.</li>
								<li><strong>A persona autorizada para retirar envíos consignados a empresa</strong>: con autorización para retirar correspondencia de la empresa y documento de identidad propio, o registro de firma. </li>
							</ol>
							Con esta modalidad de entrega, el cliente tendrá 5 días hábiles para retirar su envío. Caso contrario, será devuelto al remitente.
							<br />
							<br />
							<strong>Para entrega en Lockers</strong>:
							<br />
							<br />
							El cliente que elija recibir su compra por este medio, recibirá por mail un código QR o alfanumérico que usara para poder obtener su paquete. Este código deberá colocarlo en la pantalla del locker, y automáticamente se abrirá la puerta del box que contiene su producto.
							<br />
							<br />
							Con esta modalidad de entrega, el cliente tendrá los siguientes plazos para retirar su envío (según producto):
							<br />
							<br />
							Paq.ar Clásico: 48hs.
							<br />
							Paq.ar Expreso: 96hs.
							<br />
							<br />
							En caso de no retirarlo, el paquete volverá al remitente
							<br />
							<br />
							<strong>Para entregas a domicilio</strong>:
							<br />
							<br />
							Podrá recibir el envío cualquier persona mayor de 16 años con documento de identidad.
							<br />
							<br />
							Paq.ar Clásico: realizaremos una visita. De no concretarse la entrega, el envío aguardará en sucursal 5 días hábiles (ver condiciones de entrega para Sucursal)
							<br />
							<br />
							Paq.ar Expreso: realizaremos dos visitas. De no concretarse la entrega, el envío aguardará en sucursal 5 días hábiles (ver condiciones de entrega para Sucursal)
							<br />
							<br />
							Paq.ar Hoy: realizaremos una visita el mismo día de la imposición del envío. De no concretarse la entrega, realizaremos otro intento de entrega al día siguiente, y de no ser efectiva esta última, el envío aguardará en sucursal 5 días hábiles (ver condiciones de entrega para sucursal).
							<br />
							<br />
							<strong>Para facilitarle la información al destinatario, incorporamos una Guía para retirar los envíos.</strong>
							<br />
							<br />
							<center>
								<a {{--href="guia-para-retiro-de-envios"--}} href="{{ url('files/guia-para-retiro-de-envios.pdf') }}?<?php echo $f; ?>" target="_blank"><img style="width:50px;height:50px;margin-bottom:4px;" src="data:image/png;base64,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" /><br />Descargar Guia</a>
							</center>
							<br />
							Para conocer las condiciones de embalaje haga click <a href="https://www.correoargentino.com.ar/servicios/paqueteria/condiciones-de-embalaje"><u>AQU&Iacute;</u></a>
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo38" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" id="linkc38" data-toggle="collapse" data-parent="#accordion" href="#c38">
								Peso Volumétrico
							</a>
						</h4>
					</div>
					<div id="c38" class="panel-collapse collapse" style="display: none;">
						<div class="panel-body">
							Se define como peso volumétrico a la referencia que se utiliza para calcular el rango de peso de los envíos cuando el mismo es voluminoso, a pesar de ser liviano.
							<br>
							Para establecer el rango de peso de los envíos se debe comparar el peso volumétrico y el peso real, tomando el mayor de los dos para determinar el rango tarifario al que pertenece el envío.
							<br>
							El peso volumétrico se calcula multiplicando las dimensiones del paquete y dividiéndolas por el coeficiente de aforo.
							<br>
							En el caso de cajas o paquetes con bordes irregulares, se considerarán a los mismos como si estuvieran dentro de una caja o paquete con forma de prisma y se aforará con dichas medidas, ya que son cálculos automáticos en los que no intervienen personas para definir la tarifa.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo39" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c39">
								Contacto o sugerencias
							</a>
						</h4>
					</div>
					<div id="c39" class="panel-collapse collapse" style="display: none;">
						<div class="panel-body">
							Tu opinión es muy valiosa para nosotros. Comunicate ingresando <a href="{{ url('contacto') }}"><u>aquí</u></a>.<br />
							Te responderemos a la mayor brevedad posible.<br />
							No dudes en comunicarte también por nuestra vía telefónica desde Capital y GBA al (011) 4891-9191 o desde el interior del país al 0810 – 777 – 7787 de lunes a viernes de 9 a 18 hs.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo40" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c40">
								Reclamos
							</a>
						</h4>
					</div>
					<div id="c40" class="panel-collapse collapse" style="display: none;">
						<div class="panel-body">
							En caso de tener algún problema con nuestro servicio ingresá <a href="{{ url('reclamosform') }}"><u>aquí</u></a> para reclamar presuntas faltas de entrega al destinatario y/o recepción por parte del remitente de envíos, problemas administrativos, con la cuenta o con tu saldo.<br />
							Por favor, antes de hacernos tu consulta, verificá que haya transcurrido el tiempo correspondiente al plazo de entrega según el servicio que hayas elegido para el envío.
						</div>
					</div>
				</div>

				<div class="panel panel-default grupo41" style="display: none;"> <!-- kb-185 - add div -->
					<div class="panel-heading">
						<h4 class="panel-title">

							Este servicio está disponible para imposici&oacute;n de envios, para conocer los pasos a seguir haga click&nbsp;&nbsp;<a href="#c31b" onclick="clickFaq31b();" style="color:#184ec9;">​<u>aquí</u></a>.
						</h4>
					</div>

				</div>



				<!--// kb-191 - change-->
				<div class="panel panel-default grupo42" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c42">
								Oficios judiciales
							</a>
						</h4>
					</div>
					<div id="c42" class="panel-collapse collapse" style="display: none;">
						<div class="panel-body">
							Es el servicio de Correo Argentino que permite el <b>pago online</b> de Oficios Judiciales. Finalizado el pago, los mismos se tramitan en el Sistema DEOX.
						</div>
					</div>
				</div>
				<div class="panel panel-default grupo42" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c43">
								¿Cómo ingresar un Oficio judicial?
							</a>
						</h4>
					</div>
					<div id="c43" class="panel-collapse collapse" style="display: none;">
						<div class="panel-body">
							Si no cuenta con usuario de MiCorreo, deber&aacute; generar uno por &uacute;nica vez. Para mayor información, haga click &nbsp;&nbsp;<a href="#c2" onclick="clickFaq2b();" style="color:#184ec9;">​<u>aqu&iacute;</u></a>.</br>
							Una vez generado el usuario, o de ya encontrarse registrado, podr&aacute; comenzar el pago desde el men&uacute; “Servicios +”, solapa “Oficios Judiciales”. Deberá seleccionar la C&aacute;mara, e ingresar n&uacute;mero de expediente y a&ntilde;o del mismo. S&oacute;lo se podr&aacute; abonar un Oficio Judicial por tr&aacute;mite.</br>
							Record&aacute; ingresar a la secci&oacute;n “mis comprobantes” para descargar el comprobante de pago en formato PDF.
						</div>
					</div>
				</div>
				<div class="panel panel-default grupo44" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c44">
								¿Cómo puedo pagar un Oficio judicial?
							</a>
						</h4>
					</div>
					<div id="c44" class="panel-collapse collapse" style="display: none;">
						<div class="panel-body">
							Existe la posibilidad de realizar el pago de los oficios judiciales de diferentes maneras, ya sea realizando una carga de saldo con tarjeta de cr&eacute;dito o a través de Mercado pago en tu cuenta e ir consumiendo el mismo con cada pago, o bien, realizar el pago, tambi&eacute;n mediante tarjeta de cr&eacute;dito o Mercado Pago, ante cada oficio cargado. Si cargas saldo en tu cuenta, este podr&aacute; ser utilizado por aquellos usuarios adicionales con perfil con pago.
						</div>
					</div>
				</div>
				<div class="panel panel-default grupo45" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c45">
								¿Como cargo saldo?
							</a>
						</h4>
					</div>
					<div id="c45" class="panel-collapse collapse" style="display: none;">
						<div class="panel-body">
							Para recargar tu saldo ten&eacute;s que seleccionar la opci&oacute;n “Saldo”>”Recarg&aacute; tu saldo” y seguir el proceso.</br>
							Pod&eacute;s usar las tarjetas de cr&eacute;dito Visa o MasterCard de cualquier entidad bancaria o a través de Mercado Pago.

						</div>
					</div>
				</div>
				<div class="panel panel-default grupo46" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c46">
								Precio
							</a>
						</h4>
					</div>
					<div id="c46" class="panel-collapse collapse" style="display: none;">
						<div class="panel-body">
							El precio unitario es de ${{ $valorOficio }} IVA Incluido.</br>
							El monto puede variar seg&uacute;n condici&oacute;n fiscal.
						</div>
					</div>
				</div>
				<div class="panel panel-default grupo46 " style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c47">
								Consultas o reclamos
							</a>
						</h4>
					</div>
					<div id="c47" class="panel-collapse collapse" style="display: none;">
						<div class="panel-body">
							En caso de encontrar alguna discrepancia en los datos por favor contactarnos por medio de Atención al Cliente en la secci&oacute;n "Ingresar Reclamos", dentro del perfil de usuario.<br>
							<b>Los reclamos referidos al expediente, deber&aacute;n ser canalizado a trav&eacute;s de la plataforma DEOX.</b>

						</div>
					</div>
				</div>



				<!--// kb-191 - change-->
				<div class="panel panel-default grupo48" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c48">
								¿Qu&eacute; es un Punto PAQ.AR?
							</a>
						</h4>
					</div>
					<div id="c48" class="panel-collapse collapse" style="display: none;">
						<div class="panel-body">
							Con ayuda de nuestra plataforma podrás entregar y admitir paquetes. <br />
							Te asignaremos un transporte diario.
						</div>
					</div>
				</div>
				<div class="panel panel-default grupo48" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c49">
								Peso Máximo De Los Env&iacute;os
							</a>
						</h4>
					</div>
					<div id="c49" class="panel-collapse collapse" style="display: none;">
						<div class="panel-body">
							El peso m&aacute;ximo de los env&iacute;os es de 50 Kg.
						</div>
					</div>
				</div>
				<div class="panel panel-default grupo49" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c50">
								Requisitos Para Ser Un Paq.ar
							</a>
						</h4>
					</div>
					<div id="c50" class="panel-collapse collapse" style="display: none;">
						<div class="panel-body">
							Necesit&aacute;s una computadora o tablet con acceso a internet, balanza de 30 KG, espacio <br />
							de guarda de 2 m 2, estar abierto de lunes a viernes (8 hs diarias) y seguro de responsabilidad <br />
							civil.
						</div>
					</div>
				</div>
				<div class="panel panel-default grupo51" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c51">
								¿Si el cliente no busca los pedidos que debo hacer?
							</a>
						</h4>
					</div>
					<div id="c51" class="panel-collapse collapse" style="display: none;">
						<div class="panel-body">
							Los paquetes tienen un tiempo de entrega de 5 días, una vez vencidos los mismos serán <br />
							devueltos por medio del transportista.

						</div>
					</div>
				</div>





				<div class="panel panel-default grupo52" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c52">
								¿Qu&eacute; es Generador de R&oacute;tulos?
							</a>
						</h4>
					</div>
					<div id="c52" class="panel-collapse collapse" style="display: none;">
						<div class="panel-body">
							Es nuestro servicio que te permite crear de manera r&aacute;pida, simple y prolija, el
							r&oacute;tulo con los datos b&aacute;sicos que necesitamos para llevar tu env&iacute;o nacional a
							donde necesites.<br>
							Ahora podes generar los r&oacute;tulos de tus env&iacute;os de una manera r&aacute;pida,
							sencilla y prolija.<br>
							Para completar el env&iacute;o podes, adherir una etiqueta PREPAQ o
							abonarlo desde una sucursal.
						</div>
					</div>
				</div>
				<div class="panel panel-default grupo53" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c53">
								¿Como genero mi r&oacute;tulo?
							</a>
						</h4>
					</div>
					<div id="c53" class="panel-collapse collapse" style="display: none;">
						<div class="panel-body">
							Es muy simple, solo necesitas 3 pasos: <br> <br>
							1. Carg&aacute; los datos del remitente. <br> <br>
							2. Carg&aacute; los datos del destinatario. <br> <br>
							3. Indic&aacute; el peso estimado. <br> <br>
							Record&aacute; que ten&eacute;s que abonar los env&iacute;os en la sucursal o adhiriendo una etiqueta PREPAQ.
						</div>
					</div>
				</div>
				<div class="panel panel-default grupo54" style="display: none;">
					<div class="panel-heading">
						<h4 class="panel-title">
							<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#c54">
								¿C&oacute;mo preparo el paquete para llevarlo a la sucursal o entreg&aacute;rselo al transportista?
							</a>
						</h4>
					</div>
					<div id="c54" class="panel-collapse collapse" style="display: none;">
						<div class="panel-body">
							Una vez generado el r&oacute;tulo, imprimilo y pegalo en el paquete de forma prolija. <br> <br>
							Para conocer las condiciones y recomendaciones de embalaje, pod&eacute;s acceder <a href="http://www.correoargentino.com.ar/servicios/paqueteria/condiciones-de-embalaje" target="_blank" style="color:#184ec9;">​<u>aquí</u></a>
						</div>
					</div>
				</div>

				<!--// kb-191 - change-->
			</div>
		</div>
	</div>
	<!-- </div>		 -->
</div>@if (Auth::check())

@include('mcr.footer2')

@else

@include('mcr.footer')

@endif
</div>
@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])

@endsection