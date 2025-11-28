<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
    <meta content="text/html; charset=UTF-8" http-equiv="content-type">
    <style type="text/css">
#containerM1 {
  background-repeat: no-repeat;
  margin-top: 0px;
  margin-right: auto;
  margin-bottom: 0px;
  margin-left: auto;
  width: 671px;
}
#contenedor {
  text-align: center;
}
body {
  font-family: "Arial", "Helvetica", "sans-serif";
}
div {}
.V20180528{}
</style>
    <title>[SUBJECT]</title>

  </head>
  <body>
    <div id="contenedor" style="  text-align: center; font-family: 'Arial', 'Helvetica', 'sans-serif';">
      <div id="containerM1" style="background-repeat: no-repeat;  margin-top: 0px;  margin-right: auto;  margin-bottom: 0px;  margin-left: auto;  width: 671px;text-align: center; height: 620px; ">
        <div style="text-align: left; background-color: #ffcf17; height: 67px; border: #ffcf17; border-style: solid;"> <!-- kb-155 -->
          <img style="width: 115px; height: 30px; margin-left: 11px; margin-top: 19px;"  alt="" src="{{ url('/img/logo-correo-argentino-email.png?v2') }}  "></div>
        <div style="text-align: center; margin-top: 62px; color: #254888; font-size: 44px;">¡Hola
          {{ $user->name }}&nbsp;{{ $user->lastname }}!</div>
        <div style="margin-top: 7px; font-size: 18px; color: #555555;font-family: 'Arial', 'Helvetica', 'sans-serif';">Activá tu
          usuario haciendo <a style="color: #2f69a9;" href="{{  $link  }}">click aquí.</a>
          
          <br><br><br>
          
          
			<span style="font-size:0.7em">O copiá y pegá la siguiente dirección web en tu navegador: </span>
			<span style="font-size: 0.7em; font-weight: bold; color: #2f69a9;">{{  $link  }}</span>          
          
          </div>
          
          
          
          
        <div style="font-family: 'Arial', 'Helvetica', 'sans-serif';margin-top: 22px; font-size: 18px; font-weight: bold; color: #555555;">Estás
          a un paso de llegar más lejos.</div>
        <div style="margin-top: 71px;"><img alt="" src="{{ url('/img/ilustracionmail.jpeg') }}"></div>
        <br>
      </div>
    </div>
  </body>
</html>
