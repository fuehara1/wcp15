<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}">

<style>
  .form-floating label.test {
  transform: translateY(-50%)
}
.chkSelecTodosId, .chkradios{
	height: 18px;
	width: 18px;
}
.cabeceratabla{
	font-family: "Gilroy-Semibold";
	font-size: 15px;
}
.pendienteCamara{
	font-family: "Gilroy-Regular";
	font-size: 14px !important;
}
.tituloOficio{
	font-family: "Gilroy-Semibold";
	font-size: 28px !important;
}
#cantidad, #anio, #nroexpediente, #camara{
	font-size: 16px !important;
	color: #49454f!important;
}
.textoOficio{
	font-family: "Gilroy-Regular";
	font-size: 16px !important;
	color: #49454f!important;

}
/* ::placeholder{
	font-size: 16px !important;
	color: #49454f!important;
} */
@media (min-width: 1200px) {
  /* Estilos específicos para pantallas de 1200px o más */
  .row.mx-0.mx-md-5{
	margin-right: 9rem !important;
    margin-left: 9rem !important;
    margin-top: 1rem;
  }

}
/* .input-container {
            position: relative;
            margin-bottom: 20px;
         }

        .input-label {
            position: absolute;
            top: 50%;
            left: 10px;
            transform: translateY(-50%);
            color: #555;
            pointer-events: none;
            transition: 0.2s ease-out;
            font-size: 14px;  
        }

        .input-field {
            width: 100%;
            padding: 15px;
            border: none;
             
            background: none;
            font-size: 16px;  
			    outline: none;

        }

        .input-field-filled,
        .input-field:focus {
             border: 1px solid #2196F3;
        }

        .input-field-outlined {
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 10px;
        }

        .input-field:not(:placeholder-shown) + .input-label,
		.input-field.focused + .input-label,
		.input-field:focus + .input-label {
           
			transform: translateY(-110%) scale(1.0) translateX(0px);
			color: #49454F;
			top: 10px;
			background-color: white;
			padding: 0px 6px;
			font-size: 11px 
        }*/
		#cantidad, #anio, #nroexpediente, #camara {
    font-size: 14px !important;
}
		/* .form-floating > .form-control {
  height: 38px !important;
   }
    .form-control-plaintext, .form-floating > .form-select{
     height: 38px !important;} */
	 .form-floating > .form-control, .form-floating > .form-control-plaintext, .form-floating > .form-select {
		height: 38px !important;
	 }	
</style>
@section('styles')
<!-- <link rel="stylesheet" href="{{ asset('css/faqs.css') }}" type="text/css" media="all" /> -->
@endsection

