const handleModalEnviosMasivos = (action) => {

	// replace
	if(action === 'delete') {
		$('#title-content-delete').removeClass('d-none');
		$('#title-content-replace').addClass('d-none');
		$('#mensaje-content-delete').removeClass('d-none');
		$('#mensaje-content-replace').addClass('d-none');
		$('#envios-masivos-modal-action').val(action);
	} else if(action === 'replace') {
		$('#title-content-delete').addClass('d-none');
		$('#title-content-replace').removeClass('d-none');
		$('#mensaje-content-delete').addClass('d-none');
		$('#mensaje-content-replace').removeClass('d-none');
		$('#envios-masivos-modal-action').val(action);
	} else
		return;

	// open the modal
	$("#envios-masivos-modal").modal('show');
}

function eliminarArchivo() {
	let divMostrarArchivo = document.getElementById('mostraArchivo');
	event.preventDefault();
	$('#fileName').text('');
	$('#btnsubir').val('');
	divMostrarArchivo.style.display = 'none';

	validFile = false;
	$('#cargaError').addClass('d-none');
	$('#cargaCorrecta').addClass('d-none');
	$('#cantL').text('0');
	$('#next').attr("disabled", "disabled").removeClass('btn-ne-s').addClass('btn-desabilitar-d');
}

const initEnvioMasivo = () => {
	dropHandler();
	handleNextBtn();
	handleDirOrigen();
	//handleHavePickUp();
	handleShowHideHelp();
	// getSucursalesOrigen();
	handleCargarDataSuc();
	//handlePickupDropOff();
	setUpPointSucOrigen();
	handlePickupSucursal();
	//handleOrigenSinPickup();
	// handleEditOrigenCarga();
	handleShowHideObj($('#mosOri'));
	handleShowHideObj($('#mosPaq'));
	handleModalEnviosMasivos();
	handleExcelFileBtn();
	handleModalBtn();
}

const handleModalBtn = () => {
	$("#btnModalConfirm").click(function() {
		let action = $('#envios-masivos-modal-action').val();

		if(action === 'delete')
			eliminarArchivo();

		$("#envios-masivos-modal").modal('hide');
	});
}

const handleExcelFileBtn = () => {
	let divMostrarArchivo = document.getElementById('mostraArchivo');

	$('#btnsubir').on('change',function(){
		let seleccion = $(this).val().split('\\').pop();
		$('#fileName').text(seleccion);

		$('#errorCarga').addClass('d-none');
		divMostrarArchivo.style.display = 'flex';

		if($(this).val() != '')
			uploadExcelFile();
	});
}

const handleEditOrigenCarga = () => {
	$('#editOrigen').on('click', function () {
		if (estadoEnvio == 'carga') {
			step = 'origen';
			$('#origen').removeClass('d-none');
			$('#cargaDatos').addClass('d-none');
			$('#cargaCorrecta').addClass('d-none');
			$('#cargaError').addClass('d-none');
			$('#next').text('Siguiente');
			$('#next').removeAttr("disabled").addClass('btn-ne-s').removeClass('btn-desabilitar-d');
		}
	});

	$('#editCarga').on('click', function () {
		if (estadoEnvio == 'carga') {
			step = 'carga';
			$('#cargaDatos').removeClass('d-none');
			$('#origen').addClass('d-none');
			$('#next').text('Guardar');

			if(validFile)
				$('#next').removeAttr("disabled").addClass('btn-ne-s').removeClass('btn-desabilitar-d');
			else
				$('#next').attr("disabled", "disabled").removeClass('btn-ne-s').addClass('btn-desabilitar-d');
		}
	});
}

const handleShowHideObj = (obj) => {
	let c = "#" + $(obj).attr('id') + "2";
	$(obj).on('click', function () {
		if ($(this).hasClass('bi-chevron-down')) {
			$(this).removeClass('bi-chevron-down');
			$(this).addClass('bi-chevron-up');

			if ($(c).hasClass('d-none')) {
				$(c).removeClass('d-none');
			} else {
				$(c).addClass('d-none');
			}

		} else {
			$(this).removeClass('bi-chevron-up');
			$(this).addClass('bi-chevron-down');

			if ($(c).hasClass('d-none')) {
				$(c).removeClass('d-none');
			} else {
				$(c).addClass('d-none');
			}

		}
	});
}

