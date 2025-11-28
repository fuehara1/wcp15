<style>
    .subtitulo {
        border-top-color: white;
        border-right-color: white;
        border-bottom-color: white;
        border-left-color: white;
        border-top-width: 3px;
        border-right-width: 3px;
        border-bottom-width: 3px;
        border-left-width: 3px;
        border-top-style: solid;
        border-right-style: solid;
        border-bottom-style: solid;
        border-left-style: solid;
        background-color: #dedede;
        width: 25%;
        color: #49454F;
        font-family: "Gilroy-Medium";
    }

    #mensajeModalTitleGen {
        font-family: "Gilroy-Semibold";
        font-size: 22px;
        ;
    }

    .titulo {
        background-color: #B6B6B6;
        width: 25%;
        color: #49454F;
        font-family: "Gilroy-Semibold";
    }

    .tabladatos {
        color: #636B6F;
        font-weight: bold;
    }

    .tddatos {
        font-weight: normal;
    }

    .recoleccion {
        display: inline;
        margin-left: 10px;
        margin-bottom: 10px;
    }

    .detalle-fullfilment {
        font-size: 14px;
        line-height: 1.5;
        padding: 10px;
        overflow-y: auto;
        max-height: 400px;
        scrollbar-width: thin;
        /* Firefox */
    }

    .detalle-fullfilment::-webkit-scrollbar {
        width: 6px;
    }

    .detalle-fullfilment::-webkit-scrollbar-thumb {
        background-color: rgba(0, 0, 0, 0.2);
        border-radius: 3px;
    }


    .detalle-linea {
        margin-bottom: 4px;
    }

    .detalle-valor {
        font-weight: normal;
        color: #333;
    }

    .detalle-seccion {
        font-size: larger;
        margin-top: 10px;
        margin-bottom: 6px;
    }

    .modal-dialog.modal-fulfillment {
        max-width: 480px;
        width: 100%;
    }

    .modal-fulfillment .modal-body {
        max-height: 500px;
        overflow-y: auto;
        padding: 1rem 1.25rem;
    }

    .modal-fulfillment .detalle-fullfilment {
        font-size: 14px;
        padding: 0;
        margin: 0;
    }

    .modal-fulfillment .tabladatos {
        color: inherit !important;
        font-weight: normal !important;
    }
</style>

