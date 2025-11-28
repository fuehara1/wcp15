

function fulNuevosEnvios() {
  // console.log("test0")

  ful_tipoEntregaSelect();
  ful_validarCamposCompletosSucu();
  ful_validarCamposCompletosDom();
  // ful_llamadaVCP();
  const map = null;

  ful_obtenerSucOrigenDest();
  ful_setUpPoint();
  ful_checkCP($("#ful_provincia"), $("#ful_cpCpa"));
  ful_checkCP2($("#ful_provincia2"), $("#ful_sucursalDestino2"));
  mostrarOcultar2($("#mosOri"));
  mostrarOcultar2($("#mosPaq"));
  mostrarOcultar2($("#mosDes"));

}
//----------------------------------------------------------------------------------------------------------------------------------------
function ful_tipoEntregaSelect() {
  // console.log("test1")

  $("#ful_tipoEntrega").on("change", function () {
    console.log("TESTEO MAPA INTENTO TEST 000")
    console.log($("#ful_tipoEntrega").val())
    if ($(this).val() == "-1") {
      $("[id$=D]").addClass("d-none");
      $("[id$=D2]").addClass("d-none");
      $("[id$=D2] select").each(function () {
        this.selectedIndex = 0;
      });
      $("[id$=D2] input[type=text], input[type=email]").each(function () {
        this.value = "";
      });
      $("[id$=D] select").each(function () {
        this.selectedIndex = 0;
      });
      $("[id$=D] input[type=text], input[type=email], textarea").each(
        function () {
          this.value = "";
        }
      );
      $("#ful_tipoProduc").addClass("d-none");
      $("#ful_estadoControlDestino").val("0");
      //-- nivelador
      $("#ful_nivelador").removeClass("pb-5");
    } else if ($(this).val() == "domicilio") {
      $('#ful_camposEntregaDomicilio').css('top', '-40px');
      $("[id$=D2]").addClass("d-none");
      $("[id$=D]").removeClass("d-none");
      $("[id$=D2] select").each(function () {
        this.selectedIndex = 0;
      });
      $("[id$=D2] input[type=text], input[type=email]").each(function () {
        this.value = "";
      });
      $("#ful_tipoProduc").removeClass("d-none");
      $("#ful_estadoControlDestino").val("domicilio");
      //-- nivelador
      $("#ful_nivelador").addClass("pb-5");
    } else {
      $('#ful_camposEntregaDomicilio').css('top', '0px');
      $("[id$=D2]").removeClass("d-none");
      $("[id$=D]").addClass("d-none");
      $("[id$=D] select").each(function () {
        this.selectedIndex = 0;
      });
      $("[id$=D] input[type=text], input[type=email], textarea").each(
        function () {
          this.value = "";
        }
      );
      $("#ful_tipoProduc").removeClass("d-none");
      $("#ful_estadoControlDestino").val("sucursal");
      console.log("MAPAAAAAAAAAAAAAAAAAAAAAAAA 222")

      console.log(document.querySelector("#ful_map").children.length)
      if (!document.querySelector("#ful_map").children.length > 0) {
        ful_initMap();
        console.log("MAPAAAAAAAAAAAAAAAAAAAAAAAA")
      }
      //-- nivelador
      $("#ful_nivelador").addClass("pb-5");
    }
    if ($("input[name='tipoProduc']").is(":checked")) {
      $("input[name='tipoProduc']").prop("checked", false);
      $("#ful_producTi").val("-1");
      $("#ful_tipo_producto").val("");
    }
  });
}

/** 
 * onchange para estadoControl y todos los input de la ultima instancia -> pregunto si es sucursal o si es domicilio y consulto por si los campos estan llenos
 * el onchange para estadoControl tiene que evaluar si es 2, sino lo deshabilita
 */
// console.log("#33")

$("#ful_nars2").on("change", function () {
  ful_validarCamposCompletosSucu();
});
$("#ful_provincia2").on("change", function () {
  ful_validarCamposCompletosSucu();
});
$("#ful_sucursalDestino2").on("change", function () {
  ful_validarCamposCompletosSucu();
});
$("#ful_correoElectronico2").on("change", function () {
  ful_validarCamposCompletosSucu();
});
$("#ful_codArea2").on("change", function () {
  ful_validarCamposCompletosSucu();
});
$("#ful_celular3").on("change", function () {
  ful_validarCamposCompletosSucu();
});

$("#tipoEntrega").on("change", function () {
  $("#pagar").attr("disabled", "disabled")
    .removeClass("btn-pagar")
    .addClass("btn-pagar-d");
});

$("#ful_pqClasic, #ful_pqExpress, #ful_pqHoy").on("change", function () {
  console.log("entro producTi 000");

  if ($(this).is(":checked")) {
    console.log("entro producTi");
    $("#ful_producTi").val($(this).val());
  }
});
$("#ful_pqClasic").on("change", function () {
  if ($('#ful_tipoEntrega').val() == 'sucursal') {
    ful_validarCamposCompletosSucu();
  } else if ($('#ful_tipoEntrega').val() == 'domicilio') {
    ful_validarCamposCompletosDom();
  }
});
$("#ful_pqExpress").on("change", function () {
  if ($('#ful_tipoEntrega').val() == 'sucursal') {
    ful_validarCamposCompletosSucu();
  } else if ($('#ful_tipoEntrega').val() == 'domicilio') {
    ful_validarCamposCompletosDom();
  }
});
$("#ful_pqHoy").on("change", function () {
  if ($('#ful_tipoEntrega').val() == 'sucursal') {
    ful_validarCamposCompletosSucu();
  } else if ($('#ful_tipoEntrega').val() == 'domicilio') {
    ful_validarCamposCompletosDom();
  }
});
$("#ful_tipoEntrega").on("change", function () {
  console.log("validar change");
  $("#pagar").attr("disabled", "disabled")
    .removeClass("btn-pagar")
    .addClass("btn-pagar-d");
});


// --- limpia #mensajeError ---
function limpiarMensajeError() {
  const $msg = $("#mensajeError");
  if ($msg.length) {
    $msg.stop(true, true)
      .empty()
      .addClass("d-none")
      .removeClass("error-msg text-danger show is-invalid");
  }
}

function limpiarMensajesFullFillment() {
  const $msg = $("#mensajesfullfillment");
  if ($msg.length) {
    $msg.stop(true, true).empty().addClass("d-none").removeClass("error-msg text-danger show");
  }
  $("#ful_codArea, #ful_celular, #ful_codArea2, #ful_celular3").removeClass("border border-danger is-invalid");
  $("#pagar").prop("disabled", true).removeClass("btn-pagar").addClass("btn-pagar-d");
}

function mostrarMensajeError(texto) {
  let $box = $("#mensajeError");
  if (!$box.length) {
    $box = $('<div id="mensajeError" class="d-none"></div>').appendTo("body");
  }
  $box.stop(true, true)
    .removeClass("d-none")
    .addClass("error-msg")
    .html(texto);
}

function mostrarNF3(texto) {
  let $box = $("#nf3");
  if (!$box.length) $box = $('<div id="nf3" class="d-none" aria-live="polite"></div>').appendTo("body");
  $box.stop(true, true).removeClass("d-none").addClass("error-msg").html(texto);
}

function limpiarNF3() {
  $("#nf3").stop(true, true).empty().addClass("d-none")
}


function ful_applyMsgStyleDom() {
  const css = `
#mensajesfullfillment, #mensajesfullfillment * {
  font-size: 16px !important;
  line-height: 1.25 !important;
  font-weight: 400 !important;
  text-decoration: none !important;
}
#mensajesfullfillment small {
  display: block;
  margin-top: .25rem;
}

/* Fondo único para los mensajes de error */
.error-msg {
  background-color: #FFD0D0;  /* rojo claro */
  color: #d32f2f;             /* rojo oscuro */
  border: 1px solid #f5c2c2;
  border-radius: 6px;
  padding: 8px 12px;
  margin: 6px 0;
  font-size: 14px;
  line-height: 1.2;
  display: block;
}
`;
  const node = document.getElementById("msgStyle16");
  if (node) node.textContent = css;
  else $("<style id='msgStyle16'>").text(css).appendTo(document.head);
}

function ful_applyMsgStyleSucu() {
  const css = `
#mensajesfullfillment, #mensajesfullfillment* {
  font-size: 16px !important;
  line-height: 1.25 !important;
  font-weight: 400 !important;
  text-decoration: none !important;
}
#mensajesfullfillment small {
  display: block;
  margin-top: .25rem;
}

/* Fondo único para los mensajes de error */
.error-msg {
  background-color: #FFD0D0;  /* rojo claro */
  color: #d32f2f;             /* rojo oscuro */
  border: 1px solid #FFD0D0;
  border-radius: 6px;
  padding: 8px 12px;
  margin: 6px 0;
  font-size: 14px;
  line-height: 1.2;
  display: block;
}
`;
  const node = document.getElementById("msgStyle16");
  if (node) node.textContent = css;
  else $("<style id='msgStyle16'>").text(css).appendTo(document.head);
}