const handleShowHideHelp = () => {
	const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltipCla"]')
	const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
	$('[data-bs-toggle="tooltipCla"]').tooltip('disable');
	$('[id^=help]').css("color", "#b6b4b4");
	$('[id^=help]').on('click', function () {
		if (estadoAyuda == 'off') {
			estadoAyuda = 'on';
			$('[id^=help]').css("color", "#198754");
			$('[data-bs-toggle="tooltipCla"]').tooltip('enable');
		} else {
			estadoAyuda = 'off';
			$('[id^=help]').css("color", "#b6b4b4");
			$('[data-bs-toggle="tooltipCla"]').tooltip('disable');
		}
	});
}

const handleNextBtn = () => {
    $('#next').on('click', function () {
        // Si quisieras habilitar la lógica de "origen", se puede descomentar
        /*
        if (step == 'origen') {
            if (handleValCamposOrigen($('#origen'))) {
                $('#origen').addClass('d-none');
                $('#cargaDatos').removeClass('d-none');
                step = 'carga';
                $('#next').text('Guardar');
                $('#narzL').text($('#inputOrigen').val());

                if ($('#mosOri').hasClass('bi-chevron-up')) {
                    $('#mosOri').removeClass('bi-chevron-up').addClass('bi-chevron-down');
                    $('#mosOri2').removeClass('d-none');
                }

                $('select').removeClass('border border-danger');
                $('#errorOrigen').addClass('d-none');

                $('#next').attr("disabled", "disabled").removeClass('btn-ne-s').addClass('btn-desabilitar-d');
            } else {
                $('#errorOrigen').removeClass('d-none');
            }

            // form hidden fields
            $('#origen_nombre').val($('#inputOrigen').val());
            $('#origen_provincia').val($('#sucursalProvinciaOrigen').val());
            $('#origen_sucu').val($('#sucursalOrigen').val());
        } else {
        */
            if ($('#btnsubir').val() != '') {
                $('#errorCarga').addClass('d-none');
                saveExcelFile();
            } else {
                $('#errorCarga').removeClass('d-none');
            }
        // }
    });
}

const handleValCamposOrigen = (contendor) => {
	let c = 0;
	$(contendor).find('input, select').each(function () {
		if (!$(this).parent().hasClass('d-none') && ($(this).val() == '-1' || $(this).val() == '') && $(this).prop('required')) {
			$(this).addClass('border border-danger');
			console.log($(this).attr('name') + ' - ' + $(this).val());
			c += 1;
		}
	});
	return c === 0;
}

const handleCargarDataSuc = () => {
	$('#sucursalOrigen').on('change', function () {
		let e2 = $('#sucursalProvinciaOrigen option:selected').val();
		$('#input_origen_provincia').val(e2);
		let e1 = $('#sucursalOrigen').val();

		$('#cp_origen').val($('#sucursalOrigen option:selected').attr('class'));
		$('#input_origen_sucursal').val($('#sucursalOrigen option:selected').val());
		if (e1 != '-1' && e2 != '-1') {
			let po = $('#sucursalProvinciaOrigen option:selected').text();
			let soT = $('#sucursalOrigen option:selected').text();
			let n = "SUC: " + soT + ", " + po;
			$('#dire').val(n);
			$('#direL').text(n);
		}

	});
}

const handleDirOrigen = () => {
	$('#dirOrigen').on('change', function () {
		let e1 = $('#dirOrigen').val();
		if (e1 != '-1') {
			$('#dire').val(e1);
			$('#direL').text(e1);
			$('#cp_origen').val($('#dirOrigen option:selected').attr('id'));
		}
	});
}

// const handleHavePickUp = () => {
// 	if (tienePickUp != 1)
// 		$('#checkPickUp').removeAttr('checked').attr('disabled', 'disabled');
// }

