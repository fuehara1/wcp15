<script>
      document.addEventListener('DOMContentLoaded', () => {
        parametro_origen = <?php echo json_encode($parametro_origen); ?>;

        const calle     = parametro_origen.SUC_CALLE;
        const altura    = parametro_origen.SUC_ALTURA;
        const localidad = parametro_origen.SUC_LOCALIDAD;
        const provincia = parametro_origen.SUC_PROVINCIA;
        const partido   = parametro_origen.SUC_PARTIDO;

        const direccion = `${calle} ${altura}, ${localidad} ${provincia}, ${partido}`;

        document.getElementById('direL').textContent = direccion;
    });
</script>
<div class="row justify-content-center  mx-3 mx-md-2 px-md-4" style="min-height: 100%;">
    <div id='infoRe' class="col-10 mt-4 px-0">
        <div class="border border-white bg-white  p-4 p-md-5  pt-4" style="min-height: 100%;">
            <div class="row d-none d-md-block">
                <div class="col-12">
                    <ul id="ulenvios" class="nav nav-tabs justify-content-around tabenvios m-0 mb-3" role="tablist" tabindex="-1">
                        <li id="lienvio" role="presentation" class="active lienvios">
                            <a id="envio" href="#panel1" aria-controls="panel1" role="tab" data-bs-toggle="tab" class="botontabsel botonLi1" tabindex="-1">
                                <i id="iconop1" class="bi bi-circle-fill"></i>
                                <!-- <p>Origen</p> -->
                            </a>
                        </li>
                        <li id="lidestino" role="presentation" class="lienvios ">
                            <a id="destino" href="#panel2" aria-controls="panel2" role="tab" data-bs-toggle="tab" class="botontab botontab-estadoinicial botonLi2" tabindex="-1">
                                <i id="iconop2" class="bi bi-circle"></i>
                                <!-- <p>Destino</p> -->
                            </a>
                        </li>
                        <li id="liproducto" role="presentation" class="lienvios ">
                            <a id="producto" href="#panel3" aria-controls="panel3" role="tab" data-bs-toggle="tab" class="botontab botontab-estadoinicial botonLi3" tabindex="-1">
                                <i id="iconop3" class="bi bi-circle"></i>
                                <!-- <p>Paquete</p> -->
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="mb-3">
                <h6 class="text-correo-semibold">Resumen </h6>
            </div>

            <!-- resumen origen  -->
            <div class="row justify-content-center mb-3">
                <div class="col-8">
                    <span class="text-correo-semibold" style="font-size: 15px;">Origen</span>
                </div>
                <div class="col-3 text-end">
                    <!-- <small id="ediOri" class="editable gilroy-medium">Editar</small> -->
                    <small id="ediOri" class="gilroy-medium">ver</small>
                </div>
                <div class="col-1">
                    <i id="mosOri" class="bi bi-chevron-down"></i>
                </div>
            </div>

            <div id="mosOri2" class="row justify-content-center mb-1 ediOri mosOri">
                <div class="input-group input-group-sm mb-3">
                    <p style="line-height:normal;"><label for="narz" class="col-12 "><small class="text-muted text-correo-semibold" style="font-size: 12px;">Nombre y apellido / Razón social</small></label>
                        <span id="narzL" class="text-muted" style="font-size: 14px;">{{$origen_nombre}}</span>
                    </p>
                </div>
                <div class="input-group input-group-sm">
                    <p style="line-height:normal;"><label for="dire" class="col-12"><small class="text-muted text-correo-semibold" style="font-size: 12px;">Dirección</small></label>
                        <!-- <span id="direL" class="text-muted" style="font-size: 14px;">Estados Unidos 4850, El Triángulo B, Malvinas Argentinas </span> -->
                        <span id="direL" class="text-muted" style="font-size: 14px;"> </span>
                    </p>
                </div>
            </div>
            <!--  resumen medidas  -->
           <div class="row justify-content-center mb-2">
                <div class="col-8">
                    <span class="fw-semibold subTituloMasivo">Carga de datos</span>
                </div>
                    <div class="col-3 text-end">
                        <small id="editCarga" class="editable">Editar</small>
                    </div>
                        <div class="col-1">
                        <i id="mosPaq" class="bi bi-chevron-up"></i>
                    </div>
            </div>
                <div id="mosPaq2" class="row justify-content-start mb-5 ediPaq d-none mosPaq">
                <div class="input-group input-group-sm">
                    <label for="cant" class="col-12"><small class="text-muted">Cantidad de envíos</small></label>
                        <span id="cantL" class="text-muted">0</span>
                    <input type="hidden" id="cant" name="cant" class="col-12 form-control" value="0" disabled>
                </div>
            </div>

            <div id="mosDes2" class="row justify-content-start d-none">
                <small id="DN" class=" text-muted">-</small>
                <input type="hidden" id="rsDestino" value="">
                <small id="DU" class=" text-muted">-</small>
            </div>
            <div id='nivelador' class="pb-4"></div>
        </div>
        <!-- aca iva el form pagar-->

    </div>
</div>