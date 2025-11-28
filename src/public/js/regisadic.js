jQuery(document).ready(function () {
	// $("#dni").on("input", function () {
	// 	var tipo = $("#tipo_documento").val();

	// 	if (tipo === "DNI") {
	// 		// Solo números
	// 		this.value = this.value.replace(/[^0-9]/g, '');
	// 	} else {
	// 		// Letras y números (sin caracteres especiales)
	// 		this.value = this.value.replace(/[^a-zA-Z0-9]/g, '');
	// 	}

	// 	// Limitar a 10 caracteres
	// 	if (this.value.length > 15) {
	// 		this.value = this.value.slice(0, 15);
	// 	}
	// });
	$("#dni").on("input", function () {
		this.value = this.value.toUpperCase();
		var tipo = $("#tipo_documento").val();
		var valor = this.value;

		// valores por defecto
		var regex = /./; // todo permitido hasta definir tipo
		var max = 15;    // por seguridad general

		switch (tipo) {
			case "LE":
			case "LC":
				// Solo números, 6-8 dígitos
				regex = /[^0-9]/g;
				max = 8;
				break;

			case "DNI":
				// Solo números, 7-8 dígitos
				regex = /[^0-9]/g;
				max = 9;
				break;
			case "CUIT":
			case "CUIL":
				// Solo números, 11 dígitos
				regex = /[^0-9]/g;
				max = 11;
				break;

			case "CI":
				// Letras + números (no solo letras o solo números)
				regex = /[^a-zA-Z0-9]/g;
				max = 12;
				break;

			case "PAS":
				// Letras + números (no solo letras o solo números)
				regex = /[^a-zA-Z0-9]/g;
				max = 9;
				break;

			default:
				// Si no eligió tipo, no permitas nada
				this.value = "";
				return;
		}

		// Quita caracteres inválidos según el tipo
		valor = valor.replace(regex, "");

		// Limita la longitud máxima
		if (valor.length > max) {
			valor = valor.slice(0, max);
		}

		this.value = valor;
	});
	$("#tipo_documento").on("change", function () {
		$("#dni").trigger("input"); // vuelve a validar el contenido actual
	});
	$("#nombre_origen").on("input", function () {
		if (this.value.length > 35) {
			this.value = this.value.slice(0, 35);
		}
	});
	$("#localidad_origen").on("input", function () {
		if (this.value.length > 40) {
			this.value = this.value.slice(0, 40);
		}
	});
	$("#calle_origen").on("input", function () {
		if (this.value.length > 40) {
			this.value = this.value.slice(0, 40);
		}
	});
	$("#cp_origen").on("input", function () {
		if (this.value.length > 4) {
			this.value = this.value.slice(0, 4);
		}
	});
	$("#razon_social_reembolso").on("input", function () {
		if (this.value.length > 35) {
			this.value = this.value.slice(0, 35);
		}
	});
	$("#email_reembolso").on("input", function () {
		if (this.value.length > 50) {
			this.value = this.value.slice(0, 50);
		}
	});
	//VALIDACIONES PARA DESTINO
	$("#nombre_destino").on("input", function () {
		if (this.value.length > 35) {
			this.value = this.value.slice(0, 35);
		}
	});
	$("#localidad_destino").on("input", function () {
		if (this.value.length > 35) {
			this.value = this.value.slice(0, 35);
		}
	});
	$("#calle_destino").on("input", function () {
		if (this.value.length > 50) {
			this.value = this.value.slice(0, 50);
		}
	});
	$("#cp_destino").on("input", function () {
		if (this.value.length > 4) {
			this.value = this.value.slice(0, 4);
		}
	});
	$("#observaciones_destino").on("input", function () {
		if (this.value.length > 30) {
			this.value = this.value.slice(0, 30);
		}
	});
	//VALIDACIONES PARA PAQUETE
	$("#envio-peso").on("input", function () {
		if (this.value.length > 9) {
			this.value = this.value.slice(0, 9);
		}
	});
	$("#valor_contra_rembolso").on("input", function () {
		if (this.value.length > 100000000) {
			this.value = this.value.slice(0, 100000000);
		}
	});
	$.ajaxSetup({
		//headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
		headers: { 'X-CSRF-TOKEN': eltoken }
	});
	$("#email_reembolso").on("blur", function () {
		let valor = $(this).val().trim();
		let feedback = $("#emailFeedback");

		if (valor !== "") { // solo validar si hay algo escrito
			if (!validarEmail(valor)) {
				$(this).addClass("is-invalid");
				feedback.show(); // mostrar mensaje solo cuando es inválido
			} else {
				$(this).removeClass("is-invalid");
				feedback.hide(); // ocultar mensaje cuando es válido
			}
		} else {
			// si está vacío, quitamos clases y mensaje
			$(this).removeClass("is-invalid");
			feedback.hide();
		}
	});

	$("input[name='reembolso']").on("change", function () {
		if ($("#reembolso_si").is(":checked")) {
			// If "Sí" is selected → show the section
			$(".mostrar_reembolso").removeClass("d-none");

		} else {
			// If "No" is selected → hide the section
			$(".mostrar_reembolso").addClass("d-none");
		}
		updateConditionalRequired();

	});
	$("#btn-nacionales").on("click", function () {
		$("#formularios").addClass("d-none");           // ocultar botones
		$("#formulario_nacional").removeClass("d-none"); // mostrar nacional
		document.getElementById("titulo_rotulador").textContent = "Generador de rótulos y formularios - Envíos Nacionales ";

	});

	$("#btn-internacionales").on("click", function () {
		$("#formularios").addClass("d-none");                // ocultar botones
		$("#formulario_internacional").removeClass("d-none"); // mostrar internacional
	});
	cambioSucursal('origen', '');
	jQuery("#cp_origen").on('input', function (evt) {
		// Allow only numbers.
		jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g, ''));
	});
	jQuery("#cp_destino").on('input', function (evt) {
		// Allow only numbers.
		jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g, ''));
	});
	jQuery("#envio-peso").on('input', function (evt) {
		// Allow only numbers.
		jQuery(this).val(jQuery(this).val().replace(/[^0-9,]/g, ''));
	});
	jQuery("#altura_origen").on('input', function (evt) {
		// Allow only numbers.
		jQuery(this).val(jQuery(this).val().replace(/[^A-z 0-9,]/g, ''));
	});
	jQuery("#altura_destino").on('input', function (evt) {
		// Allow only numbers.
		jQuery(this).val(jQuery(this).val().replace(/[^A-z 0-9,]/g, ''));
	});
	jQuery("#calle_origen").on('input', function (evt) {
		// Allow only numbers.
		jQuery(this).val(jQuery(this).val().replace(/[^A-z 0-9,]/g, ''));
	});
	jQuery("#calle_destino").on('input', function (evt) {
		// Allow only numbers.
		jQuery(this).val(jQuery(this).val().replace(/[^A-z 0-9,]/g, ''));
	});


	$('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
		var target = $(e.target).attr("href") // activated tab
		if (target == '#panel2') {
			$('#destino').removeClass('botontab-estadoinicial');
			// $('#ulenvios').css('background-position-y','-33px');
			cambiarClass('#envio', 'botontab', 'botontabsel');
			cambiarClass('#destino', 'botontab', 'botontabsel');
			cambiarClass('#producto', 'botontabsel', 'botontab');

			$('#panel1, #panel3').removeClass('active show');
			$('#etiqueta-datosdel').html('Destino');
			// document.getElementById("panel2-msg-warnning").classList.remove("d-none");
			$('#envio-destino-nombre').focus();
		} else if (target == '#panel3') {
			updateConditionalRequired()
			$('#producto').removeClass('botontab-estadoinicial');
			// $('#ulenvios').css('background-position-y','-66px');
			cambiarClass('#envio', 'botontab', 'botontabsel');
			cambiarClass('#destino', 'botontab', 'botontabsel');
			cambiarClass('#producto', 'botontab', 'botontabsel');

			$('#panel1, #panel2').removeClass('active show');
			$('#etiqueta-datosdel').html('Paquete');
			$('#tipo_producto').focus();
		} else if (target == '#panel1') {
			// $('#ulenvios').css('background-position-y','0px');
			cambiarClass('#envio', 'botontab', 'botontabsel');
			cambiarClass('#destino', 'botontabsel', 'botontab');
			cambiarClass('#producto', 'botontabsel', 'botontab');

			$('#panel2, #panel3').removeClass('active show');
			$('#etiqueta-datosdel').html('Origen');
			$('#envio-origen-provincia').focus();
		}

		let $curr = $(".tabenvios a[href='" + target + "']").parent();

		$('.tabenvios li').removeClass();

		$curr.addClass("active");
		$curr.prevAll().addClass("visited");
		$('.tabenvios li').addClass("lienvios");

		$('#ulenvios li').each(function () {
			if ($(this).hasClass('visited') || $(this).hasClass('active')) {
				let $i = $(this).find('i');
				$i.removeClass('bi-circle');
				$i.addClass('bi-circle-fill');
			} else {
				let $i = $(this).find('i');
				$i.addClass('bi-circle');
				$i.removeClass('bi-circle-fill');
			}

		})
	});
});
function updateConditionalRequired() {
	$(".validar").each(function () {
		const isVisible = $(this).is(":visible");
		$(this).prop("required", isVisible);
		if (isVisible) {
			$(this).attr("data-checkfield", true);
		} else {
			$(this).removeAttr("data-checkfield");
		}
	});
}
function validateDecimal(valor) {
	var RE = /^\d{1,2}(\.\d{1,3})?$/;
	var mensaje = ''
	if (!RE.test(valor)) {

		mensaje = 'El peso ingresado es invalido. ';
	}
	return mensaje;
}
function cambioSucursal(orig_dest, valor) {
	var localidad = 0;
	var sucursalOrigen = [];
	if (provincia == "") return;
	if (orig_dest == 'origen') {
		var provincia = jQuery('#provincia_' + orig_dest).val();
		jQuery.ajax({
			type: "get",
			url: url + '/sucursales2/' + provincia + '/' + localidad + '/I',
			success: function (msg) {
				var sucus = msg.sucursales;
				if (valor == '') {
					$("#sucursal_" + orig_dest).html('<option value="" id="optionlocdefault" selected="selected">Seleccionar...</option>');
					for (var i = 0; i < msg.sucursales.length; i++) {
						$("#sucursal_" + orig_dest).append("<option value= " + msg.sucursales[i].codPlanta + ">" + msg.sucursales[i].descripcion + "</option>");
					}
				} else {
					sucursalOrigen = busquedaEnDatos(sucus, valor);
					if (typeof sucursalOrigen['nombreProvincia'] !== 'undefined') {
						$('.datosSucursal').html('<br/><p>' + sucursalOrigen['domicilio'] + ' | ' + sucursalOrigen['nombreProvincia'] + '</p><p>' + sucursalOrigen['horario'] + '</p>');
					}
				}
			}
		});
	} else {
		var sucursalDestino = [];
		var provincia = jQuery('#provincia_' + orig_dest).val();
		jQuery.ajax({
			type: "get",
			url: url + '/sucursales2/' + provincia + '/' + localidad + '/E',
			success: function (msg) {
				sucus = msg.sucursales;
				if (valor == '') {
					$("#sucursal_" + orig_dest).html('<option value="" id="optionlocdefault" selected="selected">Seleccionar...</option>');
					for (var i = 0; i < msg.sucursales.length; i++) {
						$("#sucursal_" + orig_dest).append("<option value= " + msg.sucursales[i].codPlanta + ">" + msg.sucursales[i].descripcion + "</option>");
					}
				} else {

					sucursalDestino = busquedaEnDatos(sucus, valor);
					if (typeof sucursalDestino['nombreProvincia'] !== 'undefined') {
						$('#sucursal_destino_direcc').val(sucursalDestino['domicilio']);
						$('#sucursal_destino_nombre').val(sucursalDestino['descripcion']);
						$("#cp_destino").val(sucursalDestino['CP']);

						$('.datosSucursalDestino').html('<br/><p>' + sucursalDestino['domicilio'] + ' | ' + sucursalDestino['nombreProvincia'] + '</p><p>' + sucursalDestino['horario'] + '</p>');

					}

				}
			}
		});
	}

}
function busquedaEnDatos(sucus, valordefault) {
	var sucursal = [];
	for (var i = 0; i < sucus.length; i++) {
		if (sucus[i].codPlanta) {
			if (valordefault == sucus[i].codPlanta) {
				sucursal = sucus[i];
			}
		}
		if (sucus[i].codigo) {
			if (valordefault == sucus[i].codigo) {
				sucursal = sucus[i];
			}
		}
	}
	return sucursal;
}

