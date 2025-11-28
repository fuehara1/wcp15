@include('templates.header')
<script type="text/javascript" src="{{ url('/backend/js/frontend.js') }}"></script>
<body id="app-layout">
	@include('templates.google_GTM_body') 
    <div id="wrapper">
        <nav class="navbar navbar-default navbar-static-top *topbackimagen" style="border-top: solid 4px #152663;/*border-bottom: solid 4px #165394;*/background: #ffcf17; padding-bottom:4px;"> <?php /* kb-155 */ ?>

            @include('templates.nav_header')

            
        </nav>
    

	
    </div>
      <div id="page-wrapper"  class="fondo-2" style="min-height: 340px;margin-left:0px;">
                @yield('content')
      </div>
    @include('templates.footer') 
</body>
</html>
