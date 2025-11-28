<style>
  .menu-icon {
    width: 24px;
    /* Ancho de los iconos */
    height: 24px;
    /* Altura de los iconos */
    /* margin-left: 1rem; */
  }
  .ancho-item-menu{
    width: 61px;
  }
  </style>
  @php
  $usuario = DB::table('users')->where('email', '=', Illuminate\Support\Facades\Auth::user()->email)->first();
  $orig_user = App\User::find($usuario->id);
  // echo $orig_user->Franquicia;
  $CLIENTES_HABILITADOS_FULFILLMENT = \App\Http\Controllers\ParametroController::getParametro('CLIENTES_HABILITADOS_FULFILLMENT');
    $clientesHabilitadosFF = isset($CLIENTES_HABILITADOS_FULFILLMENT) ? explode(";", $CLIENTES_HABILITADOS_FULFILLMENT) : null;
    $objCom = new \App\Http\Controllers\comunesController();
    $usuarioId = $objCom->getPadreId();
    $nroCliente = $objCom->getClienteNro($usuarioId);
  @endphp
  @php
  $fr = $orig_user->Franquicia;
  $modo = session('modo_paqueteria');
  @endphp

<div class="d-none d-md-flex flex-column flex-shrink-0" style="width: 4.5rem; width: 61px; margin-right: unset; position: fixed; left: 0; height:100%; background-color:#eeeeee;">
    <ul class="nav nav-pills nav-flush flex-column mb-auto text-center">
      <li class="nav-item ancho-item-menu">
        <a href="{{ url('/message-home') }}"
          class="nav-link py-3 text-correo-1"
          aria-current="page" title="Panel"
          data-bs-toggle="tooltip" data-bs-placement="right"
          data-bs-original-title="Home">
          <span><img class="me-2" src="{{ asset('/mcr/img/home.png') }}" alt="Panel"></span>
        </a>
      </li>
      @if(($orig_user->Franquicia == 1 && session('modo_paqueteria') == 1) || is_null($fr))
        <li class="ancho-item-menu">
          <a href="{{ url('/mis-envios')}}" class="nav-link py-3 text-correo-1" title="Mis Envios - Pendientes" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Dashboard">
            <span><img class="ms-1 me-2" src="{{ asset('/mcr/img/caja.png') }}" alt="Mis Envios - Pendientes"></span>
          </a>
        </li>
      @endif
      @if(($orig_user->Franquicia == 1 && session('modo_paqueteria') == 1) || is_null($fr))
        <li class="ancho-item-menu">
          <a href="{{ url('/oficiosjudiciales') }}" class="nav-link py-3 text-correo-1" title="Servicios - Oficios judiciales" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Orders">
            <span><img class="ms-1 me-2" src="{{ asset('/mcr/img/servicios.png') }}" alt="Servicios - Oficios judiciales"></span>
          </a>
        </li>
      @endif
      @permission('user_saldo_movimientos')
      @if($orig_user->Franquicia !== 0 )
        <li class="ancho-item-menu">
          <a href="{{ url('/listadocomprobantes') }}" class="nav-link py-3 text-correo-1" title="Mi Saldo - Movimientos saldo" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Products">
            <span><img class="me-2" src="{{ asset('/mcr/img/moneda.png') }}" alt="Mi Saldo - Movimientos saldo"></span>
          </a>
        </li>
      @endif
      @endpermission
       <?php /* menu cta. cte. kb-144 */ ?>
        <?php //if ( session("usuario_cuentacorriente_tiene", false) ) { ?>
      <!--
      @permission('user_saldo_movimientos')
      <li>
        <a href="#" class="nav-link py-3 text-correo-1" title="" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Products">
          <span><i class="bi bi-credit-card"></i></span>
        </a>
      </li>
      @endpermission -->
      <?php // } /* end menu cta. cte. kb-144 */ ?>
      @if(($orig_user->Franquicia == 1 && session('modo_paqueteria') == 1) || is_null($fr))
          <li class="ancho-item-menu">
            <a href="{{url('/primeros-pasos')}}" class="nav-link py-3 ps-2 ms-1 text-correo-1" title="Integraciones" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Customers">
              <span><img class="me-2 " src="{{ asset('/mcr/img/enchufe.png') }}" alt="Integraciones"></span>
            </a>
          </li>
          @if(isset($CLIENTES_HABILITADOS_FULFILLMENT) && $orig_user->Franquicia !== 0 && ($CLIENTES_HABILITADOS_FULFILLMENT == '' || in_array($nroCliente, $clientesHabilitadosFF)))
            <li class="ancho-item-menu">
              <a href="{{url('/fulfillment/sku-alta/1')}}" class="nav-link py-3 ps-2 ms-1 text-correo-1" title="Fulfillment" data-bs-toggle="tooltip" data-bs-placement="right">
                <span><img class="me-2 " src="{{ asset('/mcr/img/trolley.png') }}" alt="Fulfillment"></span>
              </a>
            </li>
          @endif
      @endif
      @if(!is_null($fr))
        <li class="nav-item ancho-item-menu">
          <a href="{{ url('/franquicias') }}"
            class="nav-link py-3 text-correo-1"
            title="Punto Correo" data-bs-toggle="tooltip" data-bs-placement="right"
            data-bs-original-title="Customers">
            <span><img src="{{ asset('/mcr/img/Franquicia.png') }}" alt="Punto Correo"></span>
          </a>
        </li>
      @endif
      <!-- elementos navbar -->
      <li class="d-lg-none nav-item ancho-item-menu">
        <a href="{{ url('/admin/user') }}" class="nav-link py-3 text-correo-1" title="Mi perfil" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Customers">
          <span><img class="ms-1 me-2 " src="{{ asset('/mcr/img/persona.png') }}" alt="Mi perfil"></span>
        </a>
      </li>
      @if(($orig_user->Franquicia == 1 && session('modo_paqueteria') == 1) || is_null($fr))
        <li class="d-lg-none nav-item ancho-item-menu">
          <a href="{{ url('/envioCla') }}" class="nav-link py-3 text-correo-1" title="Nuevo envío" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Customers">
            <span><img class="ms-1 me-2 " src="{{ asset('/mcr/img/add.png') }}" alt="Nuevo envío"></span>
          </a>
        </li>
      @endif

    </ul>
</div>  