function cambiarClass(id, clase1, clase2) {
	$(id).removeClass(clase1);
	$(id).addClass(clase2);
}
function validarEmail(email) {
	var regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
	return regex.test(email);
}

function validarDocumento() {
	var tipo = $("#tipo_documento").val();
	var valor = $("#dni").val().trim();
	var error = false;

	if (!tipo || !valor) {
		error = true;
	} else {
		switch (tipo) {
			case "LE":
			case "LC":
				if (!/^\d{6,8}$/.test(valor)) error = true;
				break;

			case "DNI":
				if (!/^\d{7,9}$/.test(valor)) error = true;
				break;

			case "CI":
				if (!/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{5,12}$/.test(valor)) error = true;
				break;

			case "PAS":
				if (!/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{5,9}$/.test(valor)) error = true;
				break;
		}
	}
	if (error) {
		$("#dni").addClass("is-invalid");
		$("#panel1-errors-documento small")
			.text("* Error en el formato del documento.");
		$("#panel1-errors-documento").removeClass("d-none");
		return error;
	} else {
		$("#dni").removeClass("is-invalid");
		$("#panel1-errors-documento").addClass("d-none");
		$("#panel1-errors-documento small").text("");
		return error;

	}
}

function clicksiguiente(id) {
	if (id == "#lidestino") {
		quitarCaracteresEspeciales('origen');
		//var mensaje = checkCampos('origen');
		//if (mensaje != ""){
		//	alert2("Para poder continuar debés ingresar los siguientes campos:<br/>" + mensaje + "<br/><small>NOTA: Tenga en cuenta que si copia y pega texto desde otro lado, verifique que los mismos no dispongan de caracteres ocultos, ejemplo tabulaciones, para evitar estos problemas escribalo manualmente en caso de surgir un error al respecto.</small>");
		//	return;
		//}
		if (checkFieldsComplete('panel1'))
			return;

		let bloque = $('#panel1 .mostrar_reembolso');

		if (bloque.is(':visible') && validarDocumento(bloque)) return;

		let emailInput = $("#email_reembolso");

		// validar SOLO si el input está visible
		if (emailInput.is(":visible")) {
			if (emailInput.hasClass("is-invalid")) {
				return;
			}
		}
		$(id + ' a')[0].click();
		$('html, body').delay(500).animate({
			scrollTop: $(id + ' a').offset().top - 50
		}, 500);

		if ($('#sucursal').prop('checked')) {
			$(".domicilio-destino").fadeOut(800);
			$("#sucursal_destino").show();
			$("#sucursal_destino_label").show();
		} else if ($('#domicilio').prop('checked')) {
			$(".domicilio-destino").fadeIn(800);
			$("#sucursal_destino").hide();
			$("#sucursal_destino_label").hide();
		} else {
			$('#domicilio').prop('checked', true);
			$("#envio-destino-sucursal").hide();
			$("#sucursal_destino_label").hide();
			$("#envio-destino-sucursal-label").hide();
		}

	}
	if (id == "#liproducto") {
		document.getElementById("panel2-msg-warnning").classList.add("d-none");

		quitarCaracteresEspeciales('destino');
		//var mensaje = checkCampos('destino');
		//if (mensaje != ""){
		//	alert2("Para poder continuar debés ingresar los siguientes campos:<br/>" + mensaje + "<br/><small>NOTA: Tenga en cuenta que si copia y pega texto desde otro lado, verifique que los mismos no dispongan de caracteres ocultos, ejemplo tabulaciones, para evitar estos problemas escribalo manualmente en caso de surgir un error al respecto.</small>");
		//	return;
		//}
		if (checkFieldsComplete('panel2'))
			return;

		$(id + ' a')[0].click();
		$('html, body').delay(500).animate({
			scrollTop: $(id + ' a').offset().top - 50
		}, 500);
	}

}
function quitarCaracteresEspeciales(orig_dest) {
	var arrReqEnvioDestino = new Array();
	arrReqEnvioDestino.push("nombre_" + orig_dest);
	arrReqEnvioDestino.push("localidad_" + orig_dest);
	arrReqEnvioDestino.push("calle_" + orig_dest);
	arrReqEnvioDestino.push("altura_" + orig_dest);
	arrReqEnvioDestino.push("piso_" + orig_dest);
	arrReqEnvioDestino.push("departamento_" + orig_dest);
	arrReqEnvioDestino.push("observaciones_" + orig_dest);
	arrReqEnvioDestino.push("cp_" + orig_dest);

	var res = arrReqEnvioDestino.map(function (elementID) {
		if ($("#" + elementID).is(":visible")) {
			var san = $("#" + elementID).val();
			san = san.split("\t").join(" ");
			san = san.split("\n").join(" ");
			$("#" + elementID).val(san);
		}
	});
}
function checkCampos(orig_dest) {
	var mensaje = "";
	if ($.trim($("#nombre_" + orig_dest).val()) == "") {
		mensaje += "Razón Social / Nombre y Apellido<br/>";
	}
	if ($.trim($("#provincia_" + orig_dest).val()) == "" || $.trim($("#provincia_" + orig_dest).val()) == null) {
		mensaje += "Provincia<br/>";
	}
	if (($.trim($("#localidad_" + orig_dest).val()) == "") && ($("#localidad_" + orig_dest).is(":visible"))) {
		mensaje += "Localidad<br/>";
	}
	if ($.trim($("#calle_" + orig_dest).val()) == "" && ($("#calle_" + orig_dest).is(":visible"))) {
		mensaje += "Calle<br/>";
	}
	if ($.trim($("#altura_" + orig_dest).val()) == "" && ($("#altura_" + orig_dest).is(":visible"))) {
		mensaje += "Altura<br/>";
	}
	var combinatoria = $("#provincia_" + orig_dest).val() + "-" + $("#cp_" + orig_dest).val();
	if (($.trim($("#cp_" + orig_dest).val()) == "" && ($("#cp_" + orig_dest).is(":visible"))) || ((hashcps[combinatoria] == "ERROR") && ($("#cp_" + orig_dest).is(":visible")))) {
		mensaje += "Código postal<br/>";
	}
	if ($.trim($("#sucursal_" + orig_dest).val()) == "" && ($("#sucursal_" + orig_dest).is(":visible"))) {
		mensaje += "Sucursal<br/>";
	}
	return mensaje;
}