function ful_validarCamposCompletosSucu() {

  ful_applyMsgStyleSucu();

  let $return = false;

  // ---- Selectores SUCURSAL ----
  const $nars = $("#ful_nars2");
  const $provincia = $("#ful_provincia2");
  const $sucursal = $("#ful_sucursalDestino2");
  const $correoElectronico = $("#ful_correoElectronico2");
  const $cod = $("#ful_codArea2");
  const $cel = $("#ful_celular3");
  const $producto = $("#ful_producTi2").length ? $("#ful_producTi2") : $("#ful_producTi");

  const digits = s => String(s || "").replace(/\D/g, "");
  const v = $el => String(($el && $el.val()) || "").trim();

  // Solo números permitidos en código de área y celular
  $cod.on("input", function () {
    this.value = this.value.replace(/\D/g, ""); // elimina todo lo que no sea número
  });
  $cel.on("input", function () {
    this.value = this.value.replace(/\D/g, ""); // elimina todo lo que no sea número
  });

  // Normalizo valores (teléfono)
  const cod = digits($cod.val());
  const cel = digits($cel.val());
  const codLen = cod.length;
  const celLen = cel.length;

  $cod.attr({ inputmode: "numeric", maxlength: 4 });
  const targetCelLen = (codLen >= 2 && codLen <= 4) ? (10 - codLen) : 8;
  $cel.attr({ inputmode: "numeric", maxlength: targetCelLen });

  // Reglas tel
  const codEmpty = codLen === 0;
  const celEmpty = celLen === 0;
  const codLenOk = codLen >= 2 && codLen <= 4;
  const celLenOk = celLen >= 6 && celLen <= 8;
  const totalOk = (codLen + celLen) === 10;
  const codStarts0 = cod.startsWith("0");
  const celStarts15 = cel.startsWith("15");
  const telOk = codLenOk && celLenOk && totalOk && !codStarts0 && !celStarts15;

  // Contenedor de mensajes (nuevo ID)
  let $box = $("#mensajesfullfillment");
  if (!$box.length) {
    $box = $('<div id="mensajesfullfillment" class="d-none"></div>').insertAfter($cel);
  }

  // Estado de requeridos
  const narsEmpty = v($nars) === "";
  const provinciaBad = (v($provincia) === "" || v($provincia) === "-1");
  const sucursalBad = (v($sucursal) === "" || v($sucursal) === "-1");
  const correoEmpty = v($correoElectronico) === "";
  const productoBad = ($producto.length && String($producto.val() || "") === "-1");

  // Tipo de entrega
  const entregaSeleccionada = (() => {
    const $sel = $("#ful_tipoEntrega");
    if ($sel.length) {
      const val = String(($sel.val() || "").trim());
      return val !== "" && val !== "-1";
    }
    const $rad = $("input[name='tipo_entrega']");
    if ($rad.length) return $rad.is(":checked");
    return true;
  })();

  const lines = [];

  if (typeof window.__sucuFirstLoadMsgShown === "undefined") {
    window.__sucuFirstLoadMsgShown = false;
  }

  // Guías de teléfono
  if (codLenOk) {
    const requiredCel = 10 - codLen; // 6, 7 u 8

    if (celLen === 0 && codLen > 0) {
      // Solo hay código → guía simple
      lines.push(`Ingresá el Celular. Con Cód. Área de ${codLen} dígitos, el Celular suele tener ${requiredCel} dígitos.`);
    } else if (!totalOk && celLen > 0) {
      const total = codLen + celLen;

      // Hablamos del conjunto, no de un único campo
      lines.push(`Revisá la cantidad de dígitos: Cód. Área (${codLen}) + Celular (${celLen}) = ${total} (deben formar 10).`);
      lines.push(`Como referencia: con Cód. Área de ${codLen} dígitos, el Celular suele tener ${requiredCel} dígitos.`);
    }
  }
  if (codLen > 0 && !codLenOk)
    lines.push("* Cód. Área: 2 a 4 dígitos (sin 0).");
  if (celLen > 0 && !celLenOk)
    lines.push("* Celular: 6 a 8 dígitos (sin 15).");
  if (codLen > 0 && codStarts0)
    lines.push("* Ingresá el Cód. Área sin el 0 inicial.");
  if (celLen > 0 && celStarts15)
    lines.push("* Ingresá el Celular sin el 15 inicial.");

  // Mostrar mensajes
  if (lines.length > 0) {
    const errorHtml = `<div class="error-msg">${lines.join("<br>")}</div>`;
    $box.html(errorHtml).removeClass("d-none");
  } else {
    $box.empty().addClass("d-none");
  }

  // Bordes rojos
  const ambosConAlgo = !codEmpty && !celEmpty;
  const codErrorPropio = (!codEmpty && (!codLenOk || codStarts0));
  const celErrorPropio = (!celEmpty && (!celLenOk || celStarts15));
  const suma10Error = (ambosConAlgo && !totalOk);

  $cod.toggleClass("border border-danger", codErrorPropio || suma10Error);
  $cel.toggleClass("border border-danger", celErrorPropio || suma10Error);

  // 🔹 Habilitación de botones (centralizada al final)
  if (
    !narsEmpty &&
    !provinciaBad &&
    !sucursalBad &&
    !correoEmpty &&
    (!$producto.length || !productoBad) &&
    entregaSeleccionada &&
    telOk
  ) {
    // Todo OK → habilito
    $("#pagar").removeAttr("disabled").removeClass("btn-pagar-d").addClass("btn-pagar");
    $("#next").removeAttr("disabled");
    $return = true;
  } else {
    // Algo falta o está mal → deshabilito
    $("#pagar")
      .attr("disabled", "disabled")
      .removeClass("btn-pagar")
      .addClass("btn-pagar-d");

    if ($("#next").text().trim() === "Guardar") {
      $("#next").attr("disabled", "disabled");
    }
    $return = false;
  }

  return $return;
}

// Flag global Sucursal
if (typeof window.__sucuFirstLoadMsgShown === "undefined")
  window.__sucuFirstLoadMsgShown = false;

// BINDINGS
$(document).off(".fulsucuVal");
$(document).on(
  "input.fulsucuVal change.fulsucuVal",
  "#ful_codArea2, #ful_celular3, #ful_nars2, #ful_provincia2, #ful_sucursalDestino2, #ful_correoElectronico2, #ful_producTi, #ful_producTi2, #ful_tipoEntrega, input[name='tipo_entrega']",
  ful_validarCamposCompletosSucu
);

// Limpieza en change
$(document).off("change.fulSucuClean").on(
  "change.fulSucuClean",
  "#ful_codArea2, #ful_celular3, #ful_nars2, #ful_provincia2, #ful_sucursalDestino2, #ful_correoElectronico2, #ful_producTi, #ful_producTi2",
  function () {
    const $msg = $("#mensajesfullfillment");
    if ($msg.length) { $msg.addClass("d-none").empty(); }
    $("#ful_codArea2, #ful_celular3, #ful_nars2, #ful_provincia2, #ful_sucursalDestino2, #ful_correoElectronico2, #ful_producTi, #ful_producTi2")
      .removeClass("border border-danger");
  }
);

// Reset flag al cambiar tipo de entrega
$(document).off("change.tipoEntregaResetSucu").on(
  "change.tipoEntregaResetSucu",
  "#ful_tipoEntrega, input[name='tipo_entrega']",
  function () {
    window.__sucuFirstLoadMsgShown = false;
    ful_validarCamposCompletosSucu();
  }
);

$("#ful_nars").on("change", function () {
  ful_validarCamposCompletosDom();
});
$("#ful_provincia").on("change", function () {
  ful_validarCamposCompletosDom();
});
$("#ful_localidad").on("change", function () {
  ful_validarCamposCompletosDom();
});
$("#ful_direCompleta").on("change", function () {
  ful_validarCamposCompletosDom();
});
$("#ful_cpCpa").on("change", function () {
  ful_validarCamposCompletosDom();
});
$("#ful_correoElectronico").on("change", function () {
  ful_validarCamposCompletosDom();
});
$("#ful_codArea").on("change", function () {
  ful_validarCamposCompletosDom();
});
$("#ful_celular").on("change", function () {
  ful_validarCamposCompletosDom();
});

function validarTelefonoCompat($cod, $cel) {
  const digits = s => String(s || "").replace(/\D/g, "");

  // Valores originales
  let codRaw = digits($cod.val());
  let celRaw = digits($cel.val());

  // Helper: chequea si cumple la regla NUEVA
  const esValidoNuevo = (cod, cel) => {
    const codLen = cod.length;
    const celLen = cel.length;
    const total = codLen + celLen;

    const codLenOk = codLen >= 2 && codLen <= 4;
    const celLenOk = celLen >= 6 && celLen <= 8;
    const totalOk = total === 10;

    const codStarts0 = cod.startsWith("0");
    const celStarts15 = cel.startsWith("15");

    return codLenOk && celLenOk && totalOk && !codStarts0 && !celStarts15;
  };

  // 1) Primero intento con lo que ya hay (formato nuevo)
  if (esValidoNuevo(codRaw, celRaw)) {
    // Bordes OK
    $cod.removeClass("border border-danger");
    $cel.removeClass("border border-danger");
    return true;
  }

  // 2) Intento normalizar como formato viejo
  const candidatos = [];

  // Original
  candidatos.push({ cod: codRaw, cel: celRaw });

  // Sin 0 inicial en cod
  if (codRaw.startsWith("0")) {
    candidatos.push({ cod: codRaw.slice(1), cel: celRaw });
  }

  // Sin 15 inicial en cel
  if (celRaw.startsWith("15")) {
    candidatos.push({ cod: codRaw, cel: celRaw.slice(2) });
  }

  // Sin 0 en cod y sin 15 en cel
  if (codRaw.startsWith("0") && celRaw.startsWith("15")) {
    candidatos.push({ cod: codRaw.slice(1), cel: celRaw.slice(2) });
  }

  // Recorro candidatos buscando alguno válido
  for (const c of candidatos) {
    if (esValidoNuevo(c.cod, c.cel)) {
      // Lo pude normalizar → actualizo inputs al formato nuevo
      $cod.val(c.cod);
      $cel.val(c.cel);
      $cod.removeClass("border border-danger");
      $cel.removeClass("border border-danger");
      return true;
    }
  }

  // 3) Si ningún candidato sirve → error final
  $cod.addClass("border border-danger");
  $cel.addClass("border border-danger");
  return false;
}

function ful_applyMsgStyleDom() {
  const css = `
#mensajesfullfillment, #mensajesfullfillment * {
  font-size: 16px !important;
  line-height: 1.25 !important;
  font-weight: 400 !important;
  text-decoration: none !important;
}
#mensajesfullfillment small {
  display: block;
  margin-top: .25rem;
}

/* Fondo único para los mensajes de error */
.error-msg {
  background-color: #FFD0D0;  /* rojo claro */
  color: #d32f2f;             /* rojo oscuro */
  border: 1px solid #FFD0D0;
  border-radius: 6px;
  padding: 8px 12px;
  margin: 6px 0;
  font-size: 14px;
  line-height: 1.2;
  display: block;
}
`;
  const node = document.getElementById("msgStyle16");
  if (node) node.textContent = css;
  else $("<style id='msgStyle16'>").text(css).appendTo(document.head);
}


