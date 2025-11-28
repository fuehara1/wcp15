<script type="text/javascript" src="{{ url('/css/bootstrap337/js/bootstrap.min.js') }}"></script>

<script src="{{ asset('js/app.js') }}"></script>

<script src="{{ asset('js/bootstrap-datepicker.min.js') }}"></script>

<script type="text/javascript" src="{{ url('/js/jquery.mask.js') }}"></script>

<script>
	$(document).ready(function(){

			$('#footer').css('margin-top', $('html').innerHeight()  + 'px' - parseInt( $('#footer').css('height') ))

});
</script>
<div style="clear:both; height:30px; width:100%;float:none;display:block;">
&nbsp;
</div>
<footer id="footer" class="clearfix" role="contentinfo" style="background: #4A4A4A;color: #FFF;padding: 2em 0; font-size:12px; line-height:1.5;">
		<div class="region region-footer" style="margin:0 auto; width:75%">
			<div class="region-inner clearfix">
				<div id="block-block-2" class="block block-block no-title odd first last block-count-15 block-region-footer block-2">
					<div class="block-inner clearfix">  
					  
						<div class="block-content  ***content  ">
							
							<div class="divcolfooter" style="margin: 10px 0;padding: 0;width: 100%;" cellspacing="1" cellpadding="1" border="0">
								<!--tbody><tr-->
								<div >
									<p><strong><a href="{{ url('/login') }}">INGRESAR</a></strong></p>

								   </div>
									<div>
										<p><strong><a href="{{ url('/register') }}">REGISTRATE</a></strong></p>
									</div>
									<div>
										<p><strong><a href="{{ url('/faqs') }}">FAQs</a></strong></p>
									</div>
									<div>
										<p><strong>REDES SOCIALES</strong></p>
										<p><a href="https://www.facebook.com/CorreoOficialSA/" target="_blank"  ><img alt="" src="{{ url('/') }}/img/fb.png"  class="imgrs" width="30" height="30"></a>
										<a href="https://twitter.com/CorreoOficialSA" target="_blank"><img alt=""  class="imgrs"  src="{{ url('/') }}/img/twitter.png" width="30" height="30"></a>
										<a href="https://www.instagram.com/correooficialsa" target="_blank"><img alt="" src="{{ url('/') }}/img/instagram.png" width="30" height="30" class="imgrs"></a></p>
										<a href="https://www.youtube.com/c/CorreoOficialSA" target="_blank"><img alt="" src="{{ url('/') }}/img/youtube.png" width="30" height="30" class="imgrs"></a>
										<a href="https://www.linkedin.com/company/correo-argentino/" target="_blank"><img alt="" src="{{ url('/') }}/img/linkedin.png" width="30" height="30" class="imgrs"></a>
										<a href="https://www.tiktok.com/@correooficialsa" target="_blank"><img alt="" src="{{ url('/') }}/img/tik-tok2.png" width="30" height="30" class="imgrs"></a></p>

									</div>
									<div style="text-align:center; ">
										<p><strong>CONTACTO</strong></p>
										<p><span style="white-space:nowrap;">Capital /GBA: (011) 4891 9191</span><br>
											<span style="white-space:nowrap; padding-left:7px;">Interior: 0810 - 777 - 7787</span>
										</p>
										<p><a href="{{ route('terminosycondiciones') }}">TÉRMINOS Y CONDICIONES</a></p>
										<p><a href="https://www.correoargentino.com.ar/">WEB INSTITUCIONAL</a></p>
									</div>
							<!--/tr></tbody-->
							</div>
							<div style="clear:both;">
								<p class="rtecenter">
									<a href="http://www.jus.gob.ar/datos-personales.aspx" target="_blank">
										@if( env('APP_ENV') == 'local')	
											<img alt="" src="{{ asset('sites2/default/files/pdp-logo.jpg') }}" style="width:85px;">
										@else
											<img alt="" src="https://www.correoargentino.com.ar/sites/default/files/pdp-logo.jpg" style="width:85px;">
										@endif
									</a>
									&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;
									<a href="https://www.presidencia.gov.ar/" target="_blank">
										@if( env('APP_ENV') == 'local')	
											<img alt="" src="{{ asset('sites/default/files/logo-presidencia_0.png') }}" style="width:191px;">
										@else
											<img alt="" src="https://www.correoargentino.com.ar/sites/default/files/logo-presidencia_0.png" style="width:191px;">
										@endif

									</a>
								</p>
								<p class="rtecenter">Correo Oficial de la República Argentina -&nbsp;<?php echo date('Y'); ?> -&nbsp;Todos los derechos reservados &nbsp;| &nbsp;
									<a href="mailto:webmaster@correoargentino.com.ar">
										Webmaster
									</a>
								</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>             
  </footer>

<!--div class="footer divFooter">
    <div class="container cfooter"><p class="pFooter" >&copy; <?php echo date("Y"); ?> Correo Argentino - Todos los derechos reservados - <a href="terminosycondiciones" class="aTermCond aFooter" target="_blank" >T&eacute;rminos y Condiciones</a></p></div>
</div-->