<div id="divtabladatos" style="display:none">
    <h3 class="tituloTN"></h3>
    <table class="tabladatos" style="width: 100%; " id="tabladatos" border="0" cellspacing="0">
        <tbody>
            <tr>
                <td class="titulo">Origen<div class="recoleccion"></div> <br>
                </td>
                <td class="titulo"><br>
                </td>
                <td class="titulo"><br>
                </td>
                <td class="titulo"><br>
                </td>
                <td class="titulo"><br>
                </td>
            </tr>
            <tr class="titulos-origen">
                <td class="subtitulo">Sucursal<br>
                </td>
                <td class="subtitulo">Mail<br>
                </td>
                <td class="subtitulo"><br>
                </td>
                <td class="subtitulo"><br>
                </td>
            </tr>
            <tr class="datos-origen">
                <td id="tdmsucursal" class="tddatos">-&nbsp;
                </td>
                <td id="tdmmail" class="tddatos">-&nbsp;
                </td>
                <td id="tdmlocalidad" class="tddatos">-&nbsp;
                </td>
            </tr>
            <tr>
                <td class="titulo">Destino<br>
                </td>
                <td class="titulo"><br>
                </td>
                <td class="titulo"><br>
                </td>
                <td class="titulo"><br>
                </td>
            </tr>
            <tr>
            <tr>
                <td class="subtitulo">Nombre / Razón social<br>
                </td>
                <td class="subtitulo">Provincia<br>
                </td>
                <td class="subtitulo" id="tdmtitulolocalidad">Localidad<br>
                </td>
                <td class="subtitulo">Calle<br>
                </td>
            </tr>
            <tr>
                <td id="tdmnombredest" class="tddatos">-&nbsp;
                </td>
                <td id="tdmprovinciadest" class="tddatos">-&nbsp;
                </td>
                <td id="tdmlocalidaddest" class="tddatos">-&nbsp;
                </td>
                <td id="tdmcalledest" class="tddatos">-&nbsp;
                </td>
            </tr>
            <tr>
                <td class="subtitulo">Altura<br>
                </td>
                <td class="subtitulo">Piso<br>
                </td>
                <td class="subtitulo">Dpto<br>
                </td>
                <td class="subtitulo">Tipo de Entrega<br>
                </td>
            </tr>
            <tr>
                <td id="tdmalturadest" class="tddatos">-&nbsp;
                </td>
                <td id="tdmpisodest" class="tddatos">-&nbsp;
                </td>
                <td id="tdmdptodest" class="tddatos">-&nbsp;
                </td>
                <td id="tdmdptoentrega" class="tddatos">-&nbsp;
                </td>
            </tr>
            <tr>
                <td class="subtitulo">Código postal</td>
                <td class="subtitulo">Código Área</td>
                <td class="subtitulo">Teléfono</td>
                <td class="subtitulo">Celular</td>
            </tr>
            <tr>
                <td id="tdmcpdest" class="tddatos">-&nbsp;
                </td>
                <td id="tdmcodareadest" class="tddatos">-&nbsp;
                </td>
                <td id="tdmtelefonodest" class="tddatos">-&nbsp;
                </td>
                <td id="tdmcelulardest" class="tddatos">-&nbsp;
                </td>
            </tr>
            <tr>
                <td colspan=4 class="subtitulo">Observaciones</td>
            </tr>
            <tr>
                <td colspan=4 id="tdmobservacionesdest" class="tddatos">-&nbsp&nbsp&nbsp&nbsp;
                </td>
            </tr>
            <tr>
                <td class="titulo">Datos del paquete</td>
                <td class="titulo"><br>
                </td>
                <td class="titulo"><br>
                </td>
                <td class="titulo"><br>
                </td>
            </tr>
            <tr>
                <td class="subtitulo">Tipo de producto</td>
                <td class="subtitulo">Peso (kg)</td>
                <td class="subtitulo">Largo (cm)</td>
                <td class="subtitulo">Ancho (cm)</td>
            </tr>
            <tr>
                <td id="tdmtipoproducto" class="tddatos">-&nbsp;
                </td>
                <td id="tdmpeso" class="tddatos">-&nbsp;
                </td>
                <td id="tdmlargo" class="tddatos">-&nbsp;
                </td>
                <td id="tdmancho" class="tddatos">-&nbsp;
                </td>
            </tr>
            <tr>
                <td class="subtitulo">Altura (cm)</td>
                <td class="subtitulo">Valor del contenido</td>
                <td class="subtitulo">Estado</td>
                <td class="subtitulo">Precio</td>
            </tr>
            <tr>
                <td id="tdmaltura" class="tddatos">-&nbsp;
                </td>
                <td id="tdmdeclarado" class="tddatos">-&nbsp;
                </td>
                <td id="tdmestado" class="tddatos">-&nbsp;
                </td>
                <td id="tdmprecio" class="tddatos">-&nbsp;
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div id="divtabladatosFullfilment" style="display:none;">
    <h3 class="tituloTN text-center mb-3">Detalle</h3>
    <div class="tabladatos detalle-fullfilment"
        style="max-width: 420px; max-height: 400px; overflow-y: auto; margin: auto; text-align: left; padding-right: 10px;">

        <div class="detalle-seccion"><strong>Origen – Almacén</strong></div>
        <div class="detalle-linea">Planta: <span class="detalle-valor" id="ff_planta">-</span></div>
        <div class="detalle-linea">Correo electrónico: <span class="detalle-valor" id="ff_origen_mail">-</span></div>

        <br>
        <div class="detalle-seccion"><strong>Destino</strong></div>
        <div class="detalle-linea">Tipo de entrega: <span class="detalle-valor" id="ff_tipo_entrega">-</span></div>
        <div class="detalle-linea">Nombre / Razón social: <span class="detalle-valor" id="ff_nombre">-</span></div>
        <div class="detalle-linea">Correo electrónico: <span class="detalle-valor" id="ff_destino_mail">-</span></div>
        <div class="detalle-linea">Provincia: <span class="detalle-valor" id="ff_provincia">-</span></div>
        <div class="detalle-linea">Localidad: <span class="detalle-valor" id="ff_localidad">-</span></div>
        <div class="detalle-linea">Sucursal de destino: <span class="detalle-valor" id="ff_sucursal">-</span></div>
        <div class="detalle-linea">Calle: <span class="detalle-valor" id="ff_calle">-</span></div>
        <div class="detalle-linea">Piso: <span class="detalle-valor" id="ff_piso">-</span></div>
        <div class="detalle-linea">Dpto: <span class="detalle-valor" id="ff_dpto">-</span></div>
        <div class="detalle-linea">Código postal: <span class="detalle-valor" id="ff_cp">-</span></div>
        <div class="detalle-linea">Código de área: <span class="detalle-valor" id="ff_cod_area">-</span></div>
        <div class="detalle-linea">Celular: <span class="detalle-valor" id="ff_celular">-</span></div>
        <div class="detalle-linea">Observaciones: <span class="detalle-valor" id="ff_observaciones">-</span></div>

        <br>
        <div class="detalle-seccion"><strong>Datos del paquete</strong></div>
        <div class="detalle-linea">Tipo de producto: <span class="detalle-valor" id="ff_tipo_producto">-</span></div>
        <div class="detalle-linea">Peso: <span class="detalle-valor" id="ff_peso">-</span></div>
        <div class="detalle-linea">Largo(cm): <span class="detalle-valor" id="ff_largo">-</span></div>
        <div class="detalle-linea">Ancho(cm): <span class="detalle-valor" id="ff_ancho">-</span></div>
        <div class="detalle-linea">Altura(cm): <span class="detalle-valor" id="ff_altura_cm">-</span></div>
        <div class="detalle-linea">Valor del contenido: <span class="detalle-valor" id="ff_valor">-</span></div>
        <div class="detalle-linea">Estado: <span class="detalle-valor" id="ff_estado">-</span></div>
        <div class="detalle-linea">Precio: <span class="detalle-valor" id="ff_precio">-</span></div>

        <br>
        <div class="detalle-seccion"><strong>Contenido del paquete</strong></div>
        <div class="detalle-linea" id="ff_contenido">-</div>
    </div>