function ful_validarCamposCompletosDom() {
  $("#pagar").attr("disabled", "disabled")
    .removeClass("btn-pagar")
    .addClass("btn-pagar-d");
  if ($("#next").text().trim() === "Guardar") {
    $("#next").attr("disabled", "disabled");
  }

  ful_applyMsgStyleDom(); // mantiene el estilo general

  let $return = false;

  const $nars = $("#ful_nars");
  const $provincia = $("#ful_loful_provinciacalidad").length ? $("#ful_loful_provinciacalidad") : $("#ful_provincia");
  const $localidad = $("#ful_localidad");
  const $direCompleta = $("#ful_direCompleta");
  const $cpCpa = $("#ful_cpCpa");
  const $correoElectronico = $("#ful_correoElectronico");
  const $cod = $("#ful_codArea");
  const $cel = $("#ful_celular");

  // Bloquear entrada no numérica
  $cod.on("input", function () {
    this.value = this.value.replace(/\D/g, "");
  });
  $cel.on("input", function () {
    this.value = this.value.replace(/\D/g, "");
  });

  const digits = s => String(s || "").replace(/\D/g, "");
  const v = $el => String(($el && $el.val()) || "").trim();

  // Normalizo valores (teléfono)
  const cod = digits($cod.val());
  const cel = digits($cel.val());
  const codLen = cod.length;
  const celLen = cel.length;

  $cod.attr({ inputmode: "numeric", maxlength: 4 });
  const targetCelLen = (codLen >= 2 && codLen <= 4) ? (10 - codLen) : 8;
  $cel.attr({ inputmode: "numeric", maxlength: targetCelLen });

  // Reglas tel
  const codEmpty = codLen === 0;
  const celEmpty = celLen === 0;
  const codLenOk = codLen >= 2 && codLen <= 4;
  const celLenOk = celLen >= 6 && celLen <= 8;
  const totalOk = (codLen + celLen) === 10;
  const codStarts0 = cod.startsWith("0");
  const celStarts15 = cel.startsWith("15");
  const telOk = codLenOk && celLenOk && totalOk && !codStarts0 && !celStarts15;

  // Contenedor de mensajes
  let $box = $("#mensajesfullfillment");
  if (!$box.length) {
    $box = $('<div id="mensajesfullfillment" class="d-none"></div>').insertAfter($cel);
  }

  // Estado de campos requeridos
  const narsEmpty = v($nars) === "";
  const provinciaVal = v($provincia);
  const provinciaBad = (provinciaVal === "" || provinciaVal === "-1");
  const localidadEmpty = v($localidad) === "";
  const direEmpty = v($direCompleta) === "";
  const cpEmpty = v($cpCpa) === "";
  const correoEmpty = v($correoElectronico) === "";

  // Tipo de entrega
  const entregaSeleccionada = (() => {
    const $sel = $("#ful_tipoEntrega");
    if ($sel.length) {
      const val = String(($sel.val() || "").trim());
      return val !== "" && val !== "-1";
    }
    const $rad = $("input[name='tipo_entrega']");
    if ($rad.length) return $rad.is(":checked");
    return true;
  })();

  // Mensajes
  const lines = [];

  // Guías de teléfono
  if (codLenOk) {
    const requiredCel = 10 - codLen; // 6, 7 u 8

    if (celLen === 0 && codLen > 0) {
      // Solo hay código → guía simple
      lines.push(`Ingresá el Celular. Con Cód. Área de ${codLen} dígitos, el Celular suele tener ${requiredCel} dígitos.`);
    } else if (!totalOk && celLen > 0) {
      const total = codLen + celLen;
      const diff = 10 - total;

      // Hablamos del conjunto, no de un único campo
      lines.push(`Revisá la cantidad de dígitos: Cód. Área (${codLen}) + Celular (${celLen}) = ${total} (deben formar 10).`);
      lines.push(`Como referencia: con Cód. Área de ${codLen} dígitos, el Celular suele tener ${requiredCel} dígitos.`);
    }
  }
  if (codLen > 0 && !codLenOk)
    lines.push("* Cód. Área: 2 a 4 dígitos (sin 0).");
  if (celLen > 0 && !celLenOk)
    lines.push("* Celular: 6 a 8 dígitos (sin 15).");
  // if (codLen > 0 && celLen > 0 && !totalOk)
  //   lines.push("* Entre Cód. Área y Celular deben formar 10 dígitos.");
  if (codLen > 0 && codStarts0)
    lines.push("* Ingresá el Cód. Área sin el 0 inicial.");
  if (celLen > 0 && celStarts15)
    lines.push("* Ingresá el Celular sin el 15 inicial.");

  // Mostrar mensajes dentro de un bloque rojo único
  if (lines.length > 0) {
    $box.html(lines.join("<br>"))
      .removeClass("d-none")
      .addClass("error-msg");
  } else {
    $box.empty().addClass("d-none").removeClass("error-msg");
  }

  // Bordes rojos (solo teléfono)
  const ambosConAlgo = !codEmpty && !celEmpty;
  const codErrorPropio = (!codEmpty && (!codLenOk || codStarts0));
  const celErrorPropio = (!celEmpty && (!celLenOk || celStarts15));
  const suma10Error = (ambosConAlgo && !totalOk);

  $cod.toggleClass("border border-danger", codErrorPropio || suma10Error);
  $cel.toggleClass("border border-danger", celErrorPropio || suma10Error);

  // Habilitación de botones
  if (
    v($nars) !== '' &&
    !provinciaBad &&
    v($localidad) !== '' &&
    v($direCompleta) !== '' &&
    v($cpCpa) !== '' &&
    $("#ful_correoElectronico").val() != '' &&
    $("#ful_producTi").val() != '-1' &&
    telOk
  ) {
    $("#pagar").removeAttr("disabled").removeClass("btn-pagar-d").addClass("btn-pagar");
    $("#next").removeAttr("disabled");
    $return = true;
  } else {
    $return = false;
  }

  return $return;
}

// Flags globales
if (typeof window.__domFirstLoadMsgShown === "undefined")
  window.__domFirstLoadMsgShown = false;


// Validación en vivo
$(document).off(".fuldomVal");
$(document).on(
  "input.fuldomVal change.fuldomVal",
  "#ful_codArea, #ful_celular, #ful_nars, #ful_provincia, #ful_loful_provinciacalidad, #ful_localidad, #ful_direCompleta, #ful_cpCpa, #ful_correoElectronico, #ful_producTi, #ful_tipoEntrega, input[name='tipo_entrega']",
  ful_validarCamposCompletosDom
);

// Limpieza en change
$(document).off("change.fuldomClean").on(
  "change.fuldomClean",
  "#ful_codArea, #ful_celular, #ful_provincia, #ful_loful_provinciacalidad, #ful_localidad, #ful_direCompleta, #ful_cpCpa, #ful_correoElectronico, #ful_producTi",
  function () {
    const $msg = $("#mensajesfullfillment");
    if ($msg.length) { $msg.addClass("d-none").empty().removeClass("error-msg"); }
    $("#ful_codArea, #ful_celular, #ful_provincia, #ful_loful_provinciacalidad, #ful_localidad, #ful_direCompleta, #ful_cpCpa, #ful_correoElectronico, #ful_producTi")
      .removeClass("border border-danger");
  }
);

// Reset flag al cambiar tipo de entrega
$(document).off("change.tipoEntregaResetDom").on(
  "change.tipoEntregaResetDom",
  "#ful_tipoEntrega, input[name='tipo_entrega']",
  function () {
    window.__domFirstLoadMsgShown = false;
    ful_validarCamposCompletosDom();
  }
);

