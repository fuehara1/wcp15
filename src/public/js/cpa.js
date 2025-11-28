function validarLenght(val){
	if(val.length == 0 ){
		return true; 
	}
	
	return false;
}

function validarCampos()
{
	var servicio = $('input[name="servicio"]:checked').val();
	var username = $("#username").val();
	var name = $("#name").val();
	var telephone = $("#telephone").val();
	var email = $("#email").val();

	var mensaje = '';
	
	if(validarLenght(servicio)){
		mensaje+='- Seleccione un Servicio</br>';
	}
	if(validarLenght(username)){
		mensaje+='- El Nombre de Usuario no puede estar vacío.</br>';
	}
	if(validarLenght(name)){
		mensaje+='- El Nombre y Apellido no puede estar vacío.</br>';
	}
	if(validarLenght(telephone)){
		mensaje+='- El Teléfono no puede estar vacío.</br>';
	}
	if(validarLenght(email)){
		mensaje+='- El Correo Electrónico no puede estar vacío.</br>';
	}

	if(mensaje != ''){
		var texto = 'Por favor verifique los suguientes campos:</br>';
		alert2(texto+mensaje);
	} else {
		$("#formCPA").submit();
	}
}