// const handleOrigenSinPickup = () => {
// 	if (check_pickup == 'no') {
// 		$('#cargaDatos').addClass('d-none');
// 		$('#origen').removeClass('d-none');
// 		step = 'origen';
// 		$('#next').text('Siguiente');
// 		$('#direccionOrigen').addClass('d-none');
// 		$('#selectSucursalProvOrigen').removeClass('d-none');
// 		$('#selectSucursalOrigen').removeClass('d-none');
// 		$('#columnaMapCorreo').removeClass('d-none');
// 		$('#checkSucursal').attr('checked', 'checked');

// 		// set user field name
// 		if($('#inputOrigen').val() != '')
// 			$('#narzL').text($('#inputOrigen').val());

// 		// check if have sucursal cab
// 		if (userSucursalProv != ''){
// 			$('#sucursalProvinciaOrigen').val(userSucursalProv);
// 			$('#selectSucursalProvOrigen').change();
// 		}

// 		$('#checkSucursal').click();
// 	}else{
// 		//set pickup direction
// 		$('#dirOrigen').prop('selectedIndex', 1);
// 		$('#dirOrigen').change();
// 		$('#next').click();
// 	}
// }

//-- metodo para controlar el tipo de logistica (pickup, dorpoof)
// const handlePickupDropOff = () => {
// 	$("input[name='sucursal-pickup']").on('click', function () {
// 		if ($(this).attr('id') == 'checkSucursal'){
// 			$('#check_pickup').val('no');
// 			check_pickup = 'no';
// 		} else {
// 			check_pickup = 'si';
// 			$('#check_pickup').val('si');
// 		}
// 	});
// }

const handlePickupSucursal = () => {
	$('#checkPickUp').on('click', function () {
		$('#direccionOrigen').removeClass('d-none');
		$('#selectSucursalProvOrigen').addClass('d-none');
		$('#selectSucursalOrigen').addClass('d-none');
		$('#columnaMapCorreo').addClass('d-none');
		$('#sucursalProvinciaOrigen').prop('selectedIndex', 0);
		$('#sucursalOrigen').prop('selectedIndex', 0);
	});
	$('#checkSucursal').on('click', function () {
		$('#direccionOrigen').addClass('d-none');
		$('#selectSucursalProvOrigen').removeClass('d-none');
		$('#selectSucursalOrigen').removeClass('d-none');
		$('#columnaMapCorreo').removeClass('d-none');
		$('#dirOrigen').prop('selectedIndex', 0);
		if (!document.querySelector('#mapSuc').children.length > 0) {
			initMapSucOrigen();
		}
	});
}

const getSucursalesOrigen = () => {
	$('#selectSucursalProvOrigen').on('change', function () {
		let e = $('#selectSucursalProvOrigen option:selected').val();
		let action = 'I';
		if (e != '-1') {
			$.post(la_url + '/consultarSO', { token: $("input[name='_token']").val(), codProv: e, action: action }, function (data) {
				var res = JSON.parse(data);
				$('#sucursalOrigen').empty();
				$('#sucursalOrigen').append($("<option></option>").attr("value", '-1').text('-'));
				// $.each(res.sucursales, function (i, item) {
				// 	$('#sucursalOrigen').append($("<option></option>").attr("value", res.sucursales[i].codigoSucursal).text(res.sucursales[i].descripcion).addClass(res.sucursales[i].cp));
				// });

				$.each(res.sucursales, function (i, item) {
					let $opcion = $("<option></option>")
						.attr("value", res.sucursales[i].codigoSucursal)
						.text(res.sucursales[i].descripcion)
						.addClass(res.sucursales[i].cp);

					// Verificar si userSucursal no est� vac�o
					if (userSucursal != '' && (res.sucursales[i].codigoSucursal == userSucursal))
						$opcion.attr("selected", "selected");

					$("#sucursalOrigen").append($opcion);
				});

				// si fue seteado disparo el evento para actualizar el resumen
				if (userSucursal != '' && ($('#sucursalOrigen').val() == userSucursal))
					$('#sucursalOrigen').change();

			});
		}
	});
}