function ful_llamadaVCP(provincia, codp) {
  console.log("test vcp ------------")
  //  console.log(JSON.stringify(provincia))
  //  console.log(codp)
  //     let contadores = $('#hiddenContadores').val();
  //    console.log(contadores)

  // if (!contadores) {
  //   $('#ful_errores_tabla').text('Falta agregar almenos un sku');
  //     return;
  //   }                    

  $("#ful_verifi-cpO-cp").addClass("d-none");
  $("#ful_cpCpa").removeClass("border border-danger");
  $("#ful_provincia").removeClass("border border-danger");
  $.ajax({
    type: "POST",
    url: la_url + "/checkSesion",
    data: {
      token: $("input[name='_token']").val(),
    },
    headers: {
      "x-csrf-token": $("input[name='_token']").val(),
    },
    success: function (respuesta) {
      console.log("success 1 ")

      if (respuesta != 1) {
        window.location.href = "sesion-expirada";
      } else {
        $.post(la_url + "/checkcp",
          {
            token: $("input[name='_token']").val(),
            prov: $(provincia).val(),
            cp: $(codp).val(),
          },
          function (data) {
            console.log("success 2 ")
            var res = JSON.parse(data);
            console.log(res)

            if (res.error != "0") {
              console.log(res);
              $("#ful_verifi-cpO-cp").removeClass("d-none");
              alertPer(provincia, codp);
              $("input[name='tipoProduc']").attr("disabled", "disabled");
              $("#ful_HOY").addClass("d-none");
              $("#ful_EXPRESO").addClass("d-none");
              $("#ful_CLASICO").addClass("d-none");
              if ($("input[name='tipoProduc']").is(":checked")) {
                $("input[name='tipoProduc']").prop("checked", false);
                $("#ful_producTi").val("-1");
                $("#ful_tipo_producto").val("");
              }
            } else {
              console.log("success 2.5 ")

              $("#ful_CP").val("0");
              $("#ful_EP").val("0");
              $("#ful_UP").val("0");
              var tp = [
                "PAQ.AR EXPRESO",
                "PAQ.AR CLASICO",
                "PAQAR HOY",
                "PAQ.AR HOY",
              ];
              //let tpCP = [];
              if (ful_controlMesajeErrorResumen()) {
                // $.get(la_url + "/tipoProducto/" + $("#ful_cp_origen").val() + "/" + $(codp).val(),
                // $.get(la_url + "/tipoProducto/" + "1667" + "/" + $(codp).val() + '/fulfillment',
                $.get(la_url + "/tipoProducto/" + parametro_origen.CODIGO_POSTAL + "/" + $(codp).val() + '/fulfillment',
                  // $.get(la_url + "/tipoProducto/" + 1000 + "/" + -10 + '/fulfillment',

                  function (data2) {
                    //console.log(data2);
                    $("#ful_cod-sap").val(data2.nroClienteSap);
                    for (var e = 0; e < tp.length; e++) {
                      $.each(data2.tproductos, function (i, item) {

                        if (data2.tproductos[i].descripcionProd === tp[e]) {
                          var n = tp[e].split(" ")[1];
                          $("." + n).removeAttr("disabled");
                          if ($("#ful_check_pickup").val() == 'no') {
                            $("." + n).attr("disabled", true);
                          }
                        }

                        if (data2.tproductos[i].codigoProducto === "CP") {
                          $("#ful_CP").val("1");
                        }
                        if (data2.tproductos[i].codigoProducto === "EP") {
                          $("#ful_EP").val("1");
                        }
                        if (data2.tproductos[i].codigoProducto === "ND") {
                          $("#ful_UP").val("1");
                        }
                      });
                    }
                    // var matSap;
                    // var matSap0;
                    // var matSapH;
                    console.log($("input[name='_token']").val())
                    $.post(la_url + "/consultaActivado",
                      { token: $("input[name='_token']").val() },
                      function (data3) {
                        console.log("success 3 ")

                        //console.log(JSON.parse(data3));
                        if (JSON.parse(data3).verificar == "1") {
                          var tipoEntrga = $("#ful_tipoEntrega").val();
                          var ttpp = "";
                          if (tipoEntrga == "domicilio") {
                            tipoEntrga = "D";
                          } else {
                            tipoEntrga = "S";
                          }

                          //-- valores medidas
                          // $("#ful_largo").val(1);
                          // $("#ful_ancho").val(1);
                          // $("#ful_alto").val(1);
                          // $("#ful_peso").val(1);
                          // $("#ful_valorContenido").val(1);
                          var eLargo = parseFloat($("#largoDS").val());
                          var eAncho = parseFloat($("#anchoDS").val());
                          var eAlto = parseFloat($("#alturaDS").val());
                          let pesoTotal = obtenerPesoTotal(document.getElementById("hiddenContadores").value);
                          $("#pesoDS").val(pesoTotal);
                          var ePeso = pesoTotal
                          let precioTotal = obtenerPrecioTotal(document.getElementById("hiddenContadores").value);
                          $("#valorDS").val(precioTotal);
                          var eValor = precioTotal;
                          // var eLargo = '1'
                          // var eAncho = '1'
                          // var eAlto = '1'
                          // var ePeso = '1'
                          // var eValor = '1'
                          console.log("-------------")
                          console.log($("#ful_cp_origen").val())
                          console.log($("#ful_idCliente").val())

                          console.log($("#ful_cod-sap").val())

                          console.log($("#ful_narz").val())

                          console.log($("#ful_codigoProO").val())

                          console.log("NUEVO MÉTODO...")
                          console.log(eLargo, eAncho, eAlto)

                          var matSapClasico;
                          var matSapExpreso;
                          var matSapHoy;
                          console.log(ePeso)
                          $("#ful_CLASICO")
                            .removeClass("d-none text-danger")
                            .addClass("text-primary")
                            .text("Cargando...");
                          $("#ful_EXPRESO")
                            .removeClass("d-none text-danger")
                            .addClass("text-primary")
                            .text("Cargando...");
                          $("#ful_HOY")
                            .removeClass("d-none text-danger")
                            .addClass("text-primary")
                            .text("Cargando...");
                          $.when(
                            $.post(la_url + "/valNEpreimpo", {
                              token: $("input[name='_token']").val(),
                              idCliente: $("#ful_idCliente").val(),
                              codSap: $("#ful_cod-sap").val(),
                              tipoEntrga: tipoEntrga,
                              rsO: $("#ful_narz").val(),
                              codProvR: $("#ful_codigoProO").val(),
                              cpD: $(codp).val(),
                              cpO: $("#ful_cp_origen").val(),
                              codProvD: $(provincia).val(),
                              ttpp: "CP",
                              eLargo: eLargo,
                              eAncho: eAncho,
                              eAlto: eAlto,
                              ePeso: ePeso,
                              eValor: eValor,
                            }), // Hacer la solicitud para CP
                            $.post(la_url + "/valNEpreimpo", {
                              token: $("input[name='_token']").val(),
                              idCliente: $("#ful_idCliente").val(),
                              codSap: $("#ful_cod-sap").val(),
                              tipoEntrga: tipoEntrga,
                              rsO: $("#ful_narz").val(),
                              codProvR: $("#ful_codigoProO").val(),
                              cpD: $(codp).val(),
                              cpO: $("#ful_cp_origen").val(),
                              codProvD: $(provincia).val(),
                              ttpp: "EP",
                              eLargo: eLargo,
                              eAncho: eAncho,
                              eAlto: eAlto,
                              ePeso: ePeso,
                              eValor: eValor,
                            }), // Hacer la solicitud para EP
                            $.post(la_url + "/valNEpreimpo", {
                              token: $("input[name='_token']").val(),
                              idCliente: $("#ful_idCliente").val(),
                              codSap: $("#ful_cod-sap").val(),
                              tipoEntrga: tipoEntrga,
                              rsO: $("#ful_narz").val(),
                              codProvR: $("#ful_codigoProO").val(),
                              cpD: $(codp).val(),
                              cpO: $("#ful_cp_origen").val(),
                              codProvD: $(provincia).val(),
                              ttpp: "ND",
                              eLargo: eLargo,
                              eAncho: eAncho,
                              eAlto: eAlto,
                              ePeso: ePeso,
                              eValor: eValor,
                            }) // Hacer la solicitud para UP
                          ).then(function (responseCP, responseEP, responseUP) {
                            console.log("RESPUESTA DE LOS POST:", responseCP, responseEP, responseUP)
                            // Asignar matSap desde la respuesta de CP
                            var d5 = JSON.parse(responseCP[0]);
                            if ((d5.entity.listaEnvios[0].estado.toUpperCase() === "OK") && ($("#ful_CP").val() == "1")) {
                              console.log("ok en clasico")
                              matSapClasico = d5.entity.listaEnvios[0].codigoDeMaterialSAP;
                            }

                            // Asignar matSap0 desde la respuesta de EP
                            var d7 = JSON.parse(responseEP[0]);
                            if ((d7.entity.listaEnvios[0].estado.toUpperCase() === "OK") && ($("#ful_EP").val() == "1")) {
                              console.log("ok en expreso")
                              matSapExpreso = d7.entity.listaEnvios[0].codigoDeMaterialSAP;
                            }

                            // Asignar matSapH desde la respuesta de UP
                            var dH = JSON.parse(responseUP[0]);
                            if ((dH.entity.listaEnvios[0].estado.toUpperCase() === "OK") && ($("#ful_UP").val() == "1")) {
                              console.log("ok en paq.ar hoy")
                              matSapHoy = dH.entity.listaEnvios[0].codigoDeMaterialSAP;
                            }
                            console.log("codSap obtenidos:", [matSapClasico, matSapExpreso, matSapHoy])
                            if (matSapClasico !== undefined || matSapExpreso !== undefined || matSapHoy !== undefined) {
                              console.log("cotizarNE: ", matSapClasico, matSapExpreso, matSapHoy)
                              // Realizar la solicitud a /cotizarNE con los valores definidos
                              $.post(la_url + "/cotizarNE", {
                                token: $("input[name='_token']").val(),
                                idCliente: $("#ful_idCliente").val(),
                                codSapClasico: matSapClasico,
                                codSapExpreso: matSapExpreso,
                                codSapHoy: matSapHoy,
                                FullFilment: true,
                                ePeso: ePeso,

                              }).then(function (data) {
                                if (typeof data === 'string' && data.startsWith("Error")) {
                                  console.log("Se produjo un error:", data);
                                  $("#ful_CLASICO").removeClass("text-primary").text("");
                                  // .addClass("text-danger");
                                  $("#ful_pqClasic").attr("disabled", "disabled");
                                  if ($("#ful_pqClasic").is(":checked")) {
                                    $("#ful_pqClasic").prop("checked", false);
                                    $("#ful_producTi").val("-1");
                                    $("#ful_tipo_producto").val("");
                                  }
                                  $("#ful_EXPRESO").removeClass("text-primary").text("");
                                  // .addClass("text-danger");
                                  $("#ful_pqExpress").attr("disabled", "disabled");
                                  if ($("#ful_pqExpress").is(":checked")) {
                                    $("#ful_pqExpress").prop("checked", false);
                                    $("#ful_producTi").val("-1");
                                    $("#ful_tipo_producto").val("");
                                  }
                                  $("#ful_HOY").removeClass("text-primary").text("");
                                  // .addClass("text-danger");
                                  $("#ful_pqHoy").attr("disabled", "disabled");
                                  if ($("#ful_pqHoy").is(":checked")) {
                                    $("#ful_pqHoy").prop("checked", false);
                                    $("#ful_producTi").val("-1");
                                    $("#ful_tipo_producto").val("");
                                  }
                                } else {
                                  // $.post(la_url + "/fulfillment/material-armado", {
                                  //   token: $("input[name='_token']").val(),
                                  //   ePeso: ePeso,
                                  // }).then(function (res) {
                                  //   resultado = res;

                                  //   console.log("Respuesta: MATERIAL", resultado);
                                  //   console.log("Respuesta:", resultado);
                                  // });
                                  var d = JSON.parse(data);
                                  var precioTotalClasico,
                                    precioTotalExpreso,
                                    precioTotalHoy;
                                  console.log("Respuesta de cotizar CAMBIO", d);
                                  if (matSapClasico && !matSapExpreso && !matSapHoy) {
                                    console.log("OK, undefined, undefined");
                                    precioTotalClasico =
                                      d.entity.listaDeEnviosAPreimponer[0].precioTotal;
                                  }
                                  if (matSapClasico && matSapExpreso && !matSapHoy) {
                                    console.log("OK, OK, undefined");
                                    precioTotalClasico =
                                      d.entity.listaDeEnviosAPreimponer[0].precioTotal;
                                    precioTotalExpreso =
                                      d.entity.listaDeEnviosAPreimponer[1].precioTotal;
                                  }
                                  if (matSapClasico && !matSapExpreso && matSapHoy) {
                                    console.log("OK, undefined, OK");
                                    precioTotalClasico =
                                      d.entity.listaDeEnviosAPreimponer[0].precioTotal;
                                    precioTotalHoy =
                                      d.entity.listaDeEnviosAPreimponer[1].precioTotal;
                                  }
                                  if (!matSapClasico && !matSapExpreso && matSapHoy) {
                                    console.log("undefined, undefined, OK");
                                    precioTotalHoy =
                                      d.entity.listaDeEnviosAPreimponer[0].precioTotal;
                                  }
                                  if (!matSapClasico && matSapExpreso && matSapHoy) {
                                    console.log("undefined, OK, OK");
                                    precioTotalExpreso =
                                      d.entity.listaDeEnviosAPreimponer[0].precioTotal;
                                    precioTotalHoy =
                                      d.entity.listaDeEnviosAPreimponer[1].precioTotal;
                                  }
                                  if (!matSapClasico && matSapExpreso && !matSapHoy) {
                                    console.log("undefined, OK, undefined");
                                    precioTotalExpreso =
                                      d.entity.listaDeEnviosAPreimponer[0].precioTotal;
                                  }
                                  if (matSapClasico && matSapExpreso && matSapHoy) {
                                    console.log("OK, OK, OK");
                                    precioTotalClasico =
                                      d.entity.listaDeEnviosAPreimponer[0].precioTotal;
                                    precioTotalExpreso =
                                      d.entity.listaDeEnviosAPreimponer[1].precioTotal;
                                    precioTotalHoy =
                                      d.entity.listaDeEnviosAPreimponer[2].precioTotal;
                                  }
                                  let precioTotalFinalArmado = parseFloat(d.entity.listaDeEnviosAPreimponer[d.entity.listaDeEnviosAPreimponer.length - 1].precioTotal);

                                  if (precioTotalClasico) {
                                    let total = parseFloat(precioTotalClasico) + parseFloat(precioTotalFinalArmado);

                                    $("#ful_CLASICO")
                                      .removeClass("text-primary text-danger")
                                      .text(
                                        // " $ " + FormatearNumero( parseFloat(precioTotalClasico) + parseFloat(precioTotalFinalArmado))
                                        " $ " + Ful_formatearNumero(total.toString())
                                      );
                                    // console.log("precio Clásico: ", parseFloat(precioTotalClasico) + parseFloat(precioTotalFinalArmado));
                                    console.log("precio Clásico: ", total);
                                  } else {
                                    $("#ful_CLASICO").removeClass("text-primary").text("");
                                    // .addClass("text-danger");
                                    $("#ful_pqClasic").attr("disabled", "disabled");
                                    if ($("#ful_pqClasic").is(":checked")) {
                                      $("#ful_pqClasic").prop("checked", false);
                                      $("#ful_producTi").val("-1");
                                      $("#ful_tipo_producto").val("");
                                    }
                                  }
                                  if (precioTotalExpreso) {
                                    let total = parseFloat(precioTotalExpreso) + parseFloat(precioTotalFinalArmado);

                                    $("#ful_EXPRESO")
                                      .removeClass("text-primary text-danger")
                                      .text(
                                        " $ " + Ful_formatearNumero(total.toString())
                                      );
                                    // console.log("precio Expreso: ",  parseFloat(precioTotalExpreso) + parseFloat(precioTotalFinalArmado));
                                    console.log("precio Expreso: ", total);
                                  } else {
                                    $("#ful_EXPRESO").removeClass("text-primary").text("");
                                    // .addClass("text-danger");
                                    $("#ful_pqExpress").attr("disabled", "disabled");
                                    if ($("#ful_pqExpress").is(":checked")) {
                                      $("#ful_pqExpress").prop("checked", false);
                                      $("#ful_producTi").val("-1");
                                      $("#ful_tipo_producto").val("");
                                    }
                                  }
                                  if (precioTotalHoy) {
                                    let total = parseFloat(precioTotalHoy) + parseFloat(precioTotalFinalArmado);

                                    $("#ful_HOY")
                                      .removeClass("text-primary text-danger")
                                      .text(
                                        // " $ " + FormatearNumero(  parseFloat(precioTotalHoy) + parseFloat(precioTotalFinalArmado))
                                        " $ " + Ful_formatearNumero(total.toString())
                                      );
                                    // console.log("precio Hoy: ",   parseFloat(precioTotalHoy) + parseFloat(precioTotalFinalArmado));
                                    console.log("precio Hoy: ", total);
                                    $("#ful_pqHoy").removeAttr("disabled");

                                  } else {
                                    $("#ful_HOY").removeClass("text-primary").text("");
                                    // .addClass("text-danger");
                                    $("#ful_pqHoy").attr("disabled", "disabled");
                                    if ($("#ful_pqHoy").is(":checked")) {
                                      $("#ful_pqHoy").prop("checked", false);
                                      $("#ful_producTi").val("-1");
                                      $("#ful_tipo_producto").val("");
                                    }
                                  }
                                }
                              });
                            } else {
                              console.log("Ningún valor de matSAP válido, no se puede realizar el post.");
                              $("#ful_CLASICO").removeClass("text-primary").text("");
                              // .addClass("text-danger");
                              $("#ful_pqClasic").attr("disabled", "disabled");
                              if ($("#ful_pqClasic").is(":checked")) {
                                $("#ful_pqClasic").prop("checked", false);
                                $("#ful_producTi").val("-1");
                                $("#ful_tipo_producto").val("");
                              }
                              $("#ful_EXPRESO").removeClass("text-primary").text("");
                              // .addClass("text-danger");
                              $("#ful_pqExpress").attr("disabled", "disabled");
                              if ($("#ful_pqExpress").is(":checked")) {
                                $("#ful_pqExpress").prop("checked", false);
                                $("#ful_producTi").val("-1");
                                $("#ful_tipo_producto").val("");
                              }
                              $("#ful_HOY").removeClass("text-primary").text("");
                              // .addClass("text-danger");
                              $("#ful_pqHoy").attr("disabled", "disabled");
                              if ($("#ful_pqHoy").is(":checked")) {
                                $("#ful_pqHoy").prop("checked", false);
                                $("#ful_producTi").val("-1");
                                $("#ful_tipo_producto").val("");
                              }
                            }
                          }).fail(function () {
                            console.log("FALLÓ EL WHEN Y LOS POSTS")
                          });

                        }
                      }
                    )
                      .fail(function (data3) {
                        if (data3.status == "403") {
                          window.location.reload(true);
                        }
                      });
                  }
                );
              }
            }
          }
        );
      }
    },
    error: function (error) {
      console.log("expiro la seseion")
      window.location.href = "sesion-expirada";
    }
  }
  );


}

