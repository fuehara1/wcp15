<?php
    /**********si no tiene datos fact entonces es usuario recientemnte registrado x lo que no muestra el resto de los accesos para forzar a que cargue datos adic.***********************/
    $tienedatos = \App\Http\Controllers\datosAdicController::tieneDatos();
    $esPadre = \App\Http\Controllers\comunesController::esUsuarioPadreSt();
    use \App\Http\Controllers\comunesController;
    $objCom = new comunesController();
    $re_padrews = $objCom->devolverPadreWS();
    $cpa_y_normalizacion = \App\Http\Controllers\ParametroController::getParametro('CPA_Y_NORMALIZACION');
?>
<ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-3 small">
    @permission('edit_user')
        <li>
            <a class="dropdown-item my-1" href="{{ url('/admin/user') }}"> Mi Perfil</a>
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
                <a class="dropdown-item  my-1" href="{{ url('/addsubuser') }}"> Agregar Usuarios</a>
            </li>
        <?php
        }
        ?>
    @endpermission
    <li>
        <a class="dropdown-item my-1" href="{{ url('/admin/user/c') }}"> Mis Promociones</a>
    </li>			
    @permission('estadisticas')
    <li id="liestadisticaslink">
        <a class="dropdown-item my-1" href="{{ url('/estadisticas') }}" class="altolinea-30" > Estadísticas</a>
    </li>
    @endpermission
    @permission('reclamos')
    <li>
        <a class="dropdown-item my-1" href="{{ url('/reclamosform') }}" > Ingresar Reclamos</a>
    </li>
    @endpermission
    @permission('auditoria')
    <li>
        <a class="dropdown-item my-1" href="{{ url('/qaudit') }}"> Auditor&iacute;a</a>
    </li>
    @endpermission
    @permission('adminpermisos')
    <li>
        <a class="dropdown-item my-1" href="{{ url('/adminpermisos') }}"> Administrar Permisos</a>								
    </li>
    @endpermission
    @permission('adminroles')
    <li>
        <a class="dropdown-item my-1" href="{{ url('/adminroles') }}"> Administrar Roles</a>								
    </li>
    @endpermission
    @permission('listado_pagos_decidir')
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item my-1" href="#" style="background:#152663;color:white;"><b>Pagos</b></a></li> 								<!-- add kb-15x --> 
    <li>
        <a class="dropdown-item my-1" href="{{ url('/admin/mercadopago/consulta') }}">- MercadoPago<span class="fa arrow"></span></a>
    </li>				
    @endpermission	
    @permission('listado_pagos_decidir')
    <li><hr class="dropdown-divider"></li>
    <li>
        <a class="dropdown-item my-1" href="{{ url('/admin/spsdecidir/consulta') }}">- Decidir<span class="fa arrow"></span></a>
    </li>				
    @endpermission
    @permission('listado_pagos_decidir')
    <li><hr class="dropdown-divider"></li>																					<!-- add kb-15x --> 
    <li>																										<!-- add kb-15x --> 
        <a class="dropdown-item my-1" href="{{ url('/admin/cuentacorriente/consulta') }}">- Cta. Cte.<span class="fa arrow"></span></a>	<!-- add kb-15x --> 
    </li>																										<!-- add kb-15x --> 			
    @endpermission								
    @permission('listado_pedidos')
    <li><hr class="dropdown-divider"></li> 																					<!-- add kb-154 --> 
    <li><a class="dropdown-item my-1" href="#" style="background:#152663;color:white;"><b>Reportes</b></a></li> 							<!-- add kb-154 --> 
    <!-- <li><a class="dropdown-item my-1" href="{{ url('/admin/listadocomprobantes') }}">- Comprobantes<span class="fa arrow"></span></a></li>	add kb-15x - change ruta kb-161 							 -->
    <li><hr class="dropdown-divider"></li> 																					<!-- add kb-15x --> 							
    <li>
        <a class="dropdown-item my-1" href="{{ url('/admin/pedidos/consulta') }}">- Facturación<span class="fa arrow"></span></a>
    </li>	
    <li><hr class="dropdown-divider"></li> 																					<!-- add kb-15x --> 							
    <li>
        <a class="dropdown-item my-1" href="{{ url('/admin/envios/consulta') }}">- Productos Facturados<span class="fa arrow"></span></a>
    </li>	
    <li><hr class="dropdown-divider"></li> 
    <!-- add kb-154 --> 
    <li><a class="dropdown-item my-1" href="{{ url('/admin/pedidos/movimientos') }}">- Movimientos<span class="fa arrow"></span></a></li>	<!-- add kb-154 --> 
    <li><hr class="dropdown-divider"></li> 																					<!-- add kb-15x --> 
    <li><a class="dropdown-item my-1" href="{{ url('/admin/mercadopago/dif') }}">- Diferencias MP<span class="fa arrow"></span></a></li>	<!-- add kb-15x --> 							
    <li><hr style="margin:0px;padding:1px;background:#152663;color:#152663;" /></li>							<!-- add kb-154 --> 
    @endpermission						
    @permission('settings')
    <li><hr class="dropdown-divider"></li>
    <li>
        <a class="dropdown-item my-1" href="{{ url('/admin/configuraciones') }}"> Configuraciones<span class="fa arrow"></span></a>
    </li>
    <li>
        <a class="dropdown-item my-1" href="{{ url('/admin/version') }}"> Versión<span class="fa arrow"></span></a>
    </li>						
    @endpermission	
    <li><hr class="dropdown-divider"></li>
    <li>
        <a class='dropdown-item my-1' href="{{ route('logout') }}"
            onclick="event.preventDefault();
                    document.getElementById('logout-form').submit();">
        <!--i class="fa fa-btn fa-sign-out fa-fw"></i--> Cerrar sesión
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            {{ csrf_field() }}
        </form>
    </li>	
</ul>
