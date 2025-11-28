<?php
      /**********si no tiene datos fact entonces es usuario recientemnte registrado x lo que no muestra el resto de los accesos para forzar a que cargue datos adic.***********************/
    $tienedatos = \App\Http\Controllers\datosAdicController::tieneDatos();
    $esPadre = \App\Http\Controllers\comunesController::esUsuarioPadreSt();
    use \App\Http\Controllers\comunesController;
    $objCom = new comunesController();
    $re_padrews = $objCom->devolverPadreWS();
    $cpa_y_normalizacion = \App\Http\Controllers\ParametroController::getParametro('CPA_Y_NORMALIZACION');
    $orig_user = App\User::find($usuario->id);
?>
<ul id="ul-menu-usuario" class="dropdown-menu mt-1" role="menu" style="left: auto;right: 0;">
    @permission('edit_user')
        <li>
            <a class="dropdown-item" href="{{ url('/admin/user') }}"> Mi Perfil</a>
        </li>
    @endpermission
    @permission('datosadicionales')
        <?php
        // if (($esPadre) && ($re_padrews->extradata->tipoDocumento == "80")){
        ?>
        {{-- <li>
            <a class="dropdown-item" href="#" onclick="validarDatosAfip();">Actualizar Datos Impositivos</a>
        </li> --}}
        <?php
        // }
        ?>
    @endpermission
    @permission('edit_user')
        <?php
        if ($esPadre){
        ?>
            <li>
                <a class="dropdown-item" href="{{ url('/addsubuser') }}"> Agregar Usuarios</a>
            </li>
        <?php
        }
        ?>
    @endpermission
    <li>
        <a class="dropdown-item" href="{{ url('/admin/user/c') }}"> Mis Promociones</a>
    </li>			
    @permission('estadisticas')
    <li id="liestadisticaslink">
        <a class="dropdown-item" href="{{ url('/estadisticas') }}" class="altolinea-30" > Estadísticas</a>
    </li>
    @endpermission
    @permission('reclamos')
    <li>
        <a class="dropdown-item" href="{{ url('/reclamosform') }}" > Ingresar Reclamos</a>
    </li>
    @endpermission
    {{-- @if($orig_user->Franquicia === 1 )
        @if(session('modo_paqueteria') == 0)
            <li>
                <a class="dropdown-item btn-toggle-franquicia" href="#">Ir a logística</a>
            </li>
        @elseif(session('modo_paqueteria') == 1)
            <li>
                <a class="dropdown-item btn-toggle-franquicia" href="#">Ir a franquicias</a>
            </li>
        @endif
    @endif --}}
    @permission('auditoria')
    <li>
        <a class="dropdown-item" href="{{ url('/qaudit') }}"> Auditor&iacute;a</a>
    </li>
    @endpermission
    @permission('adminpermisos')
    <li>
        <a class="dropdown-item" href="{{ url('/adminpermisos') }}"> Administrar Permisos</a>								
    </li>
    @endpermission
    @permission('adminroles')
    <li>
        <a class="dropdown-item" href="{{ url('/adminroles') }}"> Administrar Roles</a>								
    </li>
    @endpermission
    @permission('listado_pagos_decidir')
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item" href="#" style="background:#152663;color:white;"><b>Pagos</b></a></li> 								<!-- add kb-15x --> 
    <li>
        <a class="dropdown-item" href="{{ url('/admin/mercadopago/consulta') }}">- MercadoPago<span class="fa arrow"></span></a>
    </li>				
    @endpermission	
    @permission('listado_pagos_decidir')
    <li><hr class="dropdown-divider"></li>
    <li>
        <a class="dropdown-item" href="{{ url('/admin/spsdecidir/consulta') }}">- Decidir<span class="fa arrow"></span></a>
    </li>				
    @endpermission
    @permission('listado_pagos_decidir')
    <li><hr class="dropdown-divider"></li>																					<!-- add kb-15x --> 
    <li>																										<!-- add kb-15x --> 
        <a class="dropdown-item" href="{{ url('/admin/cuentacorriente/consulta') }}">- Cta. Cte.<span class="fa arrow"></span></a>	<!-- add kb-15x --> 
    </li>																										<!-- add kb-15x --> 			
    @endpermission								
    @permission('listado_pedidos')
    <li><hr class="dropdown-divider"></li> 																					<!-- add kb-154 --> 
    <li><a class="dropdown-item" href="#" style="background:#152663;color:white;"><b>Reportes</b></a></li> 							<!-- add kb-154 --> 
    <li><a class="dropdown-item" href="{{ url('/admin/listadocomprobantes') }}">- Comprobantes<span class="fa arrow"></span></a></li>	<!-- add kb-15x - change ruta kb-161 --> 							
    <li><hr class="dropdown-divider"></li> 																					<!-- add kb-15x --> 							
    <li>
        <a class="dropdown-item" href="{{ url('/admin/pedidos/consulta') }}">- Facturación<span class="fa arrow"></span></a>
    </li>	
    <li><hr class="dropdown-divider"></li> 																					<!-- add kb-15x --> 							
    <li>
        <a class="dropdown-item" href="{{ url('/admin/envios/consulta') }}">- Productos Facturados<span class="fa arrow"></span></a>
    </li>	
    <li><hr class="dropdown-divider"></li> 
    <!-- add kb-154 --> 
    <li><a class="dropdown-item" href="{{ url('/admin/pedidos/movimientos') }}">- Movimientos<span class="fa arrow"></span></a></li>	<!-- add kb-154 --> 
    <li><hr class="dropdown-divider"></li> 																					<!-- add kb-15x --> 
    <li><a class="dropdown-item" href="{{ url('/admin/mercadopago/dif') }}">- Diferencias MP<span class="fa arrow"></span></a></li>	<!-- add kb-15x --> 														<!-- add kb-154 --> 
    @endpermission						
    @permission('settings')
    <li><hr class="dropdown-divider"></li>
    <li>
        <a class="dropdown-item" href="{{ url('/admin/configuraciones') }}"> Configuraciones<span class="fa arrow"></span></a>
    </li>
    <li>
        <a class="dropdown-item" href="{{ url('/admin/version') }}"> Versión<span class="fa arrow"></span></a>
    </li>						
    @endpermission
    @permission('controltotal')
    <li><hr class="dropdown-divider"></li>
    <li>
        <a class="dropdown-item" href="{{ url('/admin/franquicias') }}">- Administrar Franquicias<span class="fa arrow"></span></a>
    </li>				
    @endpermission
    @permission('admincuit')
    <li>
        <a class="dropdown-item" href="{{ url('/admin/cuit') }}">- Administrar CUIT<span class="fa arrow"></span></a>
    </li>
    @endpermission
    <li><hr class="dropdown-divider"></li>
    <li>
        <a class='dropdown-item' href="{{ route('logout') }}"
            onclick="event.preventDefault();
                    document.getElementById('logout-form').submit();">
        <!--i class="fa fa-btn fa-sign-out fa-fw"></i--> Cerrar sesión
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            {{ csrf_field() }}
        </form>
    </li>	
</ul>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const botones = document.querySelectorAll('.btn-toggle-franquicia');

        botones.forEach(boton => {
            boton.addEventListener('click', function (e) {
                e.preventDefault();

                fetch("{{ url('/franquicias/toggle') }}", {
                    method: "POST",
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({})
                })
                .then(res => res.json())
                .then(data => {
                    if (data.redirect_to) {
                        window.location.replace(data.redirect_to);
                    }
                })
                .catch(err => console.error('Error al hacer toggle:', err));
            });
        });
    });
</script>
