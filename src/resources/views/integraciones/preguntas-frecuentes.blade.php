
<div class="container cardFondoBlanco" style="padding-bottom: 30px;">


        <div class="accordion accordion-flush mb-3 mb-3 px-sm-3 px-md-5 pt-4" id="accordionFlushExample">
                            <div class="accordion-item">
                                <!-- <div class="">

                                    <h4 class="" style="font-family: 'Gilroy-Semibold';" >
                                        Conocé más 
                                    </h4>
                                </div> -->
                                    <!-- <div style="display: flex; justify-content: space-between; align-items: center;"     -->
                                    <button class="accordion-button collapsed bg-correo-very-ligth-grey" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseZero" aria-expanded="false" aria-controls="flush-collapseZero">
                                        <a id ="colapsoZero"style="cursor:pointer;">
                                         <h4  class="subTituloIntegrate">¿Qué es una API?</h4>
                                        </a>
                                        </button>
                                 
                                    <div id="flush-collapseZero" class="accordion-collapse collapse bg-correo-very-ligth-grey border-bottom" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                        <p  class="textoIntegrate" style="text-align: justify;">Una API o interfaz de programación de aplicaciones es un conjunto de definiciones y
                                            protocolos
                                            que se usa para diseñar e integrar el software de las aplicaciones.</p>
                                        <span style=" font-family: Gilroy-Regular;" class="textoIntegrate">Beneficios</span>
                                                <ul style="margin-left: 15px;">
                                                    <li style="font-size: 16px; font-family: Gilroy-Regular; color: #49454F;">Optimizás tus tiempos de desarrollo.</li>
                                                    <li style="font-size: 16px; font-family: Gilroy-Regular; color: #49454F;">Simplificás tus procesos.</li>
                                                    <li style="font-size: 16px; font-family: Gilroy-Regular; color: #49454F;">Ampliás las funcionalidades y servicios de tu tienda.</li>
                                                    <li style="font-size: 16px; font-family: Gilroy-Regular; color: #49454F;">Mejorás la experiencia de compra de tus clientes.</li>
                                                </ul>      
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                
                                <button class="accordion-button collapsed bg-correo-very-ligth-grey" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                        <a id ="colapsoOne"style="cursor:pointer; color:black;">
                                        <h4  class="subTituloIntegrate">¿Tengo que registrarme previamente?</h4>
                                        </a>
                                        </button>

                                        <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body bg-correo-very-ligth-grey border-bottom">
                                        <p style="font-family: Gilroy-Regular;text-align: justify;" class="textoIntegrate">Sí. Nuestros ambientes requieren que cuentes con credenciales para conectar con las
	                                API ́s que podrás gestionar con un ejecutivo comercial. Mientras avanzamos con el alta,
        	                        podés descargarte todos los manuales y comenzar tus desarrollos.</p>
                                        <p style="font-family: Gilroy-Regular;text-align: justify;" class="textoIntegrate">¡Completá tus datos <a style="color:#0d6efd; text-decoration: underline;" href="{{url('/')}}/contact">aquí</a> y nos comunicaremos con vos!</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                <button class="accordion-button collapsed bg-correo-very-ligth-grey  border-bottom" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo   " aria-expanded="false" aria-controls="flush-collapseTwo'">
                                        <a id ="colapsoTwo"style="cursor:pointer; color:black;">
                                    <h4  class="subTituloIntegrate">¿Tiene algún costo la integración?</h4></a>
                                        </button>
                                        <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body bg-correo-very-ligth-grey border-bottom">
                                        <p style="font-family: Gilroy-Regular;text-align: justify;" class="textoIntegrate">No. La integración es gratuita y sólo pagás por cada envío que realices.</p>
                                        </div>
                                    </div>
                                </div>

                                                            
</div> 




<script>

$("#colapsoUno").click(function() {
				setTimeout(() => {
					$("#colapsoOne").collapse('toggle');
					$('#colapsoTwo').collapse('hide');
					$('#colapsoThree').collapse('hide');
					$('#colapsoFour').collapse('hide');
					$('#colapsoFive').collapse('hide');
				}, 150);
			});

			$("#colapsoDos").click(function() {
				setTimeout(() => {
					$('#colapsoOne').collapse('hide');
					$("#colapsoTwo").collapse('toggle');
					$('#colapsoThree').collapse('hide');
					$('#colapsoFour').collapse('hide');
					$('#colapsoFive').collapse('hide');
				}, 150);
			});

			$("#colapsoTres").click(function() {
				setTimeout(() => {
					$('#colapsoOne').collapse('hide');
					$("#colapsoTwo").collapse('hide');
					$('#colapsoThree').collapse('toggle');
					$('#colapsoFour').collapse('hide');
					$('#colapsoFive').collapse('hide');
				}, 150);
			});

</script>