const uploadExcelFile = () => {

	$('#cargaError').addClass('d-none');
	$('#cargaCorrecta').addClass('d-none');
	$('#cantL').text('0');

	Swal.fire({
		title: "Cargando Archivo",
		html: "Por favor, no cierre la sesi&oacute;n",
		customClass: {
			title: 'tituloCarga',  
			htmlContainer: 'textoCarga',
			loader: 'swal2-tpl-loader-red',
			popup: 'modalTamanio'  
		  }
	})
	Swal.showLoading();

	// Get form
	let form = $('#formExcelFile')[0];

	// Create an FormData object
	let data = new FormData(form);

	$.ajax({
		type: "post",
		enctype: 'multipart/form-data',
		url: la_url + '/fulfillment/validaFile',
		data: data,
		processData: false,
		contentType: false,
		cache: false,
		dataType: 'json',
		success: function(result) {
			Swal.close();

			if ($('#mosPaq').hasClass('bi-chevron-up')) {
				$('#mosPaq').removeClass('bi-chevron-up');
				$('#mosPaq').addClass('bi-chevron-down');
				$('#mosPaq2').removeClass('d-none');
			}

			$('#cantL').text(result.cantEnvios);
			$('#cant_envios').val(result.cantEnvios);

			// Si hay errores graves (mensaje NO_OK)
			if(result.mensaje == 'NO_OK'){
				validFile = false;
				$('#cargaError small').html(result.errors);
				$('#cargaError').removeClass('d-none');

				$('#cargaCorrecta').addClass('d-none'); // ocultar éxito
				$('#next').attr("disabled", "disabled").removeClass('btn-ne-s').addClass('btn-desabilitar-d');

			} else {
				validFile = true;

				// Mostrar éxito
				let htmlExito = result.msg || "La importación se realizó con éxito.";
				if(result.errors && result.errors.trim() !== "") {
					// concatenar errores parciales al éxito
					htmlExito += "<br>" + result.errors;
				}

				$('#cargaCorrecta small').html(htmlExito);
				$('#cargaCorrecta').removeClass('d-none');
				$('#cargaError').addClass('d-none');

				$('#next').removeAttr("disabled").addClass('btn-ne-s').removeClass('btn-desabilitar-d');
			}
		},
		error: function(result){
			console.log(result);
		}
	});
}

const saveExcelFile = () => {

	$('#cargaError').addClass('d-none');
	$('#cargaCorrecta').addClass('d-none');

	Swal.fire({
		title: "Guardando Env&iacute;o",
		html: "Por favor, no cierre la sesi&oacute;n",
		customClass: {
			title: 'tituloCarga',  
			htmlContainer: 'textoCarga',
			loader: 'swal2-tpl-loader-red',
			popup: 'modalTamanio'  
		  }
	})
	Swal.showLoading();

	// Get form
	let form = $('#formExcelFile')[0];

	// Create an FormData object
	let data = new FormData(form);

	$.ajax({
		type: "post",
		enctype: 'multipart/form-data',
		url: la_url + '/fulfillment/processFile',
		data: data,
		processData: false,
		contentType: false,
		cache: false,
		dataType: 'json',
		success: function( result ) {
			Swal.close();

			$('#cantL').text(result.cantEnvios);

			if(result.mensaje == 'NO_OK'){
				$('#cargaError small').html(result.errors);
				$('#cargaError').removeClass('d-none');
			} else {
				$('#id_envios').val(result.enviosID);
				estadoEnvio = 'guardado';

				$('#cargaCorrecta small').html(result.msg);
				$('#cargaCorrecta').removeClass('d-none');

				$('#editOrigen').css({"color": "#858789", "pointer-events": "none"});
				$('#editCarga').css({"color": "#858789", "pointer-events": "none"});
				$('#next').attr("disabled", "disabled").removeClass('btn-ne-s').addClass('btn-desabilitar-d');
				$('#btnsubir2').attr("disabled", "disabled").removeClass('btn-atras-ne').addClass('btn-desabilitar-d').css({ "color": "#858789", "pointer-events": "none" });
				$('#dropzone ').attr("disabled", "disabled").css({ "color": "#858789", "pointer-events": "none" });
				$('#mostraArchivo a').attr("disabled", "disabled").css({ "color": "#858789", "pointer-events": "none" });

				if ($('#pp').length)
					$('#pagar').removeAttr('disabled').removeClass('btn-pagar-d').addClass('btn-pagar');
			}
		},
		error: function(result){
			console.log(result);
		}
	});
}

