
        <div class='text-center text-white my-3 pb-2'>
            <h3 class="pt-5" style="text-shadow: 0px 3px 6px #0000004D;">¡Hola,  {{ ucfirst(Auth::user()->name) }}!</h3>
        </div>
        @php
        $usuario = DB::table('users')->where('email', '=', Illuminate\Support\Facades\Auth::user()->email)->first();
        $orig_user = App\User::find($usuario->id);
        $fr = $orig_user->Franquicia;
        $modo = session('modo_paqueteria');
        @endphp
        @if(($orig_user->Franquicia == 1 && $modo == 1) || is_null($fr))
        <div class='container text-center py-3'>  
            <div class="row">
                <div class='col text-center text-correo-semibold px-1 px-md-0 py-3'>
                    <a href="{{ url('/envioCla') }}" class='btn btn-correo-primary' style="width: 133px;">Nuevo envío</a>
                    <!-- <button type="submit" class='btn btn-correo-2 px-5 rounded-pill text-correo-1'>Nuevo envio</button> -->
                </div>
                <div class='col text-center px-1 px-md-0 py-3'>
                    <a href="{{url('mis-envios')}}" class='btn btn-correo-secondary' style="width: 133px;">Mis envíos</a>      
                    <!-- <button type="submit" class='btn  px-5 rounded-pill btn-ne-z text-correo-1'>Ir a mis envios</button> -->
                </div>
            </div>                      
        </div>
        @endif
        <hr class=" text-white">
        <div class='text-center  text-white my-3 pb-2'>
            <span class="gilroy-medium" style="font-size: 14px;">
                ¿No sos  {{ ucfirst(Auth::user()->name) }}?
                <a class="text-white" href="{{ route('logout') }}"
                onclick="event.preventDefault();
                            document.getElementById('logout-form').submit();">
                <!--i class="fa fa-btn fa-sign-out fa-fw"></i--> Cerrar sesión
                </a> 
            </span>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
            </form>
        </div>
