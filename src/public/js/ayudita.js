	function ayuda(m,a,id=undefined){
		$('#divmensaje').html(m);
		if (a) {
			if (id){
				y = ($('#' + id).offset().top -  100 - $(window).scrollTop() );
				if (y < 20) {
					y = ($('#' + id).offset().top +  80 - $(window).scrollTop() );
				}
				$('#divayudacont').css('top', y + 'px');
			}
			$('#divayuda').css('display','none');
			$('#divayudacont').css('display','none');
			$('#divayuda').finish()
			$('#divayuda').clearQueue();
			$('#divayuda').stop(true,true);
			$('#divayuda').css('opacity','1');
			$('#divayudacont').css('visibility','visible');
			$('#divayudacont').css('display','block')
			$('#divayuda').css('display','block');
			$('#divayuda').fadeIn('500',function(){
						$('#divayuda').css('opacity','1');
				}).delay(3500).fadeOut(700,function(){
											$('#divayudacont').css('display','none');
											$('#divayuda').css('opacity','0');
					});
		} else {
			$('#divayuda').finish()
			$('#divayuda').clearQueue();
			$('#divayuda').stop(true,true);			
			$('#divayuda').stop().fadeOut('slow', function(){
					$('#divayudacont').css('visibility','hidden');
					$('#divayudacont').css('display','none');
					$('#divayuda').css('opacity','0');
				}); 
		}
	};


	$(document).on('click',function(){
						$('#divayuda').clearQueue();
						$('#divayuda').stop();
						$('#divayudacont').css('visibility','hidden');
						$('#divayudacont').css('displpay','none');				
				});
	$(document).on('scroll',function(){
						$('#divayuda').clearQueue();
						$('#divayuda').stop();
						$('#divayudacont').css('visibility','hidden');
						$('#divayudacont').css('displpay','none');				
				});

	$('#divayudacont').on('mouseover',function(){
						$('#divayudacont').css('visibility','hidden');
						$('#divayudacont').css('displpay','none');				
						$('#divayuda').clearQueue();
						$('#divayuda').stop();
				});


	$('.form-control , .boton-siguiente').each(function(){
								$(this).on('mouseover', function() {
															m = $(this).attr('ayuda');
															ayuda(m,1,$(this)[0].id);
														}
											);
	});
	$('.form-control , .boton-siguiente').each(function(){
								$(this).on('mouseout', function() {
															//m = '';
															ayuda(m,0);
														}
											);
	});


	$('.form-control , .boton-siguiente').each(function(){
								$(this).on('focus', function() {
															m = $(this).attr('ayuda');
															ayuda(m,1);
														}
											);
	});
	$('.form-control , .boton-siguiente').each(function(){
								$(this).on('blur', function() {
															//m = '';
															ayuda(m,0);
														}
											);
	});


	
