function clickhamburguesa(){
	if ( $('#app-navbar-collapse').attr('aria-expanded') != undefined ) {
			$('.collapse').collapse('hide');
			$('#app-navbar-collapse').attr('aria-expanded', null);					
	} else {
			$('#app-navbar-collapse').collapse('show');
			$('#app-navbar-collapse').attr('aria-expanded', 'true');
	}
}
$(document).ready(function(){
	$("#imgIconoMas").click(function(){
		chequearIconoMasMenos();
	});
	$("#imgIconoMenos").click(function(){
		chequearIconoMasMenos();
	});
});
function chequearIconoMasMenos(){
	if (document.getElementById("imgIconoMas").style.display == ""){
		document.getElementById("imgIconoMas").style.display = "none";
		document.getElementById("spMasInformacion").style.display = "none";
		document.getElementById("imgIconoMenos").style.display = "";
		$("#dvTextosOcultos").slideDown();
	} else 	{
				document.getElementById("imgIconoMas").style.display = "";
				document.getElementById("spMasInformacion").style.display = "";
				document.getElementById("imgIconoMenos").style.display = "none";
				$("#dvTextosOcultos").slideUp();
			}
}