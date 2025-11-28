function limpiar() {

	$('#mdesde').val("");
	$('#mhasta').val("");
	document.getElementById('mdesde').value = '';
	document.getElementById('mhasta').value = '';

	$('#msgError').addClass('d-none');
    $("#contenedor_tabla_error").hide();
    $("#contenedor_tabla").hide();
    $("#contenedor_tabla_subtotal").hide();
	// consultar(true,'fechaHoraDocumentoreal');
	borarRojo('#mdesde');
    borarRojo('#mhasta');
    $('#msgError').addClass('d-none');
	$("#contenedor_tabla_error").hide();

}

function mostrarMsgError(campo1, campo2) {
	if (valCamposNE(campo1) && valCamposNE(campo2)) {
		$('#msgError').addClass('d-none');
	} else {
		$('#msgError').removeClass('d-none');
	}
}

function borarRojo(obj) {
	$(obj).removeClass('border border-danger');
}

function consultar() {
    const fechaDesde = document.getElementById('mdesde').value;
    const fechaHasta = document.getElementById('mhasta').value;

    if (!fechaDesde || !fechaHasta) {
        document.getElementById('msgError').classList.remove('d-none');
        return;
    }

    document.getElementById('msgError').classList.add('d-none');

    loading();
// console.log(obtenerPedidosUrl)
    $.ajax({
        url: obtenerPedidosUrl,
        type: 'POST',
        data: {
            mdesde: fechaDesde,
            mhasta: fechaHasta,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            setTimeout(function(){
				unloading("modalLoading");
			},500)
            actualizarTabla(response.datosPedidos);
        },
        error: function(XMLHttpRequest, textStatus, errorThrown){
            setTimeout(function(){
				unloading("modalLoading");
			},500)
            on_error_session(XMLHttpRequest, textStatus, errorThrown);
        },
        complete: function() {
            setTimeout(function(){
				unloading("modalLoading");
			},500)
        }
    });
}

function actualizarTabla(datosPedidos) {
    // console.log('Datos de pedidos:', datosPedidos);

    const tbody = document.querySelector('#contenedor_tabla_pedido tbody');
    tbody.innerHTML = '';

    datosPedidos.forEach(item => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="table-text text-center">
                <div style="display: inline-block; padding: 4px;">
                <button class="btn btn-gris btn-svg btn-hover-azul" 
                   onclick="descargarDocumento('${item.pedido}')">
                    <svg class="icono_svg" style="margin-top:0px;">
                        <use xlink:href="#icono-comprobante2"></use>
                    </svg>
                </button>
                </div>
            </td>
            <td class="table-text text-center">${item.pedido}</td>
            <td class="table-text text-center">${item.fecha}</td>
            <td class="table-text text-center">${item.monto}</td>
        `;
        tbody.appendChild(tr);
    });

    document.getElementById('contenedor_tabla_pedido').style.display = 'block';
}

function descargarDocumento(pedido) {
    const url = `${descargarDocumentopdf}/${pedido}`;

    $.ajax({
        url: url,
        type: 'POST',
        data: {
            pedido: pedido,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            // response.documentobase64='null sds';
            if (response.documentobase64 ) {
                if(!validarPDF(response.documentobase64)){
                    // const link = document.createElement('a');
                    // link.href = `data:application/pdf;base64,${response.documentobase64}`;
                    // link.download = `documento_${pedido}.pdf`;
                    // document.body.appendChild(link);
                    // link.click();
                    // document.body.removeChild(link);

                    const pdfWindow = window.open("");
                    pdfWindow.document.write(`
                        <html>
                            <head>
                                <title>Documento ${pedido}</title>
                                <style>
                                    body, html {
                                        margin: 0;
                                        padding: 0;
                                        height: 100%;
                                        overflow: hidden;
                                    }
                                    iframe {
                                        width: 100%;
                                        height: 100%;
                                    }
                                </style>
                            </head>
                            <body>
                                <iframe src="data:application/pdf;base64,${response.documentobase64}"></iframe>
                            </body>
                        </html>
                    `);
                    pdfWindow.document.close();
            }
            } else {
                console.error('Error: No se pudo generar el archivo PDF');
                validarPDF('Error: No se pudo generar el archivo PDF');
            }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
            on_error_session(XMLHttpRequest, textStatus, errorThrown);
        },
    });
}

function validarPDF(mensajeError){
    console.log(mensajeError)
    let error=false;
    let msjErrorDiv = document.getElementById('msjError');
    
    var wordCount = mensajeError.trim().split(/\s+/).length;

    if (wordCount > 1) {        
        msjErrorDiv.textContent = mensajeError;  
        msjErrorDiv.style.display = 'block';
        error=true
        return error; 
    } else {
        msjErrorDiv.style.display = 'none';      
    }
    return error; 

}

jQuery(document).ready(function() {
	$.ajaxSetup({
		headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
	});

	$('#mdesde').datepicker({ language: 'spa' });
	$('#mhasta').datepicker({ language: 'spa' });

	limpiar();

	var today = new Date();
	var month = ("0" + (today.getMonth() + 1)).slice(-2); // Los meses empiezan en 0
	var year = today.getFullYear();
	console.log("tes");

	var formattedDate = month + '/' + year;
	document.getElementById('mdesde').value = formattedDate;
	document.getElementById('mhasta').value = formattedDate;

	$("#contenedor_tabla").hide();
	// $(document).on('click', "#btnConsulta", function(){
	//     consultar(true)
	// });
});

function reload() {
	$("#pag").val("0");
	goPage(0);
}