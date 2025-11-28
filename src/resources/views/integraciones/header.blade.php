
<script>
function menu(numMenu){  
	for (let i = 1; i <= 5; i++){
		if (i == numMenu){

			if(numMenu == 1){
				history.pushState(null, "", "primeros-pasos");
			}else if(numMenu == 2){
				history.pushState(null, "", "mi-correo");
			}else if(numMenu == 3){
				history.pushState(null, "", "paq-ar");
			}else if(numMenu == 4){
				history.pushState(null, "", "preguntas-frecuentes");
			}else if(numMenu == 5){
				history.pushState(null, "", "contact");
			}

            $(".menu-" + i + "").css("color", "#152663");
            $(".menu-" + i + "").css("font-size", "18px");
            $(".menu-" + i + "").css("font-family", "Gilroy-Semibold");
                //$(".grupo"+i+"").css("display", "block");
                $(".grupo" + i + "").removeClass('d-none');
            } else {
                $(".menu-" + i + "").css("color", "#49454f");
                $(".menu-" + i + "").css("font-size", "18px");
                $(".menu-" + i + "").css("font-family", "Gilroy-Medium");
                //$(".grupo"+i+"").css("display", "none");
                $(".grupo" + i + "").addClass('d-none');
            }
        }
    }

window.onload = function () {
	var hash = window.location.pathname;

	if(hash == "/MiCorreo/public/primeros-pasos"){
		menu(1);
	}else if(hash == "/MiCorreo/public/mi-correo"){
		menu(2);
	}else if(hash == "/MiCorreo/public/paq-ar"){
		menu(3);
	}else if(hash == "/MiCorreo/public/preguntas-frecuentes"){
		menu(4);
	}else if(hash == "/MiCorreo/public/contact"){
		menu(5);
	}  
}

</script>

