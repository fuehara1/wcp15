function ValidaRegistro(){
	document.getElementById("dvTerms").className = "form-group";
	document.getElementById("spTerms").style.display = "none";
	if (!document.getElementById("terminosycondiciones").checked){
		document.getElementById("spTerms").style.display = "";
		document.getElementById("dvTerms").className = "form-group has-error";
		return false;
	}
	return true;
}
function chkTerms(obj){
	if (obj.checked){
		document.getElementById("dvTerms").className = "form-group";
		document.getElementById("spTerms").style.display = "none";
	}
	
}

$(document).ready(function($){
	$('#codigo_area_celular').mask('0000');
	$('#celular').mask('0000000000');
	
	
	$('#name').mask('XXXXXXXXXXXXXXXXXXXXXXXXXXXXXX', {'translation': {
		X: {pattern: /[A-Za-z ÑñáéíóúÁÉÍÓÚ]/}
	  }
	});
	
	$('#apellido').mask('XXXXXXXXXXXXXXXXXXXXXXXXXXXXXX', {'translation': {
		X: {pattern: /[A-Za-z ÑñáéíóúÁÉÍÓÚ]/}
	  }
	});
});
