//Diferencia en el armado del envío
let idAsunto2 = $("#id_asunto").val();
const TH_LEVE = 4;
				const TH_MOD = 12; 
				const TH_ALERTA = 24;
if(idAsunto2 == "DIFFARMENVI"){
		$("#adjuntos").on("change", function() {
    let archivos = this.files;
    const tiposPermitidos = [
        "application/pdf", 
        "image/jpeg", 
        "image/png",
        "application/vnd.ms-excel",
        "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
		"text/csv",
        "application/csv"
    ];

	$("#small-oficio-errors").html('');
    $('#div-oficio-errors').addClass('d-none');

    for(let i = 0; i < archivos.length; i++){
        if(archivos[i].size > 5 * 1024 * 1024){
            $("#small-oficio-errors").append("*El archivo " + archivos[i].name + " supera los 5MB.<br/>");
            $('#div-oficio-errors').removeClass('d-none');
            this.value = ""; 
            return;
        }

        if(!tiposPermitidos.includes(archivos[i].type)){
            $("#small-oficio-errors").append("*El archivo " + archivos[i].name + " no es un formato permitido.<br/>");
            $('#div-oficio-errors').removeClass('d-none');
            this.value = "";
            return;
        }
    }
});
}


$("#msgerror").on('input', function () {
    if (this.value.length > 500) {
        this.value = this.value.slice(0, 500);
    }
});
$("#cantidad_sistema").on("input", function() {
  this.value = this.value.replace(/[^0-9]/g, '');
  if (this.value.length > 5) {
    this.value = this.value.slice(0, 5);
  }
});
$("#cantidad_declarada").on("input", function() {
  this.value = this.value.replace(/[^0-9]/g, '');
  if (this.value.length > 5) {
    this.value = this.value.slice(0, 5);
  }
});
let idAsunto = $("#id_asunto").val();
if(idAsunto == "DIFFSTOCK"){
	$("#adjuntos").on("change", function() {
    let archivos = this.files;
    const tiposPermitidos = [
        "application/pdf", 
        "image/jpeg", 
        "image/png",
        "application/vnd.ms-excel",
        "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
		"text/csv",
        "application/csv"
    ];

	$("#small-oficio-errors").html('');
    $('#div-oficio-errors').addClass('d-none');

    for(let i = 0; i < archivos.length; i++){
        if(archivos[i].size > 5 * 1024 * 1024){
            $("#small-oficio-errors").append("*El archivo " + archivos[i].name + " supera los 5MB.<br/>");
            $('#div-oficio-errors').removeClass('d-none');
            this.value = ""; 
            return;
        }

        if(!tiposPermitidos.includes(archivos[i].type)){
            $("#small-oficio-errors").append("*El archivo " + archivos[i].name + " no es un formato permitido.<br/>");
            $('#div-oficio-errors').removeClass('d-none');
            this.value = "";
            return;
        }
    }
});

	$("#sku").on("blur", function () {
		let sku = $(this).val().trim();

		if (sku === "") {
			$("#cantidad_sistema").val("");
			return;
		}
		$("#small-oficio-errors").html('');
		$('#div-oficio-errors').addClass('d-none');

		$.ajax({
			url: "/buscar-stock-sku",
			type: "GET",
			data: { sku: sku
			},
			beforeSend: function () {
				$("#cantidad_sistema").val("...");
				$("#cantidad_sistema_hidden").val("");
			},
			success: function (response) {
				let stock = (response && response.total != null) ? response.total : '0';
				if (stock < 0) stock = 0;
				$("#cantidad_sistema").val(stock);
				$("#cantidad_sistema_hidden").val(stock);
			},
			error: function () {
				$("#cantidad_sistema").val("");
				$("#cantidad_sistema_hidden").val("");
				$("#small-oficio-errors").append("*Error al obtener el stock para el SKU ingresado.<br/>");
				$('#div-oficio-errors').removeClass('d-none');
			}
		});
	});
}

