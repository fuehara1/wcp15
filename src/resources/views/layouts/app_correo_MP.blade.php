@include('templates.header')
<script type="text/javascript" src="{{ url('/backend/js/frontend.js') }}"></script>
<body id="app-layout">
@include('templates.google_GTM_body') 
@include('svgs')
	
    <div id="wrapper">
        <nav class="navbar navbar-default navbar-static-top *topbackimagen" style="border-top: solid 4px #152663;/*border-bottom: solid 4px #165394;*/ background: #ffcf17; padding-bottom:4px;" >  <?php /* kb-155 */ ?>
			<link rel="stylesheet" href="{{ url('/css/extras.css') }}" type="text/css" media="all" />
			<div class="region region-leaderboard" style="background: #152663; color: #FFF; text-align: right;padding: 0 0;border-bottom: solid 4px #FFF;"> <?php /* kb-155 */ ?>
				<div class="region-inner clearfix">
					<div id="block-block-1" class="block block-block no-title odd first last block-count-3 block-region-leaderboard block-1">
						<div class="block-inner clearfix">  
						</div>
					</div>
				</div>
			</div>  
			<div class="container" style="background: #ffcf17;width: 100%; height: 80px; margin-top: 10px;"> <?php /* kb-155 */ ?>
					<div class="navbar-header" style="min-height: 68px;">
						<!-- Collapsed Hamburger -->
						<a href="{{ route('inicio') }}" ><img  alt="" src="{{ url('/img/logo-correo-argentino-png.png?v2') }}" class="site-logo image-style-none imgLogoCorreo1" style="max-width: 100%;height: auto;border: 0; margin-top: 11px; margin-left: 18px;" width="180" height="48"></a>
					</div> 		
			</div>    
        </nav>
    </div>
      <div id="page-wrapper" class="fondo-2">
                @yield('content')
      </div>
    @include('templates.footer') 
</body>
</html>