//--------------  mapa  ------------------------------------------------------------------------//
function ful_initMap() {
  map = L.map("ful_map").setView([-34.6158238, -58.4332985], 14); // por defecto 13
  console.log("MAPPPPPPPPAAAAAAAA 123123123")
  console.log(map)
  L.tileLayer("https://wms.ign.gob.ar/geoserver/gwc/service/tms/1.0.0/capabaseargenmap@EPSG%3A3857@png/{z}/{x}/{-y}.png", {
    maxZoom: 19,
    attribution: "",
  }).addTo(map);
  //setUpPoint();
}
function ful_limpiarMapa() {
  for (let i = 0; i < markers.length; i++) {
    map.removeLayer(markers[i]);
  }
}
function ful_setUpPoint() {
  $("#ful_sucursalDestino2").on("change", function () {
    // console.log("Alexis: test entra")
    ful_limpiarMapa();
    let contadores = $('#hiddenContadores').val();
    console.log(contadores)

    if (!contadores) {
      $('#ful_errores_tabla').text('Falta agregar almenos un sku');
      $('#ful_provincia2').val('-1')
      $('#ful_sucursalDestino2').val('-1')
      $('#ful_provincia').val('-1')
      $('#ful_sucursalDestino').val('-1')
      return;
    }
    var provCod = $("#ful_provincia2 option:selected").val();
    var codSuc = $("#ful_sucursalDestino2 option:selected").attr("class");


    $.post(la_url + "/getCoordenadas",
      {
        token: $("input[name='_token']").val(),
        codProv: provCod,
        codSuc: codSuc,
        tipo: "E",
      },
      function (data) {
        // console.log(data)

        if (data.length && $("#flagCla").val() == "n") {
          data = data[0];
          // console.log(map);
          console.log("MAPAAAAAA 333333");
          //pongo las marcas de todas las provincias para que pueda ver las distintas opciones de sucursales
          for (i = 0; i < data.sucursales_provincia.length; i++) {
            if (data.sucursales_provincia[i].latitud != null && data.sucursales_provincia[i].longitud != null) {
              var n = [data.sucursales_provincia[i].latitud, data.sucursales_provincia[i].longitud];
              let sucu = data.sucursales_provincia[i].codigoSucursal;

              var marker = L.marker(n).addTo(map)
                .on('click', function () {
                  $("#ful_sucursalDestino2 option").each(function () {
                    if ($(this).hasClass(sucu)) {
                      $(this).prop("selected", true);
                    }
                  });
                })
                .bindPopup(
                  data.sucursales_provincia[i].descripcion + ' | ' + data.sucursales_provincia[i].domicilio + '<br> <small class="d-flex justify-content-center">' + data.sucursales_provincia[i].horario + '</small>'
                );

              //servirá para limpiar el mapa
              markers.push(marker);
            }
          }

          var n = [data.position.lat, data.position.lng];
          map.flyTo(n, 15);
          //nombre del lugar, direccion y horarios
          var marker = L.marker(n).addTo(map)
            .on('click', function () {
              $("#ful_sucursalDestino2 option").each(function () {
                if ($(this).hasClass(codSuc)) {
                  $(this).prop("selected", true);
                }
              });
            })
            .bindPopup(
              data.datos_sucursal.descripcion + ' | ' + data.datos_sucursal.domicilio + '<br> <small class="d-flex justify-content-center">' + data.datos_sucursal.horario + '</small>'
            ).openPopup();
          //servirá para limpiar el mapa
          markers.push(marker);
          // console.log(data, n);
        }
      }
    );
  });
}
function ful_obtenerSucOrigenDest() {
  $("#ful_provincia2").on("change", function () {
    var e = $("#ful_provincia2 option:selected").val();
    var action = "E";
    if (e != "-1") {
      // $.post(la_url + "/consultarSO",
      //   { token: $("input[name='_token']").val(), codProv: e, action: action },
      //   function (data) {
      //     var res = JSON.parse(data);
      //      $("#ful_sucursalDestino2").empty();
      //     $("#ful_sucursalDestino2").append(
      //       $("<option></option>").attr("value", "-1").text("-")
      //     );
      //     $.each(res.sucursales, function (i, item) {
      //       $("#ful_sucursalDestino2").append(
      //         $("<option></option>")
      //           .attr("value", res.sucursales[i].cp)
      //           .text(res.sucursales[i].descripcion)
      //           .addClass(res.sucursales[i].codigoSucursal)
      //       );
      //     });

      //     //only for modEdit
      //     if (isEditing) {

      //       var opciones = $("#ful_sucursalDestino2").find("option");

      //        opciones.prop('selected', false);

      //       var opcionSeleccionada = $("#ful_sucursalDestino2").find("." + sucDestinoNue);

      //       if (opcionSeleccionada.length > 0) {
      //         opcionSeleccionada.prop('selected', true);
      //       }

      //       $("#ful_sucursalDestino2").change();
      //     }
      //   }
      // );
      $.post(la_url + "/consultarSO", {
        token: $("input[name='_token']").val(),
        codProv: e,
        action: action
      })
        .done(function (data) {
          var res = JSON.parse(data);

          $("#ful_sucursalDestino2").empty();
          $("#ful_sucursalDestino2").append(
            $("<option></option>").attr("value", "-1").text("-")
          );

          $.each(res.sucursales, function (i, item) {
            $("#ful_sucursalDestino2").append(
              $("<option></option>")
                .attr("value", res.sucursales[i].cp)
                .text(res.sucursales[i].descripcion)
                .addClass(res.sucursales[i].codigoSucursal)
            );
          });

          // only for modEdit
          if (isEditing) {
            var opciones = $("#ful_sucursalDestino2").find("option");
            opciones.prop('selected', false);

            var opcionSeleccionada = $("#ful_sucursalDestino2").find("." + sucDestinoNue);
            if (opcionSeleccionada.length > 0) {
              opcionSeleccionada.prop('selected', true);
            }

            $("#ful_sucursalDestino2").change();
          }
        })
        .fail(function (xhr, status, error) {
          if (xhr.status === 401) {
            window.location.href = 'sesion-expirada';
          }
        });
    }
  });
}

