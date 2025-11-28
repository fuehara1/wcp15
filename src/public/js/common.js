/**
 * JS Generico para control de CUIL, se crea para tener unificado desde la fecha en adelante la validacion de CUIL 
	y evitar el copiado en mas de un JS para la misma funcionalidad. Se toma de base del JS entregas/registro.js
	
	ACLARACION:
	Se sigue usando el mismo comportamiento que tenia por defecto 
	Se debe setear en los eventos manualmente (onblur o keyup o el que fuera necesario)
	Si la longitud es distinto de 11 no lo valida (lo validara en el caso de que llegue a 11 caracteres), para controlar y setear como invalido
	se debera setear un evento onblur validando por longitud != de 11.
	Ej:
	
	//ejemplo tomado de base sobre registro.js
	
	$("#cuil").keyup(function(){ 
		fnValidaCuil(); 
	});			
			
	$("#cuil").blur(function(){	
		if ($("#cuil").val().length > 0 && $("#cuil").val().length < 11){
				$('#alerta2').show();
				$('#alerta3').hide();
				$('#cuilok').val('no');
		}	else	{
					fnValidaCuil();
					}
	});
	
 * @author Pablo Caraballo
 * @since 2015-04-15
 * @created 2015-04-15
 * @version 1.0.0
 * @modifications
 *
*/
function fnValidaCuil(id_cuil,id_alerta2,id_alerta3,id_cuilok){

			//PERMITE DEFINIR ID DISTINTOS
			if (id_cuil == undefined || id_cuil == "") id_cuil = 'cuil';
			if (id_alerta2 == undefined || id_alerta2 == "") id_alerta2 = 'alerta2';
			if (id_alerta3 == undefined || id_alerta3 == "") id_alerta3 = 'alerta3';
			if (id_cuilok == undefined || id_cuilok == "") id_cuilok = 'cuilok';

			/* ----------- Validacion de CUIL --------------*/
			if (!/^([0-9])*$/.test($("#" + id_cuil).val())){return false;}
			var ancho =$("#" + id_cuil).val();
			if ((ancho.length) == 0) {
				$('#' + id_alerta2).hide();
				$('#' + id_alerta3).hide();
				return false;
			}		
			if ((ancho.length) < 11) {
				$('#' + id_alerta2).hide();
				$('#' + id_alerta3).hide();
			}	else	{
							var cuit= $("#" + id_cuil).val();
							var vec= Array(10);
							esCuit=false;
							cuit_rearmado="";
							errors = '';
							for (i=0; i < cuit.length; i++) {   
								caracter=cuit.charAt( i);
								if ( caracter.charCodeAt(0) >= 48 && caracter.charCodeAt(0) <= 57 ){
									cuit_rearmado +=caracter;
								}
							}
							cuit=cuit_rearmado;
							x=i=dv=0;
							// Multiplico los d?gitos.
							vec[0] = cuit.charAt(  0) * 5;
							vec[1] = cuit.charAt(  1) * 4;
							vec[2] = cuit.charAt(  2) * 3;
							vec[3] = cuit.charAt(  3) * 2;
							vec[4] = cuit.charAt(  4) * 7;
							vec[5] = cuit.charAt(  5) * 6;
							vec[6] = cuit.charAt(  6) * 5;
							vec[7] = cuit.charAt(  7) * 4;
							vec[8] = cuit.charAt(  8) * 3;
							vec[9] = cuit.charAt(  9) * 2;
										
							// Suma cada uno de los resultado.
							for( i = 0;i<=9; i++) {
								x += vec[i];
							}
							dv = (11 - (x % 11)) % 11;
							if ( dv == cuit.charAt( 10) ) {
								esCuit=true;
							}
							if ( !esCuit ) {
								$('#' + id_alerta2).show();
								$('#' + id_alerta3).hide();
								$('#' + id_cuilok).val('no');
							}else{
								$('#' + id_alerta2).hide();
								$('#' + id_alerta3).show();
								$('#' + id_cuilok).val('si');
							}
						};
	return false;
}
function on_error_session(XMLHttpRequest, textStatus, errorThrown){ if(XMLHttpRequest.responseText.indexOf('No se encuentra logueado en la aplicaci') != -1) { alert('Su sesion ha vencido'); window.location.href = window.location.pathname; return false; } alert("Error en proceso"); alert(XMLHttpRequest); alert(textStatus); alert(errorThrown); }
function validar_alfa(valor){
	var ralfa = new RegExp("[^0-9 A-Z a-z ñ Ñ á é í ó ú Á É Í Ó Ú \n\r\., _-]");
	var rvalor =  valor.match(ralfa);          
    if (rvalor!=null )
		return false;
    else
		return true;	
}
function validar_alfaPlus(valor){
	var ralfa = new RegExp("[^0-9 A-Z a-z ñ Ñ á é í ó ú Á É Í Ó Ú / \n\r\., _-]");
	var rvalor =  valor.match(ralfa);         
    if (rvalor!=null )
		return false;
    else
		return true;	
}
function validar_letras(valor){
	var rletras = new RegExp("[^A-Z a-z ñ Ñ á é í ó ú Á É Í Ó Ú \n\r\., _-]");
	var rvalor =  valor.match(rletras);       
    if (rvalor!=null )
		return false;
    else
		return true;	
}
function validar_numero(valor){
	var rnum = new RegExp("[^0-9 \. ]");
	var rvalor =  valor.match(rnum);
    if (rvalor!=null ){
		return false;	    
    } else {
      if (valor == "." || valor.split(".").length > 2)
      return false; 
      else
      return true;	    
	}
}
function validar_numero2(valor){
	var rnum = new RegExp("[^0-9]");
	var rvalor =  valor.match(rnum); 
    if (rvalor!=null)
		return false;
    else
		return true;
}
function cleanObj(fields,focusid,extra){
	var vfields = fields.split(",");
	for (var i=0;i<vfields.length;i++) document.getElementById(vfields[i]).value = "";
	if (extra != undefined) eval(extra);
	if (focusid != undefined && focusid != "") document.getElementById(focusid).focus();
}
function cleanModal(idmodal){
if (idmodal == undefined) idmodal = "divModal"; $("#"+idmodal).html("");
}
//TRIM Firefox 2
function myTrim(x) {
	return x.replace(/^\s+|\s+$/gm,'');
}
function validarMail(){
   var mail = myTrim( $('#email').val() );   
   if( mail == '' || typeof( mail ) == "undefined" ){ 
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