{{-- /******************************************************************************/
DOCUMENTACION: https://dev.emarsys.com/docs/web-extend/1bf36e101d6be-what-is-web-extend-data-collection
/******************************************************************************/

//Este es el encabezado, debe ir solo una vez.  --}}
<script type="text/javascript">
var ScarabQueue = ScarabQueue || [];
(function(id) {
  if (document.getElementById(id)) return;
  var js = document.createElement('script'); js.id = id;
  js.src = '//cdn.scarabresearch.com/js/101553EADBC16227/scarab-v2.js';
  var fs = document.getElementsByTagName('script')[0];
  fs.parentNode.insertBefore(js, fs);
})('scarab-js-api');

//console.log(ScarabQueue)
</script>

{{-- /******************************************************************************/
//Por cada nueva operación, utilizo el objeto creado (lo lleno y lo envío)
//Los resultados pueden servisots en el siguiente panel:
//https://suite57.emarsys.net/bootstrap.php?session_id=bd58qkGaRUQo68657169&r=service&service=data_onboarding
//Menú  - Management - Predict Data Sources - Web behavior - Live Events
/******************************************************************************/ --}}
<script>
  // ScarabQueue.push(['setEmail', 'visitor@test-mail.com']); //es el mail del usuario
  // ScarabQueue.push(['cart', []]);

  // Passing on order details. The price values passed on here serve as the basis of our revenue and revenue contribution reports.
  // ScarabQueue.push(['purchase', {
  //     orderId: '231213',
  //     items: [
  //       {item: 'material_SAP', price: 19.9, quantity: 1},
  //       {item: 'item_2', price: 29.7, quantity: 1}
  //     ]
  // }]);

  // ScarabQueue.push(['tag','register', {
  //   email: 'visitor@mail.com',
  //   sap_id: 'ID_123',
  //   nombre: 'Visitor 1',
  //   apellido: 'Apellido visitor',
  // }]);

  // // Firing the ScarabQueue. Should be the last call on the page, called only once.
  // ScarabQueue.push(['go']);
</script>


{{-- <form action="{{route('emarsysDatos') }}" method="post">
  
  <label for="">Nombre</label>
  <input type="text" name="nombre" id="nombre"> <br>

  <label for="">Apellido</label>
  <input type="text" name="apellido" id="apellido"><br>

  <label for="">email</label>
  <input type="text" name="email" id="email"><br>

  <input type="submit" value="Guardar">
</form>

@if (isset($respuesta))
  <p>{{$respuesta}}</p>
@endif --}}