@extends('mcr.menu_completo')
@section('contenido_pagina')
	<div class="container-fluid bg-correo-very-light-grey px-5">
		<div class="row justify-content-center ">
			<div class="col-xs-12 px-2">
				<div>
	                <h3 class="fw-semibol mt-3">Oficios Judiciales</h3>
	            </div>
				<div class="col-md-12 py-2 px-1 textoOficio">
				Ingresá los datos solicitados. Se entiende por Gestiones toda aquella documentación solicitada en el oficio, (cantidad de copias/certificaciones solicitadas e informes de entregas de envíos requeridos en el oficio judicial).
				</div>	
			</div>	
		</div>

		
		
		<!-- <div class="container mt-5 mb-5  content-container"> -->
		<div class="  mt-5 mb-5 mx-0 px-0">
		<div class="card" style="border: 0;">
				<!-- <div class="card-header fs-5 fw-semibold" style="background-color: #eeeeee;"> -->
				<!-- <div class=" tituloOficio text-center pt-5" > -->
	                <!-- Datos del Oficio Judicial -->
	                <!-- Oficios Judiciales
					</div>
					<div class="col-md-12 py-2 px-1 textoOficio">
				Ingresá los datos solicitados. Se entiende por Gestiones toda aquella documentación solicitada en el oficio, (cantidad de copias/certificaciones solicitadas e informes de entregas de envíos requeridos en el oficio judicial).
				</div>	 -->
	            <div class="card-body text-center p-5 ">
	                <div class="row">
	                    <div class="px-2 px-md-5">
	                        <div class="px-2 px-md-5">
	                            <div class="row mx-0 mx-md-5" style="">
	                            	<form id="form-oficio" action="{{ url('oficiosjudiciales') }}" role="form" method="POST">
	                                    {{ csrf_field() }}

	                                    {{-- es necesario para la grilla, se quita cuando ésta se cambie de lugar --}}
										<input type="hidden" id="flagF5" name="flagF5" value="{{ $flagF5 }}">

	                                    <div class="row mb-2">
	                                        <div class="col-12">
	                                            <div class="form-group form-floating mb-1">
	                                                <select class="form-select" name="camara" id="camara"
	                                                        data-checkfield="true" onchange="handleSelectChange(this)">
															<option value="" style="font-size: 14px;" selected="selected">Cámara</option>
															<!-- <option value="" selected="selected"></option> -->
	                                                    @foreach ($camaras as $camara)
	                                                        <option value="{{ $camara['ID'] }}"  >{{ $camara['TITULO'] }}</option>
	                                                    @endforeach
	                                                </select>
	                                                <label for="camara">Cámara</label>
	                                            </div>
	                                        </div>
	                                    </div>
	                                    <div class="row mb-2">
	                                        <div class="col-12">
	                                            <div class="form-group form-floating mb-1">
	                                                <input type="number" id="nroexpediente" name="nroexpediente" maxlength="6" class="form-control" placeholder="Nro Expediente" value="{{ old('nroexpediente') }}" data-checkfield="true" data-validation="onlyNumbers">
	                                                <label for="nroexpediente">Nro Expediente</label>
	                                            </div>
	                                        </div>
	                                    </div>
	                                    <div class="row mb-2">
	                                        <div class="col-12">
	                                            <div class="form-group form-floating mb-1">
	                                                <input type="number" id="anio" name="anio" class="form-control" placeholder="Año" value="{{ old('anio') }}" minlength="4" maxlength="4" min="1900" 
	                                                       data-checkfield="true" data-validation="onlyNumbers">
	                                                <label for="anio">Año</label>
	                                            </div>
	                                        </div>
	                                    </div>
	                                    <div class="row mb-2">
	                                        <div class="col-12">
	                                            <div class="form-group form-floating m-0">
	                                                <input type="number" id="cantidad" name="cantidad" class="form-control" placeholder="Cant. de gestiones" value="{{ old('cantidad') }}" data-checkfield="true" data-validation="onlyNumbers">
	                                                <label for="cantidad">Cant. de gestiones</label>
	                                            </div>
	                                        </div>
	                                    </div>
										<!-- BORRAR -->
										 

 										<!-- <div class="input-container">
											<input type="text" id="filledInput" class="input-field input-field-filled" placeholder=" ">
											<label for="filledInput" class="input-label">Filled Input</label>
										</div>

											<div class="input-container">
												<input type="text" id="outlinedInput" class="correo-input-1_5" placeholder=" sdfasfafsdfsd">
												<label for="outlinedInput" class="correo-input-label-1_5">ejemplo</label>
											</div> -->
											 
										<!-- FIN BORRAR -->
	                                    <div class="row mb-2 text-start">
	                                        <div class="col-12">
	                                            <div id="div-oficio-errors" class="d-none">
	                                                <small id="small-oficio-errors" class="text-danger fw-semibold"></small>
	                                            </div>
	                                        </div>
	                                    </div>
	                                    <div class="row mb-2">
	                                        <div class="col-12 row justify-content-center pt-4">
	                                            <div class="col-12 col-md-6 text-center ">
	                                                <button id="btn-save-oficio" type="button" class="btn btn-correo-primary" style="height: 44;width: 124;padding: 0 !important;">
	                                                    <!-- Guardar Oficio -->
														Guardar
	                                                </button>
	                                            </div>
	                                        </div>
	                                    </div>
	                                </form>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	            </div>
	        </div>
	    </div>

	    @include('common.errors')
	    @include('common.success')
	    @include('common.warning')

	    <div class="mt-4">
	        <ul class="nav nav-tabs my-3" id="list_tabs" role="tablist">
	            <li class="nav-item col-xs-3" id="li_pendientes" role="presentation">
	                <button class="nav-link active" data-bs-toggle="tab" href="#pendientes"
	                        id="pendientes" role="tab" aria-selected="true">
	                    Pendientes
	                </button>
	            </li>
	        </ul>
	    </div>
	    <div class="row mb-2 text-start">
            <div class="col-12">
                <div id="div-oficio-errors" >
                    <small id="small-grilla-errors" class="text-danger fw-semibold"></small>
                </div>
            </div>
        </div>
	    @include('oficios.oficios_pendientes')
	</div>

	<form action="{{ url('checkout_oficio') }}" method="POST" id="formEnvioCotizar" onsubmit="return false;" >
		{{ csrf_field() }}
		<input type="hidden" id="id_envios" name="id_envios">	
	</form>

	<?php echo $modals; ?>
	@include('mcr.footer2')