<style>
	/* * {
		box-sizing: border-box;
	}
    @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Cabin+Condensed&display=swap');
     */
    .btnd {
        outline: none;
        border-radius: unset;
    }

    .btn-primary {
        background-color: #152663;
        color: #fff;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
    }

    .bg-correo-argentino {
        background-color: var(--yellow-correo);
    }

    .btn-primary:hover {
        background-color: var(--yellow-correo);
        color: #555;
    }

    .btn-primary:hover {
        background-color: var(--yellow-correo);
        color: #555 !important;
    }

    .btn-correo{
        background-color: #002a7e;
        color: #fff;
        padding: .5rem 1rem;
        border-radius: .5rem;
        text-align: center;
        font-weight: 800;
    }
	
    .btn-correo-min{
        min-width: 120px;
    }

    *, *::before, *::after {
    padding: 0;
    margin: 0;
    box-sizing: border-box;
    }

    .carda {
        /* border-radius: 2rem;
        background: white;
        box-shadow: 0 5px 3px rgba(0, 0, 0, 0.12), 0 3px 2px rgba(0, 0, 0, 0.24);
        transition: all 0.3s cubic-bezier(.25, .8, .25, 1); */
        position: relative;
        color: #434343;
        width: 190px;
        min-height: 60px;
        max-height: 80px;
        /* border-bottom-left-radius: 1rem;
        border-bottom-right-radius: 1rem; */
        margin: 25px;
        border-radius: 1rem;
    }
     .carda-header{
		padding: .5rem;
		width: 100%;
		position: relative;
		border-top-left-radius: 1rem;
		border-top-right-radius: 1rem;
		background: #F5F5F5;
		font-size: 15px;
		border-top:solid #adb5bd 0.5px;
		border-left:solid #adb5bd 0.5px;
		border-right:solid #adb5bd 0.5px;
		border:solid #adb5bd 0.5px;
    } 
     .carda-img-top{
        position: relative;
        width: 100%;
        background: white;
        min-height: 35px;
        max-height: 40px;
    } 
    .carda-paqar {
        /* border: solid #adb5bd 1px; */
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.175) !important;
	    padding: 1rem; 
        border-radius: 2rem;
        cursor: pointer;
        background-color: #fff;
        transition: all .3s cubic-bezier(.25, .8, .25, 1);
        color: #434343;
        max-width: 250px;
		min-width: 180px;
		margin-top:15px;
		
    }
    .carda-paqar a{
        color:#434343;
        font-size: 14px;
        text-align: center;
        position: relative;
        top: 5px;
    }

    .carda-paqar a:hover{
        color:#0d6efd;
        text-decoration: none;
    }
    .carda:hover {
    	/* box-shadow: 0 14px 28px rgba(0, 0, 0, 0.25), 0 10px 10px rgba(0, 0, 0, 0.22); */
    	box-shadow: 0 5px 10px  rgba(0, 0, 0, 0.25);
    }
    .carda__container:hover {
    	/* box-shadow: 0 14px 28px rgba(0, 0, 0, 0.25), 0 10px 10px rgba(0, 0, 0, 0.22); */
    	/* box-shadow: 0 5px 10px  rgba(0, 0, 0, 0.25); */
    }
     .carda .carda__container {
        padding: .5rem;
        width: 100%;        
        background: #FFFFFF;
        position: relative;
        border-radius: 1rem;
        padding: 15px;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.175) !important;

        /* border-left: solid #adb5bd 1px;
        border-right: solid #adb5bd 1px;
        border-bottom: solid #adb5bd 1px;
        border-bottom-left-radius: 1rem;
        border-bottom-right-radius: 1rem; */
    } 

  
    .menu-ul {
        padding-left: 1rem;
        list-style: none;
        /* color:#333333 ; */
        /* color:red ; */
        text-decoration: none !important;
    }
    .menu-li {
        margin-top: -9px;
        margin: 0 0 8px;
        margin-bottom: 9px;
        font-size:24px;
        /* color:red ; */

    }

    #a-menu  {
        text-decoration: none;
        color: #49454f;
        font-size: 18px;
        font-weight: 500;
        line-height: 1.8;
        font-family: 'Gilroy-Medium';
        
    }
    #a-menu:active {
        color: #152663;
        text-decoration: none !important;
        font-size: 18px;
        font-family: 'Gilroy-Semibold';

    }  
    /* .collapse p{
        font-family: Arial, 'Helvetica', sans-serif;
        font-size: 14px;
        line-height: 1.6;
        color: #636B6F;
        letter-spacing: 1px;
    }   */
    .carda-collapse{
    border: 1px solid #d3e0e9;
    margin-bottom: 0.313rem;
    border-radius: 4px;
    font-family: Arial, Helvetica, sans-serif;
    }

    .carda-collapse-title{
        color: #333333;
        border-bottom: 0.3px solid #C3C3C3;
        padding: 10px 15px;
    }

    .carda-collapse-body{
        color: #636B6F;
        font-size: 14px;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.2s ease-out;
    }
    .carda-content{
        padding: 1rem;
    }
    /* .carda::after {
    position: absolute;
    content: attr(data-label);
    top: 4.5px;
    right: -11px;
    padding: 0.5rem;
    width: 8rem;
    background: #3949ab;
    color: white;
    text-align: center;
    font-family: 'Roboto', sans-serif;
    font-size: 12px;
    box-shadow: 4px 4px 15px rgba(26, 35, 126, 0.2);
} */