function ultimoCheck() {
	var peso = $("#envio-peso").val();
	var mensaje = '';
	if (!checkValorContraReembolso()) {
		return;
	}
	peso = peso.replace(/[,.]/g, function (m) {
		return m === ',' ? '.' : '.';
	});
	console.log(peso);
	mensaje += validateDecimal(peso);

	if ((peso > 25) || (peso == 0)) {
		mensaje += 'Por favor ingresar un peso no mayor a 25 kg y distinto a 0 kg.';
	}

	$('#panel3-errors-back').addClass('d-none');
	$('#panel3-errors-back .personalizado').text('');

	if (checkFieldsComplete('panel3'))
		return;

	if (mensaje != '') {
		$('#panel3-errors-back .personalizado').text(mensaje);
		$('#panel3-errors-back').removeClass('d-none');

		//alert2(mensaje);
	} else {
		cargarDatos();
	}
}

function setTipoProductoTipoEntrega(tipoDestino, modoedicion) {
	if (tipoDestino == undefined) tipoDestino = "";
	$(".optTipoProductos").hide();

	if (tipoDestino == "ES") {

		$(".optTipoProducto_Sucursal").show();

	} else {

		$(".optTipoProducto_Domicilio").show();

	}
	if (modoedicion == undefined || modoedicion == false)
		$("#tipo_producto").val("");
}
function destino(obj) {
	let tipoDestino = $(obj).val();
	const localidad_destino = document.getElementById("localidad_destino");
	const calle_destino = document.getElementById("calle_destino");
	const altura_destino = document.getElementById("altura_destino");
	const piso_destino = document.getElementById("piso_destino");
	const departamento_destino = document.getElementById("departamento_destino");
	const cp_destino = document.getElementById("cp_destino");
	const observaciones_destino = document.getElementById("observaciones_destino");
	const sucursal_destino = document.getElementById("sucursal_destino");

	localidad_destino.dataset.checkfield = "false";
	calle_destino.dataset.checkfield = "false";
	// altura_destino.dataset.checkfield = "false";
	// piso_destino.dataset.checkfield = "false";
	// departamento_destino.dataset.checkfield = "false";
	cp_destino.dataset.checkfield = "false";
	observaciones_destino.dataset.checkfield = "false";
	sucursal_destino.dataset.checkfield = "false";

	if (tipoDestino == "ES") {
		document.getElementById("panel2-msg-warnning").classList.remove("d-none");

		sucursal_destino.dataset.checkfield = "true";
		jQuery(".domicilio-destino").fadeOut(800);
		jQuery("#sucursal_destino").show();
		jQuery("#panel2-msg-warnning").show();
		jQuery("#sucursal_destino_label").show();

		$('#nombre_destino').val(null);
		$('#provincia_destino').val(null);
		$('#localidad_destino').val(null);
		$('#calle_destino').val(null);
		$('#altura_destino').val(null);
		$('#piso_destino').val(null);
		$('#departamento_destino').val(null);
		$('#cp_destino').val(null);
		$('#observaciones_destino').val(null);

	} else {

		$('#nombre_destino').val(null);
		$('#provincia_destino').val(null);
		$('#sucursal_destino').val(null);
		$('.datosSucursalDestino').html(null);
		$('#cp_destino').val(null);

		localidad_destino.dataset.checkfield = "true";
		calle_destino.dataset.checkfield = "true";
		//altura_destino.dataset.checkfield = "true";
		//piso_destino.dataset.checkfield = "true";
		//departamento_destino.dataset.checkfield = "true";
		cp_destino.dataset.checkfield = "true";
		//observaciones_destino.dataset.checkfield = "true";
		jQuery(".domicilio-destino").fadeIn(800);
		jQuery("#sucursal_destino").hide();
		jQuery("#panel2-msg-warnning").hide();
		jQuery("#sucursal_destino_label").hide();
	}

	setTipoProductoTipoEntrega(tipoDestino);
}
function clickAtras(id) {
	if (id == 'origen') {
		$("#formularios").removeClass("d-none");           // ocultar botones
		$("#formulario_nacional").addClass("d-none"); // mostrar nacional
		document.getElementById("titulo_rotulador").textContent = "Generador de rótulos y formularios ";

	}
	$(id + ' a')[0].click();
	$('html, body').delay(500).animate({
		scrollTop: $(id + ' a').offset().top - 50
	}, 500);
}
// $("#cp_destino").on("blur", function() {
//     $(this).addClass("is-invalid");
// });
var hashcps = new Object();
function checkcp(orig_dest, input) {
	let _panel = orig_dest == 'origen' ? 'panel1' : 'panel2';
	$('#' + _panel + '-errors-back').addClass('d-none');
	$('#' + _panel + '-errors-back p').text('');
	if (input) {
		$(input).removeClass("border border-danger");
	}

	if (($("#provincia_" + orig_dest).val() == "") || ($("#cp_" + orig_dest).val() == "")) {
		return;
	}
	var combinatoria = $("#provincia_" + orig_dest).val() + "-" + $("#cp_" + orig_dest).val();

	if ((hashcps[combinatoria] != undefined) && (hashcps[combinatoria] == "OK")) {
		return;
	}
	var poststr = '&prov=' + $("#provincia_" + orig_dest).val();
	poststr += '&cp=' + $("#cp_" + orig_dest).val();
	// loading();
	$("#provincia_" + orig_dest).prop("disabled", true);
	$("#cp_" + orig_dest).prop("disabled", true);
	window.jQuery.ajax({
		type: "POST",
		url: url + '/checkcprotulo',
		data: poststr,
		dataType: 'json',
		success: function (result) {
			// unloading();
			$("#provincia_" + orig_dest).prop("disabled", false);
			$("#cp_" + orig_dest).prop("disabled", false);
			var mensaje = "";

			if (result == undefined || result.msg == undefined) {
				//alert2("Hubo un error, intentalo nuevamente.");
				mensaje = "Hubo un error, intentalo nuevamente.";
			}

			if (result.error == 1) {
				//alert2("El c&oacute;digo postal no corresponde con la provincia seleccionada.");
				mensaje = "* El código postal no corresponde con la provincia seleccionada.";
				if (input) {
					$(input).addClass("border border-danger");
				}
			}

			if (mensaje != '') {
				$("#cp_" + orig_dest).val(null);
				$('#' + _panel + '-errors-back p').text(mensaje);
				$('#' + _panel + '-errors-back').removeClass('d-none');

				hashcps[combinatoria] = "ERROR";
			}

			if (result.error == "0") {
				hashcps[combinatoria] = "OK";
			}
		}
	});
}
function cargarDatos() {
	$("#imgcargando").show();
	$("#noap_orig").val($.trim($("#nombre_origen").val()));
	$("#prov_orig").val($('#provincia_origen option:selected').text());
	$("#loc_orig").val($.trim($("#localidad_origen").val()));
	$("#call_orig").val($.trim($("#calle_origen").val()));
	$("#alt_orig").val($.trim($("#altura_origen").val()));
	$("#piso_orig").val($.trim($("#piso_origen").val()));
	$("#depto_orig").val($.trim($("#departamento_origen").val()));
	$("#cp_orig").val($.trim($("#cp_origen").val()));
	$("#suc_orig").val($.trim($("#sucursal_origen").val()));
	$("#destinos").val($("input[name='tipoDestino']:checked").val());
	$("#noap_dest").val($.trim($("#nombre_destino").val()));
	$("#prov_dest").val($('#provincia_destino option:selected').text());
	$("#suc_dest").val($.trim($("#sucursal_destino").val()));
	$("#suc_orig_calle").val($.trim($("#sucursal_destino_direcc").val()));
	$("#suc_orig_nombre").val($.trim($("#sucursal_destino_nombre").val()));
	$("#loc_dest").val($.trim($("#localidad_destino").val()));
	$("#call_dest").val($.trim($("#calle_destino").val()));
	$("#alt_dest").val($.trim($("#altura_destino").val()));
	$("#piso_dest").val($.trim($("#piso_destino").val()));
	$("#dpto_dest").val($.trim($("#departamento_destino").val()));
	$("#cp_dest").val($.trim($("#cp_destino").val()));
	$("#obs_dest").val($.trim($("#observaciones_destino").val()));
	$("#peso_prod").val($.trim($("#envio-peso").val()));
	$("#modalidad_prod").val($.trim($("#modalidad_envio").val()));
	let valorReembolso = $("input[name='reembolso']:checked").val();
	$("#reembols_hidden").val(valorReembolso);
	if (valorReembolso == "1") {
		$("#tipo_dni_orig").val($.trim($("#tipo_documento").val()));
		$("#dni_orig").val($.trim($("#dni").val()));
		$("#iva_orig").val($.trim($("#posicion_iva").val()));
		$("#razon_soc_origen").val($.trim($("#razon_social_reembolso").val()));
		$("#email_origen").val($.trim($("#email_reembolso").val()));
		$("#valor_prod").val($.trim($("#valor_contra_rembolso").val()));
	} else {
	}
	// Swal.fire({
	// 	title: "Estamos generando el rótulo",
	// 	html: "Por favor, no cierres tu navegador",
	// 	customClass: {
	// 		title: 'tituloCarga',  
	// 		htmlContainer: 'textoCarga',
	// 		loader: 'swal2-tpl-loader-red',
	// 		popup: 'modalTamanio'  
	// 	  }
	// })
	Swal.fire({
		title: "Estamos generando el rótulo",
		html: "Por favor, no cierres tu navegador",
		allowOutsideClick: false,
		showConfirmButton: false,
		customClass: {
			title: 'tituloCarga',
			htmlContainer: 'textoCarga',
			popup: 'modalTamanio'
		}
	});
	// Swal.showLoading();
	document.getElementById("formRotulo").submit();
}