/*
Funcion generica para la validacion de cp-origen y cp-destino
REQUIERE: objeto provicia y codigo postal ingresado por el usuario, funcion ful_llamadaVCP
*/

function ful_checkCP(provincia, codp) {

  $(provincia).on("change", function () {
    var n = Number($("#estDD2").val());
    n += 1;
    $("#estDD2").val(n);
    if ($(codp).val() != "") {
      if (!$("input[name='tipoProduc']").is(":checked")) {
        $("input[name='tipoProduc']").prop("checked", false);
      }
      let contadores = $('#hiddenContadores').val();
      console.log(contadores)

      if (!contadores) {
        $('#ful_errores_tabla').text('Falta agregar almenos un sku');
        return;
      } else {
        ful_llamadaVCP($(provincia), $(codp));
      }
    }
  });
  $(codp).on("input", function () {
    var m = Number($("#estDD2").val());
    m += 1;
    $("#estDD2").val(m);
    if ($(codp).val().length == 4 && $(provincia).val() != "-1") {
      if (!$("input[name='tipoProduc']").is(":checked")) {
        $("input[name='tipoProduc']").prop("checked", false);
      }
      let contadores = $('#hiddenContadores').val();
      console.log(contadores)

      if (!contadores) {
        $('#ful_errores_tabla').text('Falta agregar almenos un sku');
        return;
      } else {
        ful_llamadaVCP($(provincia), $(codp));
      }
    }
  });
}
function ful_checkCP2(provincia, codp) {
  $(codp).on("change", function () {
    console.log("checkcp2")

    var n = Number($("#estDD").val());
    n += 1;
    $("#estDD").val(n);
    if ($(codp).val().length == 4 && $(provincia).val() != "-1") {
      if (!$("input[name='tipoProduc']").is(":checked")) {
        $("input[name='tipoProduc']").prop("checked", false);
      }
      let contadores = $('#hiddenContadores').val();
      console.log(contadores)

      if (!contadores) {
        $('#ful_errores_tabla').text('Falta agregar almenos un sku');
        return;
      } else {
        ful_llamadaVCP($(provincia), $(codp));
      }
    }
  });
}
function ful_controlMesajeErrorResumen() {
  var mje = "";


  if (mje !== "") {

    $("#provincia").prop("selectedIndex", 0);
    $("#provincia2").prop("selectedIndex", 0);
    $("#sucursalDestino2").prop("selectedIndex", 0);
    $("#cpCpa").val();
    $("#nf_resumen_faltante").removeClass("d-none");
    $("#nf_resumen_faltante > small").html(mje);
  }
  return mje === "";
}
function ful_guardarEnvio(esGuardar = true) {
  console.log("test")
  console.log(isEditing)

  const seleccionado = document.querySelector('input[name="tipoProduc"]:checked');
  console.log(seleccionado);

  if (seleccionado) {
    document.getElementById('tipo_producto').value = seleccionado.value;
    console.log($("#tipo_producto").val());
  }
  var dataSet = $("#fil_dataSet").find("input").serialize();

  if (isEditing) {


    $.ajax({
      type: "PUT",
      url: la_url + "/fulfillment/envio/" + envioID,
      data: dataSet,
      dataType: "json",
      success: function (result) {
        //console.log(result);
        if (result == undefined || result.error == undefined) {
          $("#fil_error-ne-guardado").removeClass("d-none");
        } else {
          if (result.error == "1") {
            $("#fil_error-ne-guardado").removeClass("d-none");
            console.log(result.msg);
          } else {
            $("#fil_id_envios").val(envioID);
            $("#fil_estadoEnvio").val("1");
            $("#fil_ediOri").css({ color: "#858789", "pointer-events": "none" });
            $("#fil_ediPaq").css({ color: "#858789", "pointer-events": "none" });
            $("#fil_ediDes").css({ color: "#858789", "pointer-events": "none" });
            $("#fil_verifi-ne-guardado").removeClass("d-none");
            $("#fil_next")
              .attr("disabled", "disabled")
              .removeClass("btn-ne-s")
              .addClass("btn-desabilitar-d");
            $("#fil_prev")
              .attr("disabled", "disabled")
              .removeClass("btn-atras-ne")
              .addClass("btn-desabilitar-d");
            if ($("#fil_pp").length) {
              $("#fil_pagar")
                .removeAttr("disabled")
                .removeClass("btn-pagar-d")
                .addClass("btn-pagar");
            }
            if (esGuardar) {
              window.location.href = la_url + '/mis-envios';
            } else {
              //si lo llamo desde pagar, pago
              // console.log('entro a pagar desde guardar');
              $("#fil_pagar").attr("disabled", "disabled")
                .removeClass("btn-pagar")
                .addClass("btn-pagar-d");

              ful_pagar();
            }
          }
        }
      },
      error: function (XMLHttpRequest, textStatus, errorThrown) {
        // alert2(
        //   "Se ha producido un error, intenta nuevamente.",
        //   "window.reload();"
        // );
        // on_error_session(XMLHttpRequest, textStatus, errorThrown);
      },
      dataFilter: function (data, type) {
        return data;
      },
    });
  } else {
    console.log(la_url + "/fulfillment/guardarPedido")

    $.post(la_url + "/fulfillment/guardarPedido", dataSet, function (data) {
      //alert(data);
      var regexIdEnvio = new RegExp("^[0-9]{1,10}$");
      //- data != 'Error'
      if (regexIdEnvio.test(data)) {
        $("#fil_id_envios").val(data);
        $("#fil_estadoEnvio").val("1");
        $("#fil_ediOri").css({ color: "#858789", "pointer-events": "none" });
        $("#fil_ediPaq").css({ color: "#858789", "pointer-events": "none" });
        $("#fil_ediDes").css({ color: "#858789", "pointer-events": "none" });
        $("#fil_verifi-ne-guardado").removeClass("d-none");
        $("#fil_next")
          .attr("disabled", "disabled")
          .removeClass("btn-ne-s")
          .addClass("btn-desabilitar-d");
        $("#fil_prev")
          .attr("disabled", "disabled")
          .removeClass("btn-atras-ne")
          .addClass("btn-desabilitar-d");
        if ($("#fil_pp").length) {
          $("#fil_pagar")
            .removeAttr("disabled")
            .removeClass("btn-pagar-d")
            .addClass("btn-pagar");
        }
        if (esGuardar) {
          window.location.reload();
        } else {
          //si lo llamo desde pagar, pago
          // console.log('entro a pagar desde guardar');
          $("#fil_pagar").attr("disabled", "disabled")
            .removeClass("btn-pagar")
            .addClass("btn-pagar-d");

          ful_pagar();
        }
      } else {
        $("#fil_error-ne-guardado").removeClass("d-none");
      }
    }).fail(function (data) {
      if (data.status == "403") {
        window.location.reload(true);
      }
    });
  }
}