/* .carda::before {
    position: absolute;
    top: 2rem;
    right: -0.5rem;
    content: '';
    background: #283593;
    height: 28px;
    width: 28px;
    transform: rotate(45deg);
} */
    .text-menu{
        font-family:'Gilroy-Regular';
        font-size:14px;
    }
    div #paqar-btn{
        text-align: center;

        max-width: 220px;
        padding: 0.5rem 1rem;
        margin: 2rem;
        font-size: 30px;
        border-radius: 0.5rem;
        font-weight:800;
        font-style: italic;
        font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
    }

    div #btn-card{
        text-align: center;
	    width: 70px;
	    font-size: 14px;
        border-radius: 1rem;
        font-style: italic;
        font-family: system-ui;
    }
	@media screen and (max-width: 767px) {
		div #paqar-btn {
			/* margin-left: 33%; */
		}
		.carda-paqar {
			border: solid #adb5bd 1px;
			padding: 1rem; 
			border-radius: 2rem;
			cursor: pointer;
			background-color: #fff;
			transition: all .3s cubic-bezier(.25, .8, .25, 1);
			color: #434343;
			max-width: 250px;
			min-width: 180px;
			margin-top:15px;
			/* margin-left:25%; */
		}
	}

	#botonSudmit{
		float: right;
		box-sizing: border-box;
	}

	 .panel-body label{
		margin-top: 12px;
		position: relative;
		top: 0px;
		left: 15px;
	}

	.forma-control{
		margin: 5px;		
	} 

	@media screen and (max-width: 430px){
		#panelWidth{
			width: 340px;
			position:relative;
			left:-20px;
		}
	}
	.forma-group {margin-bottom: 15px;margin-top: 8px; justify-content: center;}
	.forma-group p {
		margin-left:8px;
	}
	.url-p{
		font-size: .875em;
	}
    .primeroPasosCard {
    text-decoration: none;
}
.primeroPasosCard.p {
    font-size:16px ;
}
.primeroPasosCard:hover {
    text-decoration: none;
}
.textoIntegrate{
    font-size: 16px;
    color:#49454F;
    font-family: 'Gilroy-Regular';
    

}
.subTituloIntegrate{
    font-size: 18px;
    color:#191919;
    font-family: 'Gilroy-Medium';
}
.cardFondoBlanco{
    background-color: #ffffff;
}
.accordion-button, .accordion-body{
    padding-left: 0;
}
/* input::placeholder{
    font-size: 14px !important;
     color:#49454F !important;

    font-family: 'Gilroy-Regular';
} */
input{
    font-size: 14px !important;
     color:#49454F !important;

    font-family: 'Gilroy-Regular';
}
.tituloForm{
    font-size: 22px !important;
    color:#191919;
    font-family: 'Gilroy-Medium';
}
.tituloModalContacto{
    font-family: 'Gilroy-Semibold';
    font-size: 22px;

}
#mensajeContacto{
    font-family: 'Gilroy-Regular';
    font-size: 16px;
    color:#191919;

}
</style>

<script src="{{ asset('js/register.js') }}"></script>


                                
										<!--  register  -->
										@include('mcr.register')
                                        @include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])



<div class="container-fluid bg-correo-very-ligth-grey px-5">
        <div class="row g-0">
            <h3 class="fw-semibold my-4">Integrate a PAQ.AR</h3>
        </div>
    
    <div class="row" style="min-height: 600px; margin-top: -5px">
        <div class="col-md-12 col-sm-12 col-12 row">
            <div class="col-md-3 pt-4">                
                <ul class="menu-ul navbar-nav mr-auto mt-2 mt-lg-0 ps-0">                    
                    <!-- <li class="menu-li" style="color: black">Menú</li> -->
                    <li>
                        <h4 class="menu"><a id="a-menu" href="#"  onclick="menu(1);" class="menu-1">
                            Primeros pasos
                        </a></h4>
                    </li>
                    <li>
                        <h4 class="menu"><a id="a-menu" href="#"  onclick="menu(2);" class="menu-2"> 
                            PAQ.AR MiCorreo
                        </a></h4>                                
                    </li>
                    <li>
                         <h4 class="menu"><a id="a-menu" href="#"   onclick="menu(3);" class="menu-3">
                            PAQ.AR APIs
                        </a></h4>                    
                    </li>
                    <li>
                        <h4 class="menu"><a id="a-menu" href="#"   onclick="menu(4);" class="menu-4">
                            Conocé más
                        </a></h4>
                    </li>
                </ul>
            </div>

                                   
        
        