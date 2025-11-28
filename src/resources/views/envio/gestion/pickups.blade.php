<!-- Current Pickups -->
<div class="panel panel-default">
    <div class="panel-heading">
      <h4 class="tituloPickup">
         Pickup
      </h4>
    </div>
    <div class="panel-body">
      <div class="table-responsive" id="contenedor_tabla_pickup" style="max-height: 375px; overflow: auto;">

         <table class="table table-hover mcr-table table-responsive">
            <thead class="text-center align-middle"> 
               <th class="table-header">N° Oferta</th>
               <th class="table-header">Estado</th>
               <th class="table-header">Fecha Próxima</th>
               <th class="table-header">Precio</th>
               <th class="table-header">&nbsp;</th>
               
            </thead>
            <tbody>
               @if( isset($pickups) )
               @if(count($pickups) > 0)
               <input type="hidden" id="flag" name="flag" value="{{ count($pickups) }}">
               @endif
               @foreach ($pickups as $pickup)
               <tr class="subtituloPickup">
                  <td class="table-text text-center">
                     <div>{{ $pickup->numero_oferta }}</div>
                  </td>
                  <td class="table-text text-center">
                     <div>{{ $pickup->ESTADO }}</div>
                  </td>
                  <td class="table-text text-center">
                     <div>{{ $pickup->fechaProximoPickup }}</div>
                  </td>
                  <td class="table-text text-center">
                     <div>$ {{ number_format((float)$pickup->montoPickUP, 2, ',', '') }}</div>
                  </td>
                  <td class="id-envio">
                     <div class="row m-0">
                        @if($pickup->ESTADO == 'Cancelado')
                        <button class="btn btn-link" style="float:left;" type="button" alt="Borrar" title="Borrar" disabled>
                           <i class="fa fa-btn fa-trash"></i>
                        </button>
                        @else
                        <button style="float:left;" type="button" onclick="cancelar_pickup( '{{ $pickup->id_pedido }}', '{{ $pickup->cliente }}', '{{ $pickup->numero_oferta }}', '{{ substr($pickup->fechaProximoPickup,0,10) }}', '{{ $pickup->materialSAPPickUp }}' );" class="btn btn-gris btn-xs" alt="Borrar" title="Borrar">
                           <i class="fa fa-btn fa-trash" style="color:#BEBEBE; font-size:17px;"></i>
                        </button>
                        @endif
                     </div>
      </div>
      </td>
      </tr>
      @endforeach
      @endif
      </tbody>
      </table>

      </div>
    </div>
</div>
<script>
   $(document).ready(function() {
      if (!$('#flag').length) {
         $('#fCla').addClass('container');
         $('#fCla').addClass('fixed-bottom');
      }
   });
</script>


{{-- $pickups:1 [▼
  0 => {#641 ▼
    +"cliente": "0000550137"
    +"numero_oferta": "000000011111"
    +"id_pedido": 19000
    +"fechaProximoPickup": "2021-11-10"
    +"montoPickUP": "1000"
    +"materialSAPPickUp": "prueba"
    +"ESTADO": null
  }
] --}}