function enviar(emarsys_info){
	let idAsunto = $("#id_asunto").val();
    var	mensaje = "";
	$("#btn-save-oficio").prop('disabled', true);
	$("#small-oficio-errors").html(' ');
	var error = false;

    if ($("#nombre").val() == ""){
	mensaje = "*Nombre completo<br/>";
	//
	agregaBorde($("#fgnombre"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	} else {
		quitaBorde($("#fgnombre"))
	}

	if (validateMail($("#fgemail input")) == false){
	mensaje = "*Correo electr&oacute;nico (Debe ingresar un Correo electr&oacute;nico v&aacute;lido)<br/>";
	agregaBorde($("#fgemail"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	} else {
		quitaBorde($("#fgemail"))
	}
	
	if ((!islogin) && ($("#codigo_area").val() == "")){
	mensaje = "*C&oacute;digo de area<br/>";
	agregaBorde($("#fgcodigo_area"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	} else {
		quitaBorde($("#fgcodigo_area"))
	}
	
	if ((islogin) && ($("#telefono").val() == "")){
	mensaje = "*Tel&eacute;fono<br/>";
	agregaBorde($("#fgtelefono"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	}else {
		quitaBorde($("#fgtelefono"))
	}
	
	if ((islogin) && ($("#calle").val() == "")){
	mensaje = "*Direcci&oacute;n<br/>";
	agregaBorde($("#fgcalle"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	}else {
		quitaBorde($("#fgcalle"))
	}
	
	if ((islogin) && ($("#fglocalidad localidad").val() == "") && ($("#asuntoreadonly").val() != "S")){
	mensaje = "*Localidad<br/>";
	agregaBorde($("#fglocalidad"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	}else {
		quitaBorde($("#fglocalidad"))
	}
	
	if ((islogin) && ($("#fgcp input").val() == "")){
	mensaje = "*C&oacute;digo postal<br/>";
	agregaBorde($("#fgcp"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	}else {
		quitaBorde($("#fgcp"))
	}
	
	if ((islogin) && ($("#fgprovincia input").val() == "")){
	mensaje = "*Provincia<br/>";
	agregaBorde($("#fgprovincia"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	}else {
		quitaBorde($("#fgprovincia"))
	}
	
	if ((islogin) && ($("#tipo_documento").val() == "")){
	mensaje = "*Tipo de documento<br/>";
	agregaBorde($("#fgtipo_documento"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	}else {
		quitaBorde($("#fgtipo_documento"))
	}

    if (islogin){
		if ($("#documento").val() == ""){
		mensaje = "*Nro de documento<br/>";
		error = true;
		agregaBorde($("#fgdocumento"))
		$('#div-oficio-errors').removeClass('d-none');
		$("#small-oficio-errors").append(mensaje);
		} else 	{
			
				quitaBorde($("#fgdocumento"))
			
					if (esreadonly == ""){
						var ptipo_documento = $("#tipo_documento").val();
						if (ptipo_documento == "DNI"){
							
							if ( ($("#documento").cleanVal().length > 8) || ($("#documento").cleanVal().length < 7) || (validar_numero2($("#documento").cleanVal()) == false) )
								mensaje = "*Debés ingresar un DNI valido<br/>";
								error = true;
								$('#div-oficio-errors').removeClass('d-none');
								$("#small-oficio-errors").append(mensaje);
						} else 	{

									$("#cuilok").val("");
									$('#documentohidden').val($('#documento').cleanVal());
									fnValidaCuil("documentohidden");
									if ($("#cuilok").val().toUpperCase() != "SI"){
										mensaje = "*Deb&eacute;s ingresar un " + ptipo_documento + " v&aacute;lido<br/>";
										error = true;
										$('#div-oficio-errors').removeClass('d-none');
										$("#small-oficio-errors").append(mensaje);
									} else 	{
												if (ptipo_documento == "CUIL"){
													fnValidaSoloCuil("documentohidden");
													if ($("#cuilok").val().toUpperCase() != "SI"){
														mensaje = "*Deb&eacute;s ingresar un CUIL v&aacute;lido<br/>";
														error = true;
														$('#div-oficio-errors').removeClass('d-none');
														$("#small-oficio-errors").append(mensaje);
													}
												}
											}
						
								}					
					}
				}
	}

	if ($("#asunto").val() == ""){
	mensaje = "*Asunto<br/>";
	agregaBorde($("#fgasunto"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	}else {
		quitaBorde($("#fgasunto"))
	}

    if ($("#txtcaptcha").val() == ""){
	mensaje = "*C&oacute;digo de seguridad<br/>";
	agregaBorde($("#fgcaptcha"))
	error = true;
	$('#div-oficio-errors').removeClass('d-none');
	$("#small-oficio-errors").append(mensaje);
	}else {
		quitaBorde($("#fgcaptcha"))
	}

	console.log("idAsunto: " + idAsunto);
	if(idAsunto == "NOVSTOCK"){
		if ($("#sku").val() == ""){
			mensaje = "*N° SKU es obligatorio<br/>";
			//
			agregaBorde($("#fgsku"))
			error = true;
			$('#div-oficio-errors').removeClass('d-none');
			$("#small-oficio-errors").append(mensaje);
			} else {
				quitaBorde($("#fgsku"))
			}

			if ($("#nrocliente").val() == ""){
			mensaje = "*N° cliente es obligatorio<br/>";
			//
			agregaBorde($("#fgcliente"))
			error = true;
			$('#div-oficio-errors').removeClass('d-none');
			$("#small-oficio-errors").append(mensaje);
			} else {
				quitaBorde($("#fgcliente"))
			}

			if ($("#fecha_hora_consulta").val() == ""){
			mensaje = "*Fecha y hora es obligatorio<br/>";
			//
			agregaBorde($("#fgfechayhora"))
			error = true;
			$('#div-oficio-errors').removeClass('d-none');
			$("#small-oficio-errors").append(mensaje);
			} else {
				quitaBorde($("#fgfechayhora"))
			}

			const fechaConsulta = new Date($("#fecha_hora_consulta").val());
			const fechaActual = new Date();

			if(fechaConsulta > fechaActual){
					mensaje = "*La fecha y hora no pueden ser futuras<br/>";
					agregaBorde($("#fgfechayhora"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				} else {
					quitaBorde($("#fgfechayhora"));
			}

			if (isNaN(fechaConsulta.getTime())) {
					mensaje = "*Formato de fecha y hora inválido<br/>";
					agregaBorde($("#fgfechayhora"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				}else {
					quitaBorde($("#fgfechayhora"));
			}

			const canalVal = $("#canal_modulo").val();
			const opcionesValidas = ["WEB", "APP"];

			if (canalVal !== "" && !opcionesValidas.includes(canalVal)) {
				mensaje = "*La opción seleccionada en Canal/Módulo no es válida<br/>";
				agregaBorde($("#fgcanal"));
				error = true;
				$('#div-oficio-errors').removeClass('d-none');
				$("#small-oficio-errors").append(mensaje);
			} else {
				quitaBorde($("#fgcanal"));
			}

			const msgerror = $("#msgerror").val().trim();

			if (msgerror !== "" && msgerror.length >= 500) {
				let mensaje = "*El mensaje de error no puede superar los 500 caracteres<br/>";
				agregaBorde($("#fgerrormensaje"));
				$('#div-oficio-errors').removeClass('d-none');
				$("#small-oficio-errors").append(mensaje);
				error = true;
			} else {
				quitaBorde($("#fgerrormensaje"));
			}
	}else if(idAsunto == "DIFFSTOCK"){
		if ($("#sku").val() == ""){
			mensaje = "*N° SKU es obligatorio<br/>";
			//
			agregaBorde($("#fgsku"))
			error = true;
			$('#div-oficio-errors').removeClass('d-none');
			$("#small-oficio-errors").append(mensaje);
			} else {
				quitaBorde($("#fgsku"))
			}

			 // --- CANTIDAD SISTEMA ---
				let cantSistema = $("#cantidad_sistema").val();
				if (cantSistema == ""){
					mensaje = "*Cantidad en sistema es obligatoria<br/>";
					agregaBorde($("#fgcantidadsistema"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				} else if (isNaN(cantSistema)){
					mensaje = "*Cantidad en sistema debe ser un número válido<br/>";
					agregaBorde($("#fgcantidadsistema"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				} else if (parseInt(cantSistema) < 0){
					mensaje = "*Cantidad en sistema no puede ser negativa<br/>";
					agregaBorde($("#fgcantidadsistema"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				} else {
					quitaBorde($("#fgcantidadsistema"));
				}

				// --- CANTIDAD DECLARADA ---
				let cantDeclarada = $("#cantidad_declarada").val();
				if (cantDeclarada == ""){
					mensaje = "*Cantidad declarada por el seller es obligatoria<br/>";
					agregaBorde($("#fgcantidaddeclarada"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				} else if (isNaN(cantDeclarada)){
					mensaje = "*Cantidad declarada por el seller debe ser un número válido<br/>";
					agregaBorde($("#fgcantidaddeclarada"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				} else if (parseInt(cantDeclarada) < 0){
					mensaje = "*Cantidad declarada por el seller no puede ser negativa<br/>";
					agregaBorde($("#fgcantidaddeclarada"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				} else {
					quitaBorde($("#fgcantidaddeclarada"));
				}

				// --- DESCRIPCION ADICIONAL ---
				let descripcionAdicional = $("#descripcion_adicional").val().trim();
				if (descripcionAdicional.length > 500){
					mensaje = "*La descripci&oacute;n adicional no puede superar los 500 caracteres<br/>";
					agregaBorde($("#fgdescripcionadicional"));
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
					error = true;
				} else {

					quitaBorde($("#fgdescripcionadicional"));
				}

				// --- FECHA DE LA COMPARACIÓN ---
				let fechaComparacion = $("#fecha_comparacion").val();
				if (fechaComparacion == ""){
					mensaje = "*La fecha de la comparaci&oacute;n es obligatoria<br/>";
					agregaBorde($("#fgfechacomparacion"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				} else {
					quitaBorde($("#fgfechacomparacion"));
				}

				if(fechaComparacion != ""){
					const fechaComp = new Date(fechaComparacion);
					const fechaAct = new Date();
					if(fechaComp > fechaAct){
						mensaje = "*La fecha de la comparaci&oacute;n no puede ser futura<br/>";
						agregaBorde($("#fgfechacomparacion"));
						error = true;
						$('#div-oficio-errors').removeClass('d-none');
						$("#small-oficio-errors").append(mensaje);
					} else {
						quitaBorde($("#fgfechacomparacion"));
					}
				}

				if(isNaN(new Date(fechaComparacion).getTime()) && fechaComparacion != ""){
					mensaje = "*Formato de fecha de la comparaci&oacute;n inv&aacute;lido<br/>";
					agregaBorde($("#fgfechacomparacion"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				} else {
					quitaBorde($("#fgfechacomparacion"));
				}

				// --- NÚMERO DE CLIENTE ---
				if ($("#nrocliente").val() == ""){
				mensaje = "*N° cliente es obligatorio<br/>";
				//
				agregaBorde($("#fgcliente"))
				error = true;
				$('#div-oficio-errors').removeClass('d-none');
				$("#small-oficio-errors").append(mensaje);
				} else {
					quitaBorde($("#fgcliente"))
				}
		}else if(idAsunto == "DEMARMENV"){
				
			if ($("#nrocliente").val() == ""){
			mensaje = "*N° cliente es obligatorio<br/>";
			//
			agregaBorde($("#fgcliente"))
			error = true;
			$('#div-oficio-errors').removeClass('d-none');
			$("#small-oficio-errors").append(mensaje);
			} else {
				quitaBorde($("#fgcliente"))
			}
			let fecha_pedido= $("#fecha_pedido").val();
			let fecha_armado_real= $("#fecha_despacho").val();
			let fecha_despacho= $("#fecha_armado_real").val();
			if (fecha_pedido == ""){
			mensaje = "*Fecha y hora es obligatorio<br/>";
			//
			agregaBorde($("#fg_fecha_pedido"))
			error = true;
			$('#div-oficio-errors').removeClass('d-none');
			$("#small-oficio-errors").append(mensaje);
			} else {
				quitaBorde($("#fg_fecha_pedido"))
			}

			if(!validarFechaFutura("#fecha_pedido")){
				mensaje = "*La fecha y hora no pueden ser futuras<br/>";
					agregaBorde($("#fecha_armado_real"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
			}else{
					quitaBorde($("#fecha_armado_real"));
					
			}
			if(!validarFechaFutura("#fecha_armado_real")){
				mensaje = "*La fecha y hora no pueden ser futuras<br/>";
					agregaBorde($("#fg_fecha_armado_real"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
			}else{
					quitaBorde($("#fg_fecha_armado_real"));
					
			}
			if(!validarFechaFutura("#fecha_despacho")){
				mensaje = "*La fecha y hora no pueden ser futuras<br/>";
					agregaBorde($("#fg_fecha_despacho"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
			}else{
					quitaBorde($("#fg_fecha_despacho"));
					
			}
			calcularDemora();
			// const fechaConsulta = new Date($("#fecha_hora_consulta").val());
			// const fechaActual = new Date();

			// if(fechaConsulta > fechaActual){
			// 		mensaje = "*La fecha y hora no pueden ser futuras<br/>";
			// 		agregaBorde($("#fgfechayhora"));
			// 		error = true;
			// 		$('#div-oficio-errors').removeClass('d-none');
			// 		$("#small-oficio-errors").append(mensaje);
			// 	} else {
			// 		quitaBorde($("#fgfechayhora"));
			// }

			// if (isNaN(fechaConsulta.getTime())) {
			// 		mensaje = "*Formato de fecha y hora inválido<br/>";
			// 		agregaBorde($("#fgfechayhora"));
			// 		error = true;
			// 		$('#div-oficio-errors').removeClass('d-none');
			// 		$("#small-oficio-errors").append(mensaje);
			// 	}else {
			// 		quitaBorde($("#fgfechayhora"));
			// }

	}else if(idAsunto == "INCOCARGPED"){
		

			if ($("#nrocliente").val() == ""){
			mensaje = "*N° cliente es obligatorio<br/>";
			//
			agregaBorde($("#fgcliente"))
			error = true;
			$('#div-oficio-errors').removeClass('d-none');
			$("#small-oficio-errors").append(mensaje);
			} else {
				quitaBorde($("#fgcliente"))
			}

			if ($("#fecha_hora_consulta").val() == ""){
			mensaje = "*Fecha y hora es obligatorio<br/>";
			//
			agregaBorde($("#fgfechayhora"))
			error = true;
			$('#div-oficio-errors').removeClass('d-none');
			$("#small-oficio-errors").append(mensaje);
			} else {
				quitaBorde($("#fgfechayhora"))
			}

			const fechaConsulta = new Date($("#fecha_hora_consulta").val());
			const fechaActual = new Date();

			if(fechaConsulta > fechaActual){
					mensaje = "*La fecha y hora no pueden ser futuras<br/>";
					agregaBorde($("#fgfechayhora"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				} else {
					quitaBorde($("#fgfechayhora"));
			}

			if (isNaN(fechaConsulta.getTime())) {
					mensaje = "*Formato de fecha y hora inválido<br/>";
					agregaBorde($("#fgfechayhora"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				}else {
					quitaBorde($("#fgfechayhora"));
			}

			const canalVal = $("#modulo_canal").val().toUpperCase();;
			const opcionesValidas = ["WEB", "APP","API","CSV / BATCH"];
			console.log(canalVal)
 			if (canalVal === "") {
				mensaje = "*Módulo / Canal de carga es obligatorio<br/>";
				agregaBorde($("#fgmodulocanal"));
				error = true;
 
				$('#div-oficio-errors').removeClass('d-none');
				$("#small-oficio-errors").append(mensaje);
			}
 			else if (!opcionesValidas.includes(canalVal)) {
				mensaje = "*La opción seleccionada en Canal/Módulo no es válida<br/>";
				agregaBorde($("#fgmodulocanal"));
				error = true;
 
				$('#div-oficio-errors').removeClass('d-none');
				$("#small-oficio-errors").append(mensaje);
			}
 			else {
				quitaBorde($("#fgmodulocanal"));
			}

			const msgerror = $("#mensaje_error").val().trim();

			if (msgerror !== "" && msgerror.length >= 500) {
				let mensaje = "*El mensaje de error no puede superar los 500 caracteres<br/>";
				agregaBorde($("#fgerrormensaje"));
				$('#div-oficio-errors').removeClass('d-none');
				$("#small-oficio-errors").append(mensaje);
				error = true;
			} else {
				quitaBorde($("#fgerrormensaje"));
			}
	}else if(idAsunto == "DIFFARMENVI"){
		
			if ($("#nrocliente_tn").val() == ""){
			mensaje = "*N° TN o ID cliente es obligatorio<br/>";
			//
 
			agregaBorde($("#fgcliente_tn"))
			error = true;
			$('#div-oficio-errors').removeClass('d-none');
			$("#small-oficio-errors").append(mensaje);
			} else {
 
				quitaBorde($("#fgcliente_tn"))
			}
// --- CANTIDAD SISTEMA ---
				let cantSistema = $("#cantidad_sistema").val();
				if (cantSistema == ""){
					mensaje = "*Cantidad en sistema es obligatoria<br/>";
					agregaBorde($("#fgcantidadsistema"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				} else if (isNaN(cantSistema)){
					mensaje = "*Cantidad en sistema debe ser un número válido<br/>";
					agregaBorde($("#fgcantidadsistema"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				} else if (parseInt(cantSistema) < 0){
					mensaje = "*Cantidad en sistema no puede ser negativa<br/>";
					agregaBorde($("#fgcantidadsistema"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				} else {
					quitaBorde($("#fgcantidadsistema"));
				}

				// --- CANTIDAD DECLARADA ---
				let cantDeclarada = $("#cantidad_declarada").val();
				if (cantDeclarada == ""){
					mensaje = "*Cantidad declarada por el seller es obligatoria<br/>";
					agregaBorde($("#fgcantidaddeclarada"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				} else if (isNaN(cantDeclarada)){
					mensaje = "*Cantidad declarada por el seller debe ser un número válido<br/>";
					agregaBorde($("#fgcantidaddeclarada"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				} else if (parseInt(cantDeclarada) < 0){
					mensaje = "*Cantidad declarada por el seller no puede ser negativa<br/>";
					agregaBorde($("#fgcantidaddeclarada"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				} else {
					quitaBorde($("#fgcantidaddeclarada"));
				}
			// if ($("#fecha_hora_consulta").val() == ""){
			// mensaje = "*Fecha y hora es obligatorio<br/>";
			// //
			// agregaBorde($("#fgfechayhora"))
			// error = true;
			// $('#div-oficio-errors').removeClass('d-none');
			// $("#small-oficio-errors").append(mensaje);
			// } else {
			// 	quitaBorde($("#fgfechayhora"))
			// }

			const fechaConsulta = new Date($("#fecha_comparacion").val());
			const fechaActual = new Date();

			if(fechaConsulta > fechaActual){
					mensaje = "*La fecha y hora no pueden ser futuras<br/>";
					agregaBorde($("#fgfechayhora"));
					error = true;
					$('#div-oficio-errors').removeClass('d-none');
					$("#small-oficio-errors").append(mensaje);
				} else {
					quitaBorde($("#fgfechayhora"));
			}

			// if (isNaN(fechaConsulta.getTime())) {
			// 		mensaje = "*Formato de fecha y hora inválido<br/>";
			// 		agregaBorde($("#fgfechayhora"));
			// 		error = true;
			// 		$('#div-oficio-errors').removeClass('d-none');
			// 		$("#small-oficio-errors").append(mensaje);
			// 	}else {
			// 		quitaBorde($("#fgfechayhora"));
			// }
 			
	}

    if(error == false){
        $('#div-oficio-errors').addClass('d-none');
		var email = $("#email").val();
		var motivo = $("#asunto").val();
		var motivo_dos = $("#mensaje").find("option:selected").html();

		if (motivo.trim() == "Tipo de problema"){
			motivo = motivo_dos;
		}

		if (emarsys_info && emarsys_info == 'SI'){
			ScarabQueue.push(['setEmail', email]);
			ScarabQueue.push(['tag','Contacto', {
				Motivo: motivo,
			}]);
			ScarabQueue.push(['go']);
		}
        setTimeout(() => {
			if(idAsunto == 'DEMARMENV'){
				$('#demora_calculada').removeAttr('disabled');
			}
			document.getElementById("form_reclamoff").submit();	
			console.log("Formulario enviado");
		}, "1000");
    }else{
        // document.getElementById("sku").focus();
		$("#small-oficio-errors").prepend("Ingrese los siguientes campos<br>")
		if ($("#sku").val() == ""){
			agregaBorde($("#fgsku"))
		} else {
			quitaBorde($("#fgsku"))
		}
        if ($("#nrocliente").val() == ""){
			agregaBorde($("#fgcliente"))
		} else {
			quitaBorde($("#fgcliente"))
		}
         if ($("#fecha_hora_consulta").val() == ""){
			agregaBorde($("#fgfechayhora"))
		} else {
			quitaBorde($("#fgfechayhora"))
		}
        if ($("#nombre").val() == ""){
			agregaBorde($("#fgnombre"))
		} else {
			quitaBorde($("#fgnombre"))
		}
		$("#btn-save-oficio").prop('disabled', false);
    }
	
}

function agregaBorde(elemento) {
	hijo = "input"
	if(elemento.find('select').length>0) {
		hijo = "select"
	}
	if(elemento.find('textarea').length>0) {
		hijo = "textarea"
	}
	elemento.find(hijo).addClass('border border-danger');
}

function quitaBorde(elemento) {
	hijo = "input"
	if(elemento.find('select').length>0) {
		hijo = "select"
	}
	if(elemento.find('textarea').length>0) {
		hijo = "textarea"
	}
	elemento.find(hijo).removeClass('border border-danger');
}

function atrasreclamo(){
	document.location.href = reclamosform;
}

function validateMail(elemento){
	
   var mail = myTrim(elemento.val() );   
   if(mail ==''|| elemento == "undefined" || elemento.length == 0){ 
		return false;  
   }

   var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
   var validacionMail = emailReg.test( mail );	
	if(validacionMail){
		return true;
	}else {
		return false;
	}
}
    function validarFechaFutura(campo, permitirFuturo = false) {
        const valor = $(campo).val();
        // if (!valor) return true;

        const fecha = new Date(valor);
        const ahora = new Date();

        if (!permitirFuturo && fecha > ahora) {
            // $(campo).val('');
			console.log("erro")
            return false;
        }
        return true;
    }

    function calcularDemora() {
        const estVal = $("#fecha_armado_est").val();
        const realVal = $("#fecha_armado_real").val();
        const despVal = $("#fecha_despacho").val();

        if (!estVal || (!realVal && !despVal)) {
            $("#demora_calculada").val("Cálculo pendiente");
            return;
        }

        const est = new Date(estVal);
        const realODesp = new Date(realVal || despVal);

        // Difference in hours
        const diffHours = Math.round((realODesp - est) / (1000 * 60 * 60));
        let texto = "";

        if (diffHours === 0) {
            texto = "Sin demora (0 hs)";
        } else if (diffHours > 0) {
            let severidad = "";
            if (diffHours <= TH_LEVE) severidad = "Leve";
            else if (diffHours <= TH_MOD) severidad = "Moderada";
            else severidad = "Crítica";

            // texto = `Demora de ${diffHours} hs (${severidad})`;
            texto = `Demora de ${diffHours} hs`;
			$('#severidad').val(severidad);
            // if (diffHours > TH_ALERTA) {
            //     texto += " ⚠️ Escalamiento automático (prioridad alta)";
            // }
        } else {
            texto = `Adelanto de ${Math.abs(diffHours)} hs`;
        }

        $("#demora_calculada").val(texto);
    }