const handlePagarBtn = () => {
	$('#pagar').attr("disabled", "disabled").removeClass('btn-pagar').addClass('btn-pagar-d');
	if ( estadoEnvio == 'guardado') {

		Swal.fire({
			title: "Procesando Env&iacute;o",
			html: "Por favor, no cierre la sesi&oacute;n",
			customClass: {
				title: 'tituloCarga',  
				htmlContainer: 'textoCarga', 
				loader: 'swal2-tpl-loader-red',
			  popup: 'modalTamanio' 
			  }
			  
		})
		Swal.showLoading();

		$.ajax({
			url: la_url + '/fulfillment/enviosMasivosFulfillmentPost',
			type: "POST",
			data: { token: $("input[name='_token']").val(), id_envios: $('#id_envios').val() },
			headers: {
				'x-csrf-token': $("input[name='_token']").val()
			},
			success: function (res) {
				$('#formPagar').submit();
			},
			error: function (res) {
				console.log('Error:', res);
			}
		});
	}
}

const dropHandler = () => {

	let dropzone = document.getElementById('dropzone');
	let dropzone_input = dropzone.querySelector('.dropzone-input');
	let multiple = dropzone_input.getAttribute('multiple') ? true : false;
	let divMostrarArchivo = document.getElementById('mostraArchivo');

	['drag', 'dragstart', 'dragend', 'dragover', 'dragenter', 'dragleave', 'drop'].forEach(function(event) {
		dropzone.addEventListener(event, function(e) {
			e.preventDefault();
			e.stopPropagation();
		});
	});

	dropzone.addEventListener('dragover', function(e) {
		this.classList.add('dropzone-dragging');
	}, false);

	dropzone.addEventListener('dragleave', function(e) {
		this.classList.remove('dropzone-dragging');
	}, false);

	dropzone.addEventListener('drop', function(e) {
		this.classList.remove('dropzone-dragging');
		let files = e.dataTransfer.files;
		let dataTransfer = new DataTransfer();

		let for_alert = "";
		Array.prototype.forEach.call(files, file => {
			for_alert += "# " + file.name +
				" (" + file.type + " | " + file.size +
				" bytes)\r\n";

			dataTransfer.items.add(file);

			$('#fileName').text(file.name);

			divMostrarArchivo.style.display = 'flex';

			if (!multiple)
				return false;

		});

		let filesToBeAdded = dataTransfer.files;
		dropzone_input.files = filesToBeAdded;
		$('#errorCarga').addClass('d-none');

		uploadExcelFile();

	}, false);

	dropzone.addEventListener('click', function(e) {
		dropzone_input.click();
	});
}

function cambiarProvinciaModal(sucursal) {
	
	var provincia = jQuery('#envio-origenmodal-provincia').val();
	var localidad = "0";
	$("#envio-origenmodal-sucursal").html('<option value="" selected="selected">Seleccionar ...</option>');
	
	if (provincia == "")
	return;
	
	jQuery.ajax({
		type: "get",
		url: url+'/sucursales/'+provincia+'/'+localidad +'/I',
		data:'_token = ' + eltoken,
		success: function( msg ) {				   
			var sucus = msg.sucursales;
			for(var i = 0; i< sucus.length; i++ ){
				strselected = '';
				$("#envio-origenmodal-sucursal").append("<option value= "+sucus[i].codigoSucursal + strselected + ">"+sucus[i].descripcion+"</option>");
			}
			if (sucursal != undefined)
			$("#envio-origenmodal-sucursal").val(sucursal);
		}
   });
}

// const cleanHTML = (html) => {
//   let temp = document.createElement("div");
//   temp.innerHTML = html;
//   return temp.textContent || temp.innerText || "";
// };