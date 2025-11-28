<!--  register modal card  -->
<style>
    .tituloCrearCuenta{
        font-family: "Gilroy-Semibold";
        font-size: 22px;
    }
    .pasos{
        font-family: "Gilroy-Regular";
        font-size: 14px;
    }
    .bi-eye-fill::before{
        color: #6c757d;
    }
    .termCondiciones{
        font-family: "Gilroy-Medium";
        font-size: 13px;
    }
    .yaTieneCuenta{
        font-family: "Gilroy-Medium";
        font-size: 16px;
    }
    .subTituloRegistro{
         font-size: 15px;
    }
    .border-danger {
  border-color: #f03131 !important;
}
    .alert.alert-danger{
        background-color: #ffd0d0;
        border-color: #f03131;
        border: 0px;
    }
    #terms-error{
        margin-left: -24px;
        color:#58151c
    }
    .tituloPaso2{
        font-family: "Gilroy-Semibold";
        font-size: 22px;
    }
    .infoAfip{
        font-size: 14px;
    }
    .form-group.form-floating .form-control:focus,
.form-group.form-floating .form-select:focus {
    border: 1px solid #2196F3; /* Cambia el color del borde del input */
    box-shadow: none;
}

.form-group.form-floating .form-control:focus + .btn-addon-password,
.form-group.form-floating .form-select:focus + .btn-addon-password {
    border: 1px solid #2196F3; /* Cambia el color del borde del botón */
}
.form-group.form-floating .form-control:not(:placeholder-shown) + label,
  .form-group.form-floating .form-control.focused + label,
  .form-group.form-floating .form-control:focus + label,
  .form-group.form-floating .form-select:focus ~ label {
    background-image: linear-gradient(to bottom, #fafafa 55%, white 45%);
    }

    .form-floating > .form-select ~ label {
    background-image: linear-gradient(to bottom, #fafafa 55%, white 45%);
  
   }
</style>
<link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}">

<div class="modal fade rounded p-3" id="register-modal" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog" role="document" style="max-width: 580px;">
        <div class="modal-content" style="border-radius: 25px;min-height: 600px;background-color:#fafafa">
            <div class="modal-header justify-content-end border-0" style="padding-bottom:0px">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding-top: 0px; padding-bottom: 0px">
                <div class="container-fluid">
                    <div class="row">
                        <form role="form" id="form-step-1" method="POST" onsubmit="return false;">
                            {{ csrf_field() }}
                            <!--  register step-1  -->
                            <div class="card card-step-1 border-0  " style="background-color: #fafafa;">
                                <div class="card-body" style="padding-bottom: 0px;">
                                    <div class="card-title d-flex justify-content-between">
                                        <h5 class="tituloCrearCuenta">Creá tu Cuenta</h5>
                                        <span class="pasos">Paso 1 de 2</span>
                                    </div>
                                    <div class="row">
                                    </div>
                                    <!--  row nombre / apellido -->
                                    <div class="row  ">
                                        <div class="col-md-6 col-12 mb-2">
                                            <div class="form-group form-floating">
                                                <input id="name" type="text" class="form-control  " name="name" value="{{ old('name') }}" maxlength="30" required tabindex=1 placeholder="Nombre" data-validation="onlyLetters" data-checkfield="true">
                                                <label for="name" class="label-register">Nombre</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12 mb-2">
                                            <div class="form-group form-floating">
                                                <input id="lastname" type="text" class="form-control " name="lastname" value="{{ old('lastname') }}" maxlength="30" required tabindex=2 placeholder="Apellido" data-validation="onlyLetters" data-checkfield="true">
                                                <label for="lastname" class="label-register">Apellido</label>
                                            </div>
                                        </div>
                                    </div>
                                    <!--  row tipo / nro documento -->
                                    <div class="row ">
                                        <div class="col-md-4 col-12 mb-2">
                                            <div class="form-group form-floating">
                                                <select class="form-select " name="doc_type" name="doc_type" id="doc_type" data-checkfield="true">
                                                    <option value="" selected="selected">Seleccione</option>
                                                    @if(isset($tipoDocumentos))
                                                    @foreach ($tipoDocumentos as $tipo)
                                                    <option value="{{ $tipo->ID }}">{{ $tipo->DESCRIPCION }}</option>
                                                    @endforeach
                                                    @endif
                                                </select>
                                                <label for="doc_type" class="label-register">Tipo</label>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-12 mb-2">
                                            <div class="form-group form-floating">
                                                <input id="doc_number" type="text" class="form-control " name="doc_number" value="{{ old('doc_number') }}" maxlength="10" required tabindex=4 placeholder="Documento de identidad" data-validation="onlyNumbers" data-checkfield="true">
                                                <label for="doc_number" class="label-register">Documento de identidad</label>
                                            </div>
                                        </div>
                                    </div>
                                    <!--  row CUIT / Rubro  -->
                                    <div class="row ">
                                        <div class="col-md-6 col-12 mb-2">
                                            <div class="form-group form-floating">
                                                <input id="cuit_number" type="text" class="form-control " name="cuit_number" value="{{ old('cuit_number') }}" maxlength="11" tabindex=5 placeholder="CUIT" data-validation="onlyNumbers" data-checkfield="false">
                                                <!-- <small class="text-muted">CUIT requerido sólo para empresas.</small> -->
                                                <label for="cuit_number" style="z-index: 0;" class="label-register">CUIT <small style="font-size: 12px;">(requerido sólo para empresas)</small></label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12 mb-2">
                                            <div class="form-group form-floating">
                                                <select class="form-select" id="rubro" name="rubro" tabindex="6" data-checkfield="true" onchange="updateRubroDesc()">
                                                    <option value="" selected="selected">Seleccione</option>
                                                    @if(isset($rubros))
                                                    @foreach ($rubros as $rubro)
                                                    <option value="{{ $rubro['id'] }}" data-desc="{{ $rubro['descripcion'] }}">
                                                        {{ $rubro['descripcion'] }}
                                                    </option>
                                                    @endforeach
                                                    @endif
                                                </select>
                                                <label for="rubro" class="label-register">Rubro</label>
                                                <input type="hidden" id="rubro_desc" name="rubro_desc" value="">
                                            </div>
                                        </div>
                                    </div>
                                    <!--  row custom Rubro  -->
                                    <div class="row   d-none row-custom_rubro">
                                        <div class="col mb-2">
                                            <div class="form-group form-floating">
                                                <input id="custom_rubro" type="text" class="form-control " name="custom_rubro" value="{{ old('custom_rubro') }}" maxlength="30" tabindex=7 placeholder="Indicá el rubro de tu empresa" data-validation="onlyLetters" data-checkfield="false">
                                                <label for="custom_rubro" class="label-register">Indicá el rubro de tu empresa</label>
                                            </div>
                                        </div>
                                    </div>
                                    <!--  row celular  -->
                                    <div class="row  ">
                                        <div class="col mb-2">
                                            <div class="form-group form-floating">
                                                <input id="celular" type="text" class="form-control " name="celular" value="{{ old('celular') }}" pattern="[0-9]{1,10}$" maxlength="10" inputmode="numeric"   oninput="this.value=this.value.replace(/\D/g,'').slice(0,10)" required tabindex=8 placeholder="Celular" data-validation="onlyNumbers" data-checkfield="true">
                                                <label for="celular" class="label-register">Celular</label>
                                            </div>
                                        </div>
                                    </div>
                                    <!--  row email  -->
                                    <div class="row ">
                                        <div class="col mb-2">
                                            <div class="form-group form-floating">
                                                <input id="email" type="text" class="form-control " name="email" value="{{ old('email') }}" maxlength="190" required tabindex=9 placeholder="Correo electrónico" data-validation="onlyEmail" data-checkfield="true">
                                                <label for="email" class="label-register">Correo electrónico</label>
                                            </div>
                                        </div>
                                    </div>
                                    <!--  row password / password confirm  -->
                                    <div class="row ">
                                        <div class="col-md-6 col-12 mb-2">
                                            <div class="form-group form-floating input-group">
                                            <!-- <input style="z-index: 1;" id="password" type="password" class="form-control border-end-0 form-register passwordRegister " name="password" value="{{ old('password') }}" maxlength="20" required tabindex=10 placeholder="Contrase&ntilde;a" data-checkfield="true"> -->
                                            <input style="z-index: 1;" id="password_register" type="password" class="form-control border-end-0  passwordRegister password-field" name="password" value="{{ old('password') }}" maxlength="20" required tabindex=10 placeholder="Contrase&ntilde;a" data-checkfield="true">
                                                <label for="password" class="label-register">Contrase&ntilde;a</label>
                                                <button class="btn btn-outline-secondary btn-addon-password bi-eye-fill border-start-0" style="border-top-right-radius: var(--bs-border-radius);border-bottom-right-radius: var(--bs-border-radius);"type="button" id="password_button" onclick="ShowPassword('password_register')">
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12 mb-2">
                                            <div class="form-group form-floating input-group">
                                                <input style="z-index: 1;" id="password_confirm" type="password" class="form-control border-end-0 " name="password_confirm" value="{{ old('password_confirm') }}" maxlength="20" required tabindex=11 placeholder="Confirmar Contrase&ntilde;a" data-checkfield="true">
                                                <label for="password_confirm" class="label-register">Confirmar Contrase&ntilde;a</label>
                                                <button class="btn btn-outline-secondary btn-addon-password bi-eye-fill border-start-0" style="border-top-right-radius: var(--bs-border-radius);border-bottom-right-radius: var(--bs-border-radius);"type="button" id="password_confirm_button" onclick="ShowPassword('password_confirm')">
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <!--  row terms  -->
                                    <div class="row my-3">
                                        <div class="col">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="" id="terms" name="terms" required>
                                                <label class="form-check-label termCondiciones" for="terms" tabindex=12>
                                                    Aceptar
                                                    <a href="{{ route('terminosycondiciones') }}" target="_blank" style="color: #152663;">
                                                        t&eacute;rminos y condiciones
                                                    </a>
                                                </label>
                                                <div id="terms-error"  class="help-block d-none alert alert-danger">
                                                    <strong style="color:#58151c"></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--  row errors front  -->
                                    <div id="form-step-1-errors" class="d-none alert alert-danger">
                                    <!-- <small class="text-danger fw-semibold">* Campo obligatorio</small> -->
                                        <small class="" style="color:#58151c">* Campo obligatorio</small>
                                    </div>
                                    <!--  row errors back  -->
                                    <div id="form-step-1-errors-back" class="alert alert-danger d-none">
                                        <!-- <p style="white-space: pre-line;"></p> -->
                                        <p style="margin:0;"></p>
                                    </div>
                                    <!--  row btn  -->
                                    <div class="row my-3">
                                        <div class="col d-flex justify-content-center">
                                            <div class="form-group">
                                                <button id="btn-next-step" type="button" class="btn btn-correo-primary px-4 " tabindex=13>
                                                    Siguiente
                                                    <span class="loading-spinner spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <!--  row account  -->
                                    <div class="row border-top">
                                        <div class="col p-3 d-flex justify-content-center">
                                            <label for="login-link" class="yaTieneCuenta">
                                                ¿Ya tenés cuenta?
                                                <a href="{{ url('/') }}" target="_self" tabindex=14 style="color: #152663;">
                                                    Iniciar Sesión
                                                </a>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--  end register step-1  -->
                        </form>
                        <!--  register step-2-fisica  -->
                        <form role="form" id="form-step-2" method="POST" onsubmit="return false;">
                            {{ csrf_field() }}
                            <input type="hidden" name="stepType">
                            <div class="card card-step-2-fisica border-0    d-none" style="background-color: #fafafa;">
                                <div class="card-body">
                                    <div class="card-title d-flex justify-content-between">
                                        <h5 class="tituloPaso2">Creá tu Cuenta</h5>
                                        <span>Paso 2 de 2</span>
                                    </div>
                                    <div class="row mb-5 subTituloRegistro" style="margin-bottom:5rem">
                                        <span>Para finalizar, completá tu dirección.</span>
                                    </div>
                                    <!--  row provincia -->
                                    <div class="row mb-2 pt-4">
                                        <div class="col">
                                            <div class="form-group form-floating">
                                                <select class="form-select " name="provincia" id="provincia" tabindex=15 data-checkfield="true">
                                                    <option value="" selected="selected">Seleccione</option>
                                                    @if(isset($provincias))
                                                    @foreach ($provincias as $provincia)
                                                    <option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
                                                    @endforeach
                                                    @endif
                                                </select>
                                                <label for="provincia" class="label-register">Provincia</label>
                                            </div>
                                        </div>
                                    </div>
                                    <!--  row localidad  -->
                                    <div class="row mb-2 ">
                                        <div class="col">
                                            <div class="form-group form-floating">
                                                <select class="form-select " name="localidad" id="localidad" tabindex=16 data-checkfield="true">
                                                    <option value="" selected="selected">Seleccione</option>
                                                </select>
                                                <label for="localidad" class="label-register">Localidad</label>
                                            </div>
                                        </div>
                                    </div>
                                    <!--  row direccion  -->
                                    <div class="row mb-2 ">
                                        <div class="col">
                                            <div class="form-group form-floating">
                                                <input id="direccion" type="text" class="form-control " name="direccion" value="{{ old('direccion') }}" maxlength="50" tabindex=17 placeholder="Dirección" data-checkfield="true">
                                                <label for="direccion" class="label-register">Dirección</label>
                                            </div>
                                        </div>
                                    </div>
                                    <!--  row cp  -->
                                    <div class="row mb-2 ">
                                        <div class="col">
                                            <div class="form-group form-floating">
                                                <input id="cp" type="text" class="form-control " name="cp" value="{{ old('cp') }}" maxlength="4" required tabindex=18 placeholder="Código postal" data-validation="onlyNumbers" data-checkfield="true">
                                                <label for="cp" class="label-register">Código postal</label>
                                            </div>
                                        </div>
                                    </div>
                                    <!--  row errors front  -->
                                    <!-- <div id="form-step-2-fisica-errors" class="d-none">
                                        <small class="text-danger fw-semibold">* Campo obligatorio</small>
                                    </div> -->
                                    <div id="form-step-2-fisica-errors" class="d-none alert alert-danger">
                                    <!-- <small class="text-danger fw-semibold">* Campo obligatorio</small> -->
                                        <small class="" style="color:#58151c">* Campo obligatorio</small>
                                    </div>
                                    <!--  row errors back  -->
                                    <div id="form-step-2-fisica-errors-back" class="alert alert-danger d-none">
                                        <p style="white-space: pre-line;"></p>
                                    </div>
                                    <!--  row btn  -->
                                    <div class="row justify-content-between" style="margin-top: 7rem; margin-bottom: 1.5rem;">
                                        <div class="col-md-6 col-12 mb-4 text-center text-md-start">
                                            <div class="form-group">
                                                <button id="btn-prev-step-fisica" type="button" class="btn btn-prev-step btn-correo-tertiary" tabindex=19 style="border-bottom: 3px solid #FFCE00;">
                                                    Atrás
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12 mb-4 text-center text-md-end">
                                            <div class="form-group">
                                                <button id="btn-register-fisica" type="button" class="btn btn-correo-primary px-4 btn-register" tabindex=20>
                                                    Registrarme
                                                    <span class="loading-spinner spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="row mb-5"> -->
                                    <div class="row">
                                    </div>
                                </div>
                            </div>
                            <!--  end register step-2-fisica  -->
                            <!--  register step-2-juridica  -->
                            <div class="card card-step-2-juridica border-0    d-none" style="background-color: #fafafa;">
                                <input type="hidden" id="catFiscalAfip" name="catFiscalAfip">
                                <input type="hidden" id="codProvinciaAfip" name="codProvinciaAfip">
                                <div class="card-body" style="padding-bottom:0px;">
                                    <div class="card-title d-flex justify-content-between">
                                        <h5 class="tituloCrearCuenta">Creá tu Cuenta</h5>
                                        <span>Paso 2 de 2</span>
                                    </div>
                                    <div class="row mb-0" class="subTituloRegistro">
                                        <span>Para finalizar, confirmá tus datos de AFIP.</span>
                                    </div>
                                    <!--  row nameAfip -->
                                    <div class="row mb-0 pt-4">
                                        <div class="col">
                                            <div class="form-group">
                                                <label  for="nameAfip" class="fw-bold label-register infoAfip">Nombre y apellido / Razón social</label>
                                                <input  id="nameAfip" type="text" class="form-control border-0 bg-transparent px-0 infoAfip" name="nameAfip" value="{{ old('nameAfip') }}" readonly data-checkfield="true">
                                            </div>
                                        </div>
                                    </div>
                                    <!--  row cuitAfip -->
                                    <div class="row mb-0 pt-2">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="cuitAfip" class="fw-bold label-register infoAfip" class="fw-bold">CUIT</label>
                                                <input id="cuitAfip" type="text" class="form-control border-0 bg-transparent px-0 infoAfip" name="cuitAfip" value="{{ old('cuitAfip') }}" readonly data-checkfield="true">
                                            </div>
                                        </div>
                                    </div>
                                    <!--  row localidad / cp  -->
                                    <div class="row mb-0 pt-2">
                                        <div class="col-md-6 col-12 ">
                                            <div class="form-group">
                                                <label for="localidadAfip" class="fw-bold label-register infoAfip">Localidad</label>
                                                <select class="form-select infoAfip" name="localidadAfip" id="localidadAfip" data-checkfield="true">
                                                    <option value="" selected="selected">Seleccione</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-12">
                                            <div class="form-group">
                                                <label for="cpAfip" class="fw-bold label-register infoAfip">Código postal </label>
                                                <input id="cpAfip" type="text" class="form-control border-0 bg-transparent px-0 infoAfip" name="cpAfip" value="{{ old('cpAfip') }}" readonly data-checkfield="true">
                                            </div>
                                        </div>
                                    </div>
                                    <!--  row provincia Afip  -->
                                    <div class="row mb-0  d-none pt-2">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="provinciaAfip label-register infoAfip">Provincia</label>
                                                <input id="provinciaAfip" type="text" class="form-control infoAfip" name="provinciaAfip" value="{{ old('provinciaAfip') }}" data-checkfield="true">
                                            </div>
                                        </div>
                                    </div>
                                    <!--  row domicilio  -->
                                    <div class="row mb-0 pt-2">
                                        <div class="form-group">
                                            <label for="domicilioAfip" class="fw-bold label-register infoAfip">Domicilio</label>
                                            <input id="domicilioAfip" type="text" class="form-control border-0 bg-transparent px-0 infoAfip" name="domicilioAfip" value="{{ old('domicilioAfip') }}" readonly data-checkfield="true">
                                        </div>
                                    </div>
                                    <!--  row cond impo  -->
                                    <div class="row mb-0 pt-2">
                                        <div class="form-group">
                                            <label for="condicionAfip" class="fw-bold label-register infoAfip">Condición impositiva</label>
                                            <input id="condicionAfip" type="text" class="form-control border-0 bg-transparent px-0 infoAfip" name="condicionAfip" value="{{ old('condicionAfip') }}" readonly data-checkfield="true">
                                        </div>
                                    </div>
                                    <!--  row text  -->
                                    <div class="row pt-2 pb-4 ">
                                        <div class="col-12" style="font-size: 12px;">
                                            <small> * Si alguno de los datos no es correcto, deberás realizar la gestión correspondiente en AFIP</small>
                                        </div>
                                    </div>
                                    <!--  row errors front  -->
                                    <div id="form-step-2-juridica-errors" class="d-none">
                                        <small class="text-danger fw-semibold">* Campo obligatorio</small>
                                    </div>
                                    <!--  row errors back  -->
                                    <div id="form-step-2-juridica-errors-back" class="alert alert-danger d-none">
                                        <p style="white-space: pre-line;"></p>
                                    </div>
                                    <!--  row btn  -->
                                    <div class="row justify-content-between" style=" margin-bottom: 0rem;">
                                        <div class="col-md-6 col-12 mb-4 text-center text-md-start">
                                            <div class="form-group">
                                                <button id="btn-prev-step-juridica" type="button" class="btn btn-prev-step btn-correo-tertiary" tabindex=10 style="border-bottom: 3px solid #FFCE00;">
                                                    Atrás
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12 mb-4 text-center text-md-end">
                                            <div class="form-group">
                                                <button id="btn-register-juridica" type="button" class="btn btn-correo-primary btn-register px-4" tabindex=10>
                                                    Registrarme
                                                    <span class="loading-spinner spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--  end register step-2-juridica  -->
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end register modal card  -->
<!--  register modal complete card  -->
<div class="modal fade rounded p-3" id="register-modal-complete" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; height:315px;background-color:#fafafa">
            <div class="modal-header justify-content-end border-0" style="padding-bottom: 0px;">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 0px;">
                <div class="row mb-3">
                    <div class="col-12 d-flex justify-content-center tituloCrearCuenta">
                        <h5 style="font-family: Gilroy-Bold;font-size: 22px;">¡Cuenta creada exitosamente!</h5>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-12 d-flex justify-content-center">
                        <input type="hidden" id="reg-email-send" name="reg-email-send">
                        <p id="mensaje-content" style="font-size: 15px;" class="text-center">...</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 d-flex justify-content-center">
                        <span style="font-size: 15px;color:#49454f">¿Aún no lo has recibido?</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-0" style="padding: 0px;">
                <div class="row mb-4">
                    <div class="col">
                        <div class="form-group">
                            <button id="btn-resend-email" type="button" class="btn btn-correo-primary px-4">
                                Reenviar correo
                                <span class="loading-spinner-email spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end register modal complete card  -->
@section('js')
<script>
    $(document).ready(function() {
        let selfUrl = "{{ url('/') }}";
        initRegister(selfUrl);
    });

    document.getElementById('password_confirm').addEventListener('focus', function() {
        console.log("testeo111")

    document.getElementById('password_confirm_button').style.borderColor = '#2196F3';
});

document.getElementById('password_confirm').addEventListener('blur', function() {
    document.getElementById('password_confirm_button').style.borderColor = ''; // Revertir al color de borde por defecto
});


document.getElementById('password_register').addEventListener('focus', function() {
    console.log("testeo")
    document.getElementById('password_button').style.borderColor = '#2196F3';
});

document.getElementById('password_register').addEventListener('blur', function() {
    document.getElementById('password_button').style.borderColor = ''; // Revertir al color de borde por defecto
});

document.addEventListener('DOMContentLoaded', function() {
    var passwordInputs = document.querySelectorAll('.password-field');

    passwordInputs.forEach(function(input) {
        input.addEventListener('focus', function() {
            console.log("Testeo de enfoque");
            document.getElementById('password_button').style.borderColor = '#2196F3';
        });

        input.addEventListener('blur', function() {
            console.log("Testeo de desenfoque");
            document.getElementById('password_button').style.borderColor = ''; // Revertir al color de borde por defecto
        });
    });
});

function updateRubroDesc() {
    const select = document.getElementById('rubro');
    const selectedOption = select.options[select.selectedIndex];
    const rubroId = selectedOption.value;
    const description = selectedOption.getAttribute('data-desc');

    document.getElementById('rubro_desc').value = description;
}



</script>
@endsection