@include('chatbot')

@endsection

@section('js')

	<script src="{{ asset('js/oficio.js') }}"></script>
	<script type="text/javascript" src="{{ asset('js/jquery.mask.js') }}"></script>

	<script>
		 // Añadir evento de clic para enfocar el campo de entrada
	// 	 const inputFields = document.querySelectorAll('.input-field');
    // inputFields.forEach(inputField => {
    //     inputField.addEventListener('focus', () => {
    //         inputField.parentNode.querySelector('.input-label').classList.add('focused');
    //     });

    //     inputField.addEventListener('blur', () => {
    //         if (!inputField.value.trim()) {
    //             inputField.parentNode.querySelector('.input-label').classList.remove('focused');
    //         }
    //     });
    // });

//CASI SE LOBRA EL TRASNLATE PERFECTO CON EL SELECT
// document.addEventListener('DOMContentLoaded', function () {
//     // Al cargar la página, verifica el estado inicial de todos los selects
//     handleSelectChange();
// });

// function handleSelectChange() {
//     const selects = document.querySelectorAll('.form-group.form-floating select');

//     selects.forEach(select => {
//         const label = select.nextElementSibling; // Obtén el elemento hermano siguiente (label)

//         if (select.value === '') {
//             // Si el valor del select es "", mueve el label al centro
//             label.classList.add('centered-label');
             
//         } else {
//             // Si se selecciona una opción, elimina la clase centered-label
//             label.classList.remove('centered-label');
 
//         }
//     });
// }

// // Agrega un event listener para detectar cambios en el valor del select
// document.addEventListener('change', function (event) {
//     const target = event.target;

