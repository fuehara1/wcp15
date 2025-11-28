<form id="selloDigitalForm" method="POST" action="{{route('sello_digital.getSello')}}">
  <input type="hidden" id="CLI_FAP" name="CLI_FAP" value="62426" />
  <input type="hidden" id="VEN_CODIGO" name="VEN_CODIGO" value="16276" />
  <input type="hidden" id="TN" name="TN" value="HC857409046AR" />
  <input type="hidden" id="tipo" name="tipo" value="SELLO_DIGITAL" />
  <input type="hidden" id="salida" name="salida" value="I" />
  <input type="hidden" id="controlador" name="controlador" value="ctrlImpresionRotuloPdf" />
  <input type="hidden" id="accion" name="accion" value="imprimir" />
  <input type="hidden" id="id_pdf" name="id_pdf" value="" />
  <input type="hidden" id="VALIDA_TN" name="VALIDA_TN" value="N" />
  <input type="hidden" id="CLI_CODIGO" name="CLI_CODIGO" value="62426" />
  
  <input type="submit" id="selloDigitalButton" />
</form>
