@include('templates.header')
<script type="text/javascript" src="{{ url('/backend/js/frontend.js') }}"></script>
<body id="app-layout">
@include('templates.google_GTM_body') 
@include('svgs')
	
    <div id="wrapper">
        <nav class="navbar navbar-default navbar-static-top *topbackimagen" style="border-top: solid 4px #152663;/*border-bottom: solid 4px #165394;*/ background: #ffcf17; padding-bottom:4px;" >  <?php /* kb-155 */ ?>

            @include('templates.nav_header')
            
        </nav>

    </div>
      <div id="page-wrapper" class="fondo-2">
                @yield('content')
      </div>

    @include('templates.footer')
    @include('chatbot')
</body>
</html>
<?php 
    $var = "";

    if (!empty(session("popupup"))){
        $pickpus = session("popupup");

        foreach ($pickpus as $p ) {
            $fecha_user = new \Carbon\Carbon(Auth::user()['attributes']['created_at']);             
            
            $var = $p->Fec_Inicio;
            $var2 = substr($var,0,11);
            $var_nueva = new \Carbon\Carbon($var2);  

            if($fecha_user <= $var_nueva) break;
            
        }
    }    
?>

<script type="text/javascript">
    const pick ="<?php echo $var; ?>";
    fecha_user = "<? echo Auth::user()['attributes']['created_at'];?>";
    if(pick != ""){        
        if (fecha_user <= pick) {
            var url = "{{url('/')}}/message-home";         
            $(location).attr('href', url);
        }      
    }

</script>