function checkValorContraReembolso() {
	if ($('.mostrar_reembolso').hasClass('d-none')) {
		return true;
	}
	let valorStr = $("#valor_contra_rembolso").val();
	let valorMaximo = parseFloat(VALOR_CREM);
	var mensaje = '';
	let valor = parseFloat(valorStr.replace(/[.]/g, '').replace(',', '.'));

	valor = parseFloat(valor);

	$('#panel3-errors-back').addClass('d-none');
	$('#panel3-errors-back .personalizado').text('');
	$("#valor_contra_rembolso").removeClass("border border-danger");

	if (isNaN(valor) || valor <= 0) {
		mensaje += 'Por favor ingresar un valor contra reembolso válido.';
	} else if (valor > valorMaximo) {
		mensaje += `El valor contra reembolso no puede superar ${valorMaximo.toLocaleString('es-AR')} `;
	}

	if (mensaje != '') {
		$('#panel3-errors-back .personalizado').text('* ' + mensaje.trim());
		$('#panel3-errors-back').removeClass('d-none');
		$("#valor_contra_rembolso").addClass("border border-danger");
		return false;
	}

	return true;
}

$(document).ready(function () {
	$('#valor_contra_rembolso').on('input', function () {
		let input = $(this).val();
		let numeros = input.replace(/\D/g, '');

		if (numeros.length === 0) {
			$(this).val('0,00');
			return;
		}

		while (numeros.length < 3) numeros = '0' + numeros;

		let decimales = numeros.slice(-2);
		let enteros = numeros.slice(0, -2);

		enteros = enteros.replace(/^0+/, '');
		if (enteros === '') enteros = '0';

		enteros = enteros.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

		$(this).val(enteros + ',' + decimales);
		checkValorContraReembolso();
	});
});