function mostrarOcultar2(obj) {
  var c = "#" + $(obj).attr("id") + "2";
  $(obj).on("click", function () {
    if ($(this).hasClass("bi-chevron-down")) {
      $(this).removeClass("bi-chevron-down");
      $(this).addClass("bi-chevron-up");

      if ($(c).hasClass("d-none")) {
        $(c).removeClass("d-none");
      } else {
        $(c).addClass("d-none");
      }
    } else {
      $(this).removeClass("bi-chevron-up");
      $(this).addClass("bi-chevron-down");

      if ($(c).hasClass("d-none")) {
        $(c).removeClass("d-none");
      } else {
        $(c).addClass("d-none");
      }
    }
  });
}
function validarInputs() {
  let tipoEntrega = $("#ful_tipoEntrega").val();
  let esValido = true;

  if (tipoEntrega === 'sucursal') {
    esValido = validarInputsVacios('#ful_nars2') && esValido;
    esValido = validarSelectVacio('#ful_provincia2') && esValido;
    esValido = validarSelectVacio('#ful_sucursalDestino2') && esValido;
    esValido = validarInputsVacios('#ful_correoElectronico2') && esValido;
    esValido = validarRadioSeleccionado('tipoProduc') && esValido;

  } else if (tipoEntrega === 'domicilio') {
    esValido = validarInputsVacios('#ful_nars') && esValido;
    esValido = validarSelectVacio('#ful_provincia') && esValido;
    esValido = validarInputsVacios('#ful_localidad') && esValido;
    esValido = validarInputsVacios('#ful_direCompleta') && esValido;
    esValido = validarInputsVacios('#ful_cpCpa') && esValido;
    esValido = validarInputsVacios('#ful_correoElectronico') && esValido;
    esValido = validarRadioSeleccionado('tipoProduc') && esValido;

  }

  return esValido;
}
function validarRadioSeleccionado(nombreCampoRadio) {
  const radios = document.querySelectorAll(`input[name="${nombreCampoRadio}"]`);
  const seleccionado = document.querySelector(`input[name="${nombreCampoRadio}"]:checked`);
  let isValid = seleccionado !== null;

  radios.forEach(function (radio) {
    if (!isValid) {
      $("#ful_tipoProduc").addClass('tipoProducto-error'); // add red border if none selected
    } else {
      $("#ful_tipoProduc").removeClass('tipoProducto-error'); // remove red border
    }
  });

  return isValid;
}
function validarInputsVacios(selector) {
  let inputsVacios = false;

  $(selector).each(function () {
    const valor = $(this).val().trim();

    if (!valor) {
      $(this).addClass('input-error'); // clase que pone el borde rojo
      inputsVacios = true;
    } else {
      $(this).removeClass('input-error'); // remueve el rojo si está bien
    }
  });

  return !inputsVacios; // true si todos están completos
}
function validarSelectVacio(selector) {
  const select = $(selector);
  const valor = select.val();

  if (!valor || valor === "-1" || valor === "") {
    select.addClass('input-error');
    return false;
  } else {
    select.removeClass('input-error');
    return true;
  }
}
function obtenerPesoTotal(valor) {
  let itemsSeleccionados = JSON.parse(valor); // Convertir string a array de objetos

  let totalPeso = 0;
  itemsSeleccionados.forEach(function (item) {
    totalPeso += parseFloat(item.peso); // Sumamos el campo 'peso'
  });

  console.log("Peso total:", totalPeso);
  return totalPeso;
}
function obtenerPrecioTotal(valor) {
  let itemsSeleccionados = JSON.parse(valor);

  let totalPrecio = 0;
  itemsSeleccionados.forEach(function (item) {
    totalPrecio += parseFloat(item.precio);
  });

  console.log("precio total:", totalPrecio);
  return totalPrecio;
}
function fulInitModEnvio() {
  console.log(datasku);
  datasku.forEach(function (item) {
    // Limpiar espacios del SKU para comparar correctamente
    const sku = item.SKU.trim();

    // Buscar el td que contiene ese SKU exacto
    $('td').each(function () {
      const text = $(this).text().trim();

      if (text === sku) {
        // Encontramos el td con el SKU → buscar el input en la misma fila
        const input = $(this).closest('tr').find('input.counter-input');
        // input.val(item.cantidad).trigger("input");
        input.val(item.cantidad); // jQuery set value
        input[0].dispatchEvent(new Event("input", { bubbles: true })); // dispara el evento real

      }
    });
  });
  //-- step one
  loading();

  // Nombre / Apellido
  // $("#ful_inputOrigen").val(modEnvioData["origen_nombre"]);
  // $("#ful_origen").addClass("trueOne");
  console.log("agregue trueOne");
  if (modEnvioData["logistica"] == "drop_off") {
    // $("#ful_checkSucursal").click();

    // Suc Provincia Origen
    // $("#ful_sucursalProvinciaOrigen").val(modEnvioData["origen_provincia"]);

    setTimeout(function () {
      // activate change()
      // $("#ful_sucursalProvinciaOrigen").change();
    }, 1000);
  } else {
    // $("#ful_checkPickUp").click();
    $("#ful_dirOrigen option#" + modEnvioData["origen_cp"]).prop("selected", true);
    $("#ful_dirOrigen").change();
  }

  //-- step two
  //medidas frecuentes
  // $("#ful_medidasFrecuentes").val("-1");
  $("#ful_origen").removeClass("trueOne");
  // $("#ful_medidasPaquete").addClass("trueTwo");
  // largo
  // $("#ful_largo").val(modEnvioData["largo"]);

  // ancho
  // $("#ful_ancho").val(modEnvioData["ancho"]);

  // alto
  // $("#ful_alto").val(modEnvioData["altura"]);

  // peso
  // $("#ful_peso").val(modEnvioData["peso"] / 1000);

  // valor
  let valCont = modEnvioData["valor"];
  valCont = valCont.replace(",", "") / 100;
  $("#ful_valorContenido").val(valCont);

  // setMedidas();

  //-- step three
  $("#ful_nroOpcional").val(modEnvioData["orderNumber"]);
  //tipo Entrega
  $("#ful_tipoEntrega").val(modEnvioData["tipo_entrega"]).trigger("change");
  // $("#ful_medidasPaquete").removeClass("trueTwo");
  $("#ful_eDestino").addClass("trueThree");
  console.log(modEnvioData);

  // suc
  if (modEnvioData["tipo_entrega"] == "sucursal") {
    $("[id$=D2]").removeClass("d-none");
    $("[id$=D]").addClass("d-none");

    $("#ful_estadoControlDestino").val("sucursal");

    /*if (!document.querySelector('#map').children.length > 0)
            initMap();*/

    //nombre apellido
    $("#ful_nars2").val(modEnvioData["destino_nombre"]);

    // email dest
    $("#ful_correoElectronico2").val(modEnvioData["destino_mail"]);

    //Código de Área
    $("#ful_codArea2").val(modEnvioData["destino_cod_area_celular"]);

    // celular dest
    $("#ful_celular3").val(modEnvioData["destino_celular"]);
    //d-1
    $("#ful_provincia2").val(modEnvioData["destino_provincia"]);
    $("#ful_provincia2").change();
    console.log("modEnvioData");
    console.log(modEnvioData);
    setTimeout(function () {
      // activate change()
      $("#DU").text(
        $("#ful_provincia2 option:selected").text() +
        ", " +
        $(
          '#ful_sucursalDestino2 option[class="' +
          modEnvioData["destino_sucursal"] +
          '"]'
        ).text()
      );
      ful_llamadaVCP($("#ful_provincia2"), $("#ful_sucursalDestino2"));
      $(
        "input[name='tipoProduc'][value='" +
        modEnvioData["tipo_producto"] +
        "']"
      ).prop("checked", true);
      $("#ful_producTi").val(modEnvioData["tipo_producto"]);
      $("#ful_tipo_producto").val(modEnvioData["tipo_producto"]);
    }, 1000);
  } else {
    $("[id$=D2]").addClass("d-none");
    $("[id$=D]").removeClass("d-none");

    $("#ful_estadoControlDestino").val("domicilio");
    // domicilio

    //nombre apellido
    $("#ful_nars").val(modEnvioData["destino_nombre"]);

    // localidad dest
    $("#ful_localidad").val(modEnvioData["destino_localidad"]);

    //Código de Área
    $("#ful_codArea").val(modEnvioData["destino_cod_area_celular"]);

    //Código de Área
    $("#ful_celular").val(modEnvioData["destino_celular"]);

    // direccion dest
    // LOS ENVIOS DESDE 1.5 PREVIOS A ESTOS CAMBIOS TENIAN INSERTADOS SN EN ALTURA POR DEFECTO, ESO HACE QUE EN EL ROTULO DE 1.5 EN DOMICILIO APAREZCA SN EN ALTURA
    // A PARTIR DEL 18-01-24, LOS ENVIOS GENERADOS EN 1.5 TENDRAN EN EL CAMPO ALTURA '-' Y SN SERÁ RESERVADO POR EL MOMENTO PARA 1.0 QUE TIENE  LA ALTURA OBLIGATORIA
    var piso = modEnvioData["destino_piso"] != '' && modEnvioData["destino_piso"] != null ? ' P: ' + modEnvioData["destino_piso"] : '';
    var departamento = modEnvioData["destino_departamento"] != '' && modEnvioData["destino_departamento"] != null ? ' D: ' + modEnvioData["destino_departamento"] : '';

    if (modEnvioData["destino_direccion"] != '') //&&  modEnvioData["destino_altura"] != 'SN' 
    {
      var direccion = modEnvioData["destino_direccion"];

      if ((modEnvioData["destino_altura"] != '-')) {
        //si no viene de 1.5 puede que tenga altura, piso y depto
        direccion += ' ' + modEnvioData['destino_altura'] + piso + departamento;
      }

    }
    else {
      var direccion = modEnvioData["destino_calle"] + ' ' + modEnvioData["destino_altura"] + piso + departamento;
    }

    $("#ful_direCompleta").val(direccion);

    // email dest
    $("#ful_correoElectronico").val(modEnvioData["destino_mail"]);

    //Cod Area Dest

    $("#ful_codArea").val(modEnvioData["destino_cod_area_celular"]);


    // celular dest
    $("#ful_celular").val(modEnvioData["destino_celular"]);

    // observaciones dest
    $("#ful_observaciones").val(modEnvioData["destino_observaciones"]);

    //d-2
    $("#ful_provincia").val(modEnvioData["destino_provincia"]);
    $("#ful_provincia").change();

    $("#DU").text($("#ful_provincia option:selected").text());

    setTimeout(function () {
      // activate change()
      $("#ful_cpCpa").val(modEnvioData["destino_cp"]);
      ful_llamadaVCP($("#ful_provincia"), $("#ful_cpCpa"));
      $(
        "input[name='tipoProduc'][value='" +
        modEnvioData["tipo_producto"] +
        "']"
      ).prop("checked", true);
      $("#ful_producTi").val(modEnvioData["tipo_producto"]);
      $("#ful_tipo_producto").val(modEnvioData["tipo_producto"]);
    }, 1000);
  }
  //-- setup resumen
  $("#ful_DN").text(modEnvioData["destino_nombre"]);
  setTimeout(function () {
    unloading();
  }, 5000);
}
function ful_formPago() {
  console.log("form-pagar")
  console.log($("#ful_estadoControlDestino").val())

  $("#pagar")
    .attr("disabled", "disabled")
    .removeClass("btn-pagar")
    .addClass("btn-pagar-d");

  //console.log($('#eDestino').find('input, select, textarea').serialize());
  //alert($('#estadoControl').val());
  if ($("#ful_estadoControlDestino").val() == "domicilio") {
    //if (valCamposNE($('#tipoEntrega')) && valCamposNE($('#cpCpa')) && valCamposNE($('#nars')) && valCamposNE($('#correoElectronico')) && valCamposNE($('#provincia')) && valCamposNE($('#celular')) && valCamposNE($('#localidad')) && valCamposNE($('#direCompleta')) && valTE()) {
    // var camposVacios = valCamposNEO($("#eDestino"));
    // var checkProducto = valTE();
    // var validacionMail = validarMailNE($("#correoElectronico"));
    var camposVacios = true;
    var checkProducto = true;
    var validacionMail = true;
    var telOk = validarTelefonoCompat($("#ful_codArea"), $("#ful_celular"));
    console.log("PAGO Domicilio")

    if (camposVacios && checkProducto && validacionMail && telOk) {
      $("#DN").text($("#nars").val());
      $("#rsDestino").val($("#nars").val());
      $("#DU").text($("#provincia option:selected").text());
      if ($("#mosDes").hasClass("bi-chevron-up")) {
        $("#mosDes").removeClass("bi-chevron-up");
        $("#mosDes").addClass("bi-chevron-down");
        $("#mosDes2").removeClass("d-none");
      }
      //---  setup para guardar el envio p/domicilio  ---------------------------------------//
      // $("#origen_nombre").val("totuguitas"); // ok
      $("#origen_nombre").val(parametro_origen.SUC_NOMBRE); // ok
      $("#origen_fantasia").val();
      $("#origen_mail").val(); //-> buscar
      // $("#input_origen_provincia").val("B"); // harcodeado
      $("#input_origen_provincia").val(parametro_origen.SUC_PROVINCIA); // harcodeado
      $("#input_origen_sucursal").val(); // esto no es necesario xq tiene pickup
      $("#cpOrigenSucu").val(); // se pasa vacio xq es p/domicilio.
      $("#origenPickup").val($("#ful_codigoProO").val());
      $("#remitente_localidad").val();
      $("#remitente_provincia").val();
      $("#remitente_cp").val();
      $("#origen_observaciones").val(); //--> no se esta usando en el nuevo modelo
      $("#pesoDS").val();
      $("#largoDS").val();
      $("#anchoDS").val();
      $("#alturaDS").val();
      $("#valorDS").val();
      $("#tipoDestino").val($("#ful_tipoEntrega").val());
      $("#destino_nombre").val($("#ful_nars").val());
      $("#destino_provincia").val($("#ful_provincia").val());
      $("#retiraensucu").val("N");
      $("#destino_sucursal").val();
      $("#cpDestiSucu").val();
      $("#destino_lockers").val();
      $("#destino_localidad").val($("#ful_localidad").val());
      $("#destino_direccion").val($("#ful_direCompleta").val());
      $("#destino_calle").val($("#ful_direCompleta").val());
      // $("#destino_altura").val("SN");
      $("#destino_altura").val("-");
      $("#destino_piso").val();
      $("#destino_departamento").val();
      $("#destino_observaciones").val($("#ful_observaciones").val());
      $("#destino_cp").val($("#ful_cpCpa").val());
      $("#destino_cod_area").val();
      $("#destino_telefono").val($("#ful_celular").val());
      $("#destino_cod_area_celular").val($("#ful_codArea").val());
      $("#destino_celular").val($("#ful_celular").val());
      $("#destino_mail").val($("#ful_correoElectronico").val());
      // $("#postalOrigen").val("1667");
      $("#postalOrigen").val(parametro_origen.CODIGO_POSTAL);
      $("#postalDestino").val($("#ful_cpCpa").val());
      $("#val_destino").val($("#ful_tipoEntrega").val());
      $("#nrOfer").val($("#ful_nroOpcional").val());
      // $("#tipo_producto").val("ND");
      //------------------------------------------------------------------------------//

      //$('#pagar').removeAttr('disabled').removeClass('btn-pagar-d').addClass('btn-pagar');
      ful_guardarEnvio(false);
    } else {
      limpiarNF3();

      if (!camposVacios || !checkProducto) {
        mostrarNF3("* Campo obligatorio <br>");
      }

      $("#nf3").removeClass("d-none");
      if (!validacionMail) {
        $("#nf3").append("<br>* El email debe ser válido");
      }
    }
  } else if ($("#ful_estadoControlDestino").val() == "sucursal") {
    // if (valCamposNE($('#tipoEntrega')) && valCamposNE($('#nars2')) && valCamposNE($('#provincia2')) && valCamposNE($('#sucursalDestino2')) && valCamposNE($('#correoElectronico2')) && valCamposNE($('#celular2')) && valTE()) {
    // var camposVacios = valCamposNEO($("#eDestino"));
    // var checkProducto = valTE();
    // var validacionMail = validarMailNE($("#correoElectronico2"));
    var camposVacios = true;
    var checkProducto = true;
    var validacionMail = true;
    var telOk = validarTelefonoCompat($("#ful_codArea2"), $("#ful_celular3"));
    console.log("PAGO SUCURSAL")

    if (camposVacios && checkProducto && validacionMail && telOk) {
      $("#DN").text($("#nars2").val());
      $("#rsDestino").val($("#nars2").val());
      $("#DU").text(
        $("#sucursalDestino2 option:selected").text() +
        ", " +
        $("#provincia2 option:selected").text()
      );
      if ($("#mosDes").hasClass("bi-chevron-up")) {
        $("#mosDes").removeClass("bi-chevron-up");
        $("#mosDes").addClass("bi-chevron-down");
        $("#mosDes2").removeClass("d-none");
      }
      //---  setup para guardar el envio p/sucursal  ---------------------------------------//
      // $("#origen_nombre").val("tortuguitas"); // ok
      $("#origen_nombre").val(parametro_origen.SUC_NOMBRE); // ok
      $("#origen_fantasia").val();
      $("#origen_mail").val(); //-> buscar
      $("#input_origen_provincia").val(parametro_origen.SUC_PROVINCIA); // codigo provincia de la sucursal
      // $("#input_origen_provincia").val("B"); // codigo provincia de la sucursal
      //  $("#input_origen_sucursal").val("O6123"); // codigo sucursal
      $("#input_origen_sucursal").val(parametro_origen.CODIGO_SUCURSAL); // codigo sucursal
      $("#cpOrigenSucu").val($("#ful_cp_origen").val()); // se pasa vacio xq es p/domicilio.
      $("#origenPickup").val($("#ful_codigoProO").val());
      $("#remitente_localidad").val();
      $("#remitente_provincia").val();
      $("#remitente_cp").val();
      $("#origen_observaciones").val(); //--> no se esta usando en el nuevo modelo
      $("#pesoDS").val();
      $("#largoDS").val();
      $("#anchoDS").val();
      $("#alturaDS").val();
      $("#valorDS").val();
      $("#tipoDestino").val($("#ful_tipoEntrega").val());
      $("#destino_nombre").val($("#ful_nars2").val());
      $("#destino_provincia").val($("#ful_provincia2").val());
      $("#retiraensucu").val("S");
      $("#destino_sucursal").val(
        $("#ful_sucursalDestino2 option:selected").attr("class")
      );
      $("#cpDestiSucu").val(); //-> $('#sucursalDestino2').val() codigo postal de la sucursal
      $("#destino_lockers").val();
      $("#destino_localidad").val($("#ful_localidad").val());
      $("#destino_direccion").val($("#ful_direCompleta").val());
      $("#destino_calle").val();
      $("#destino_altura").val();
      $("#destino_piso").val();
      $("#destino_departamento").val();
      $("#destino_observaciones").val($("#ful_observaciones").val());
      $("#destino_cp").val($("#ful_sucursalDestino2").val());
      $("#destino_cod_area").val();
      $("#destino_telefono").val($("#ful_celular3").val());
      $("#destino_cod_area_celular").val($("#ful_codArea2").val());
      $("#destino_celular").val($("#ful_celular3").val());
      $("#destino_mail").val($("#ful_correoElectronico2").val());
      // $("#postalOrigen").val("1667");
      $("#postalOrigen").val(parametro_origen.CODIGO_POSTAL);
      $("#postalDestino").val($("#ful_sucursalDestino2").val());
      $("#val_destino").val($("#ful_tipoEntrega").val());
      $("#nrOfer").val($("#ful_nroOpcional").val());
      // $("#tipo_producto").val("ND");

      //------------------------------------------------------------------------------//

      $("#origen_mail").val($("#ful_correoElectronico").val());
      //$('#pagar').removeAttr('disabled').removeClass('btn-pagar-d').addClass('btn-pagar');
      ful_guardarEnvio(false);
    } else {
      $("#nf3").html("* Campo obligatorio");
      $("#nf3").removeClass("d-none");
      if (!validacionMail) {
        $("#nf3").append("<br>* El email debe ser valido");
      }
    }
  } else {
    $("#tipoEntrega").addClass("border border-danger");
    $("#nf3").removeClass("d-none");
    /*$('#nf3').removeClass('d-none');
            $('#tipoProduc').addClass('border border-danger');*/
  }

}
function ful_pagar() {
  loading()
  console.log("PAGAR ENTRO")
  console.log($("#fil_estadoEnvio").val())
  if ($("#fil_estadoEnvio").val() == "1") {
    console.log('paso validacion pagar');
    $.ajax({
      url: la_url + "/mis-envios-post",
      type: "POST",
      data: {
        token: $("input[name='_token']").val(),
        id_envio: $("#fil_id_envios").val(),
      },
      headers: {
        "x-csrf-token": $("input[name='_token']").val(),
      },
      success: function (res) {
        console.log('pagar okey, hago submit');
        console.log(res);
        setTimeout(function () {
          $("#formPagar").submit();
          unloading();
        }, 500);

        // $("#formPagar").submit();
      },
      error: function (res) {
        unloading();
        console.log("Error:", res);
      },
    });
  }
}
function ful_setUpPointCla() {
  //$('#sucursalDestino2').on('change', function () {
  var provCod = $("#ful_provincia2 option:selected").val();
  var codSuc = $("#ful_sucursalDestino2 option:selected").attr("class");
  $.post(la_url + "/getCoordenadas",
    {
      token: $("input[name='_token']").val(),
      codProv: provCod,
      codSuc: codSuc,
      tipo: "E",
    },
    function (data) {
      if (data.length) {
        data = data[0];
        var n = [data.position.lat, data.position.lng];
        map.flyTo(n, 15);
        var marker = L.marker(n).addTo(map);
        console.log(data, n);
      }
    }
  );
  //});
}
function Ful_formatearNumero(numeroFormatear) {
  let numero = numeroFormatear.toString();

  // Dividir parte entera y decimal
  let partes = numero.split(".");
  let parteEntera = partes[0];
  let parteDecimal = (partes[1] || "00").substring(0, 2); // cortar sin redondear

  // Asegurar al menos 2 dígitos decimales
  parteDecimal = parteDecimal.padEnd(2, "0");

  // Formatear miles con puntos
  parteEntera = parteEntera.replace(/\B(?=(\d{3})+(?!\d))/g, ".");

  return parteEntera + "," + parteDecimal;
}