</div>



<script>
    function detalles(id) {

        var url = "{{ url('/detalleenvio') }}" + '/' + id;
        var html = '';
        $.ajax({
            type: "get",
            url: url,
            data: '_token = <?php echo csrf_token() ?>',
            success: function (msg) {
                r = {};
                r = msg[0];
                console.log(r)
                const esFulfillment = (r.FullFilment && ((parseInt(r.FullFilment) === 1) || (parseInt(r.FullFilment) === 0)))
                if (esFulfillment) {
                    const esSucursal = r.tipo_entrega == "sucursal";
                    $('#divtabladatosFullfilment .tituloFF').html('TN: ' + (r.tn || '-'));
                    $('#ff_planta').html(r.origen_nombre || '-');
                    $('#ff_origen_mail').html(r.origen_mail || '-');

                    $('#ff_tipo_entrega').html(r.tipo_entrega || '-');
                    $('#ff_nombre').html(r.destino_nombre || '-');
                    $('#ff_destino_mail').html(r.destino_mail || '-');
                    $('#ff_provincia').html(r.dprnombre || '-');
                    $('#ff_localidad').html(r.destino_localidad || '-');
                    $('#ff_calle').html(r.destino_calle || '-');
                    $('#ff_piso').html(r.destino_piso || '-');
                    $('#ff_dpto').html(r.destino_departamento || '-');
                    $('#ff_cp').html(r.destino_cp || '-');
                    $('#ff_cod_area').html(r.destino_cod_area_celular || '-');
                    $('#ff_telefono').html(r.destino_telefono || '-');
                    $('#ff_celular').html((r.destino_celular || '-'));
                    $('#ff_observaciones').html(r.destino_observaciones || '-');

                    if (r.tipo_producto == "UP") {
                        r.tpnombre = "PAQ.AR HOY";
                    } else if (r.tipo_producto == "ND") {
                        r.tpnombre = "PAQ.AR NEXT DAY";
                    } else if (r.tipo_producto == "EP") {
                        r.tpnombre = "PAQ.AR FULL EXPRESO";
                    } else if (r.tipo_producto == "CP") {
                        r.tpnombre = "PAQ.AR CLÁSICO";
                    }

                    $('#ff_tipo_producto').html(r.tpnombre || '-');
                    $('#ff_peso').html((r.peso ? (r.peso / 1000).toFixed(2) + ' kg' : '-'));
                    $('#ff_largo').html(r.largo || '-');
                    $('#ff_ancho').html(r.ancho || '-');
                    $('#ff_altura_cm').html(r.altura || '-');
                    $('#ff_valor').html('$' + (r.valor || '-'));
                    $('#ff_estado').html(r.descripcion || '-');
                    $('#ff_precio').html('$' + (r.precioTotal || '-'));

                    if (Array.isArray(r.detalle_productos)) {
                        let contenido = '';
                        r.detalle_productos.forEach(p => {
                            contenido += `Producto: ${p.nombre} / SKU: ${p.sku} / Cantidad: ${p.cantidad}<br>`;
                        });
                        $('#ff_contenido').html(contenido);
                    } else {
                        $('#ff_contenido').html('-');
                    }

                    if (esSucursal) {
                        // Mostrar provincia + sucursal
                        $('#ff_provincia').html(r.dprnombre || '-');
                        $('#ff_sucursal').html(r.dsunombre || '-').parent().show();

                        // Ocultar campos de domicilio
                        $('#ff_localidad').parent().hide();
                        $('#ff_calle').parent().hide();
                        $('#ff_piso').parent().hide();
                        $('#ff_dpto').parent().hide();
                        $('#ff_cp').parent().hide();
                    } else {
                        // Ocultar sucursal
                        $('#ff_sucursal').parent().hide();
                        
                        // Mostrar domicilio
                        $('#ff_calle').parent().show();
                        $('#ff_piso').parent().show();
                        $('#ff_dpto').parent().show();
                        $('#ff_cp').parent().show();
                        $('#ff_cod_area').parent().show();
                        $('#ff_telefono').parent().show();
                        $('#ff_celular').parent().show();
                        $('#ff_observaciones').parent().show();
                    }


                    let contenido = $('#divtabladatosFullfilment').html();
                    alert2(contenido, undefined, {
                        lblTitle: '',
                        lblAceptar: '',
                        extraClass: 'modal-fulfillment'
                    });
                    return;
                }

                if (!r.error) {
                    if (r.oprnombre == undefined || r.oprnombre == null) r.oprnombre = "";
                    if (r.olcnombre == undefined || r.olcnombre == null) r.olcnombre = "";
                    if (r.osunombre == undefined || r.osunombre == null) r.osunombre = "";
                    if (r.destino_mail == undefined || r.destino_mail == null) r.destino_mail = "";
                    if (r.destino_nombre == undefined || r.destino_nombre == null) r.destino_nombre = "";
                    if (r.dprnombre == undefined || r.dprnombre == null) r.dprnombre = "";
                    if (r.dlcnombre == undefined || r.dlcnombre == null) r.dlcnombre = "";
                    if (r.destino_calle == undefined || r.destino_calle == null) r.destino_calle = "";
                    if (r.destino_altura == undefined || r.destino_altura == null) r.destino_altura = "";
                    if (r.destino_piso == undefined || r.destino_piso == null) r.destino_piso = "";
                    if (r.destino_departamento == undefined || r.destino_departamento == null) r.destino_departamento = "";
                    if (r.destino_observaciones == undefined || r.destino_observaciones == null) r.destino_observaciones = "";
                    if (r.destino_cp == undefined || r.destino_cp == null) r.destino_cp = "";
                    if (r.destino_cod_area == undefined || r.destino_cod_area == null) r.destino_cod_area = "";
                    if (r.destino_telefono == undefined || r.destino_telefono == null) r.destino_telefono = "";
                    if (r.destino_cod_area_celular == undefined || r.destino_cod_area_celular == null) r.destino_cod_area_celular = "";
                    if (r.destino_celular == undefined || r.destino_celular == null) r.destino_celular = "";
                    if (r.tpnombre == undefined || r.tpnombre == null) r.tpnombre = "";
                    if (r.tipo_producto == "UP") r.tpnombre = "PAQ.AR HOY";
                    if (r.peso == undefined || r.peso == null) r.peso = "";
                    if (r.largo == undefined || r.largo == null) r.largo = "";
                    if (r.ancho == undefined || r.ancho == null) r.ancho = "";
                    if (r.altura == undefined || r.altura == null) r.altura = "";
                    if (r.valor == undefined || r.valor == null) r.valor = "";
                    if (r.descripcion == undefined || r.descripcion == null) r.descripcion = "";
                    if (r.dsunombre == undefined || r.dsunombre == null) r.dsunombre = "";
                    if (r.precioTotal == undefined || r.precioTotal == null) r.precioTotal = "";

                    if (r.logistica == 'pickup') {
                        $('.tabladatos .recoleccion').html(r.logistica);
                    }

                    $('.tabladatos #tdmprovincia').html(r.oprnombre);

                    if (r.logistica == 'pickup') {
                        $('.tabladatos #tdmsucursal').html('Pickup');
                    } else {
                        $('.tabladatos #tdmsucursal').html(r.osunombre);
                    }

                    $('.tabladatos #tdmmail').html(r.destino_mail);
                    $('.tabladatos #tdmnombredest').html(r.destino_nombre);
                    $('.tabladatos #tdmprovinciadest').html(r.dprnombre);
                    $('.tabladatos #tdmlocalidaddest').html(r.dlcnombre);
                    $('.tabladatos #tdmcalledest').html(r.destino_calle);
                    $('.tabladatos #tdmpisodest').html(r.destino_piso);
                    $('.tabladatos #tdmdptodest').html(r.destino_departamento);
                    $('.tabladatos #tdmdptoentrega').html(r.tipo_entrega);

                    if (r.destino_observaciones) {
                        $('.tabladatos #tdmobservacionesdest').html(r.destino_observaciones);
                    } else {
                        $('.tabladatos #tdmobservacionesdest').html("&nbsp;");
                    }

                    $('.tabladatos #tdmcpdest').html(r.destino_cp);
                    $('.tabladatos #tdmcodareadest').html(r.destino_cod_area_celular);
                    // $('.tabladatos #tdmcodareadest').html(r.destino_cod_area);
                    $('.tabladatos #tdmtelefonodest').html(r.destino_telefono);
                    $('.tabladatos #tdmcelulardest').html(r.destino_cod_area_celular + ' ' + r.destino_celular);
                    $('.tabladatos #tdmtipoproducto').html(r.tpnombre);
                    $('.tabladatos #tdmlargo').html(formatNumber.new(r.largo));
                    $('.tabladatos #tdmancho').html(formatNumber.new(r.ancho));
                    $('.tabladatos #tdmaltura').html(formatNumber.new(r.altura));
                    $('.tabladatos #tdmdeclarado').html(formatNumber.new(r.valor));

                    $('.tabladatos #tdmestado').html($(".dvEstado-" + id).text().trim());

                    if (r.tn != null) {
                        $('#divtabladatos .tituloTN').html('TN:' + r.tn);
                    }

                    //precio del paquete
                    var precioTotal = r.precioTotal;
                    if (r.precioTotal != "") {
                        precioTotal = precioTotal.toString();
                        precioTotal = precioTotal.replace(',', '');
                        precioTotal = precioTotal.replace('.', ',');
                        precioTotal = '$' + precioTotal;
                    }

                    $('.tabladatos #tdmprecio').html(precioTotal);

                    var peso = r.peso;
                    if (r.peso != "") {
                        peso = peso / 1000;
                        peso = peso.toString();
                        peso = peso.replace('.', ',');
                    }

                    $('.tabladatos #tdmpeso').html(peso);

                    var valor = r.valor;
                    if (r.valor != "") {
                        valor = valor.toString();

                        valor = valor.replace(',', '');
                        valor = valor.replace('.', ',');
                    }

                    $('.tabladatos #tdmdeclarado').html(valor);

                    if (r.dsunombre) { //o tiene sucursal de impo o tiene localidad
                        $('.tabladatos #tdmtitulolocalidad').html('Sucursal');
                        $('.tabladatos #tdmlocalidaddest').html(r.dsunombre);
                    } else {
                        $('.tabladatos #tdtitulolocalidad').html('Localidad');
                        $('.tabladatos #tdmlocalidaddest').html(r.dlcnombre);
                    }

                    contenido = '';
                    contenido = $('#divtabladatos').html();

                    // alert2(contenido,undefined,{'lblTitle':'<i class="fa fa-icon fa-search-plus"></i> Detalles del envío','lblAceptar':'Cerrar detalle'},{'transform':'scale(0.5)','transition':'all 0.5s ease'},{'transform':'scale(1)'})
                    alert2(contenido, undefined, { 'lblTitle': 'Detalles', 'lblAceptar': '' }, { 'transform': 'scale(0.5)', 'transition': 'all 0.5s ease' }, { 'transform': 'scale(1)' })

                } else {
                    alert2(r.error);
                }
            }
        });
    }
</script>