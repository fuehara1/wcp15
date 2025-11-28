jQuery(document).ready(function() { 
		  clickhamburguesa();
		  clickhamburguesa();
		  $.ajax({
			  url: 'logueado',
			  type: 'get',
			  success: function(m){
				  if (m) {
					$('#spnUsuario').html('<svg class="icono_svg"  style="    font-size: 1.1em; vertical-align: text-top;"><use xlink:href="#icono-user"></use></svg>&nbsp;' + m.nombre);

					$('#btnUsuario').attr('onclick','window.location.href="message-home"'); // kb-137 dashboard
					$('#liRegistrate').css('display','none');
					$('#btnIngresar').attr('onclick','ingresar("message-home")'); // kb-137 dashboard
					$('#btnIngresar').html('Ingresá');
				  } else {
					$('#spnUsuario').html('Ingresá');
					$('#liRegistrate').html('Registrate');				  
					$('#liRegistrate').css('display','inline');
					$('#btnIngresar').attr('onclick','ingresar("register")');
					$('#btnIngresar').html('Registrate ahora');
				  }
			  },
				error: function(m){
					$('#spnUsuario').html('Ingresá');
					$('#liRegistrate').html('Registrate');				  
					$('#liRegistrate').css('display','inline');
					$('#btnIngresar').attr('onclick','ingresar("register")');
					$('#btnIngresar').html('Registrate ahora');					
				}
			  
		  });
		 
			b = getBrowserInfo().split(" ");
			bn=b[0];
			bv= b[1];
			
			if (bn.match(/explorer|trident/i) || (bn.match(/firefox/i) &&  bv < 55 ) || ( bn.match(/chrome/i) &&  bv < 53 ) || (  bn.match(/Safari/i) && bv < 11   )  || (  bn.match(/opera/i) && bv < 49   ) || ( ! bn.match(/firefox|explorer|edge|chrome|opera/i) )    ) {
				$('#div-identificacion').html('Tu navegador web se ha identificado como: ' + bn + '  versión ' +bv + '<br>&nbsp;');
				contenidomodal('Recomendación de uso','','browserdiv',undefined);
				emerger('openModal');
		
			}
			$('.submit_cuando_enter').keydown(function(event) {
				if (event.keyCode == 13) {
				  this.form.submit();
				  return false;
				}
			});
			
			$( ".cerrar" ).click(function() {
				 modalClose();
			});
	});
	function ingresar(destino){
		window.location.href= destino;
	}