//     if (target && target.classList.contains('form-select')) {
//          handleSelectChange();
//     }
// });
document.addEventListener('DOMContentLoaded', function() {
    console.log("DOMContentLoaded");
    
    // Inicializa el estado oculto al iniciar la página
    document.querySelectorAll('.form-select').forEach(function(select) {
        console.log("Calling handleSelectChange for initialization");
        handleSelectChange(select);
    });

    // Agrega un event listener para el evento onchange de los selects
    document.querySelectorAll('.hide-label-on-empty').forEach(function(select) {
        select.addEventListener('change', function() {
            console.log("Change event detected");
            handleSelectChange(select);
        });
    });
});
function handleSelectChange(select) {
        var label = select.nextElementSibling; // Encuentra el siguiente elemento, que es el label

        // Verifica si la opción seleccionada tiene un valor diferente a ""
        if (select.value !== "") {
            // Oculta el label si la opción seleccionada tiene un valor diferente a ""
            label.style.display = 'block';
         } else {
 
			// Muestra el label si la opción seleccionada tiene el valor ""
            label.style.display = 'none';
        }
    }
 
	var eltoken = "{{ csrf_token() }}";
	var laurl = "{{ url('/') }}";

	$('#btnpedido').attr('disabled',true);

	$("#showDeleteModal").on('hide.bs.modal', function(){
        handleBtnState(false);
    });

    $(".chkradios").change(function(){
    	
        if($(this).prop('checked') == true){
        	$('#btnpedido').attr('disabled',true);
            $(".chkSelecTodosId").prop('checked', true);
            handleBtnState(true);
        }else{
            $(".chkSelecTodosId").prop('checked', false);
            handleBtnState(false);
        }
    });

    $( "#btn-save-oficio" ).on( "click", function() {
		$("#small-oficio-errors").html(' ');
		var error = false;

		if ( validateRequired('#camara') ){
	    	$('#div-oficio-errors').removeClass('d-none');
	    	$("#small-oficio-errors").append("<br>* Seleccione Cámara.");
	    	error = true;
		}

		if ( validateNumber('#nroexpediente') ){
	    	$('#div-oficio-errors').removeClass('d-none');
	    	$("#small-oficio-errors").append("<br>* Número de expediente incorrecto.");
	    	error = true;
		}

	    if ( validateYear('#anio') ){
	    	$('#div-oficio-errors').removeClass('d-none');
	    	$("#small-oficio-errors").append("<br>* Año incorrecto.");
	    	error = true;
		}

		if ( validateNumber('#cantidad') ){
	    	$('#div-oficio-errors').removeClass('d-none');
	    	$("#small-oficio-errors").append("<br>* Cant. de gestiones incorrecta.");
	    	error = true;
		}

		if(error == false) {
			$('#div-oficio-errors').addClass('d-none');
			
			$('#form-oficio').submit();
			loading();
		}
	});

	const handleCheckState = (value) => {
        let parent = $(value).attr('padre');

        if ( $('input:checkbox[padre="'+ parent +'"]').length == $('input:checkbox[padre="'+ parent +'"]:checked').length)
            $('#' + parent).prop('checked',true);
        else
            $('#' + parent).prop('checked',false);

        if( $(value).prop('checked') == true )
            handleBtnState(true);
        else {
            //at least one is selected
            if($('input:checkbox[padre="'+ parent +'"]:checked').length > 0)
                handleBtnState(true);
            else
                handleBtnState(false);
        }
    }

    const handleBtnState = (enabled) => {
        if( enabled ){
            // enabled btn cotizar, show btn delete
            $('#btnpedido').attr('disabled',false);
            $('#btnDeleteAll').removeClass('d-none');
        }else{
            $('#btnpedido').attr('disabled',true);
            $('#btnDeleteAll').addClass('d-none');
        }

        if($('input:checkbox[padre="check_padre"]:checked').length > 1){
        	$('#btnpedido').attr('disabled',true);
        	console.log('Sólo puede cotizar un oficio a la vez.')
        	$("#small-grilla-errors").append("<br>Sólo puede cotizar un oficio a la vez.");
        } else {
        	$("#small-grilla-errors").html(' ');
        }
    }

    const validateYear = (obj) => {
	    if (/^(\d{4})$/.test($(obj).val()) == false || $(obj).val() < 1900) {
	        $(obj).addClass('border border-danger');
	        return true;
	    }
	    $(obj).removeClass('border border-danger');
	    return false;
	}

	const validateNumber = (obj) => {	
	    if ($.isNumeric($(obj).val()) == false) {
	        $(obj).addClass('border border-danger');
	        return true;
	    }
	    $(obj).removeClass('border border-danger');
	    return false;
	}

	const validateRequired = (obj) => {
	    if ( $(obj).val() == '') {
	        $(obj).addClass('border border-danger');
	        return true;
	    }
	    $(obj).removeClass('border border-danger');
	    return false;
	}

	const enviarpedido = () => {
		if (obtenerIds() != "" && obtenerCantidadIds() == 1){
			setTimeout(function(){
				$("#id_envios").val(obtenerIds());
				document.getElementById("formEnvioCotizar").submit();
				loading();
			},500);
		}
	}

	const deleteOficios = (elid) =>{
		var poststr = '_token=' + eltoken;

		if (elid != undefined)
			poststr += '&ids=' + elid;
		else
			poststr += '&ids=' + obtenerIds();
		
		window.jQuery.ajax({
		type: "POST",
		url: laurl + '/envios-del',
		data: poststr,
		dataType: 'json',
		success: function(result){
			var mensaje = "";
			if (result == undefined || result.msg == undefined)
				mensaje = "Hubo un error, intentalo nuevamente.";
			else
				mensaje = result.msg;
			
			if (result.error == 1){
				console.log(mensaje);
			} else	{
					window.location.href = laurl + '/oficiosjudiciales';
			}
		},
		error: function(XMLHttpRequest, textStatus, errorThrown){
			on_error_session(XMLHttpRequest, textStatus, errorThrown);
		},
		dataFilter: function (data, type) { return data; }
		});	
	}
	</script>
@endsection
