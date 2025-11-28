/* $(document).scroll(function () {
    var y = $(this).scrollTop();
    if (y > 150) {
        $('#img2').fadeIn({});
    }
    else {$('#img2').fadeOut('fast')};
    
    if (y > 300) {
        $('#img3').fadeIn({});
    }
    else {$('#img3').fadeOut('fast')};
    
    if (y > 450) {
        $('#img4').fadeIn({});
    }
    else {$('#img4').fadeOut('fast')};
});

$(".active").css("background-image", "url('img/car.png')");





$(elem).css('z-index','0');
*/


$(".fondoclip").css("background-image", "url('entregaenco2.jpeg')");


setInterval(function(){
						//debugger;
						$('.fondoflip').fadeIn({});
						 /* $('.fondoflip').fadeOut('fast'); */ 
					  }
			,2000);
			
			

//document.getElementById('title_1').style.height=(document.getElementById('overlay').clientHeight +  50) + 'px';

//document.getElementById('kernburndiv').style.height=document.getElementById('social-buttons2-s').clientHeight + 'px'; 


var modaldivusado;

function emerger(id){
	if ( $('#' + id).css('opacity') == '0'){
		$('#' + id).css('visibility','visible');
		$('#' + id).css('z-index','9999');
		$('#' + id).css('opacity','1');
	} else {
		$('#' + id).css('z-index','9999');
		$('#' + id).css('opacity','0');
		//$('#' + id).css('visibility','hidden');
	}
}


function modalClose() {

	var id='openModal';
    if ($('#' + id).css('opacity') == '1') {
		$('#' + id).css('z-index','0');
		$('#' + id).css('opacity','0');
		$('#contenido-modal').html('');
		//$('#' + id).css('visibility','hidden');
	}
}

document.addEventListener('keyup', function(e) {
    if (e.keyCode == 27) {
        modalClose();
    }
    
    if (e.keyCode == 13  && e.target.className == "select2-selection select2-selection--single" ) {
			e.target.parentElement.parentElement.parentElement.parentElement.submit(); //feo pero fun-k
		
	}
});

// var fondo = document.querySelector('#fondoModal');
document.addEventListener('click', function(e) {
	//debugger;
	if (e.button == 0 ) { //botón izquierdo
		modalClose();
	}
}, false);


function contenidomodal(titulo,cuerpo,idcontenido,id){
	if (id === undefined || id =='' ) id =  'contenido-modal';
	if ((cuerpo === undefined || cuerpo == '')  && (idcontenido !== undefined)) {
		cuerpo=$('#' + idcontenido).html();
	} else {
		cuerpo = '<P>' + cuerpo + '</P>' ;
	}
	modaldivusado = idcontenido;
	strhtml='<H2>' + titulo + '</H2>' +  cuerpo;
	$('#' + id ).html(strhtml);		
	$('#' + id).css('visibility','visible');
	$('#' + id).css('display','block');
}

/*
var modal = document.querySelector('#openModal');
modal.addEventListener('click', function(e) {
    modalClose();
}, false);

modal.children[0].addEventListener('click', function(e) {
    e.stopPropagation();
}, false);
*/
