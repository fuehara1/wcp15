function nuevos_envios() {
  $('a[data-bs-toggle="tab"]').on("shown.bs.tab", function (e) {
    var target = $(e.target).attr("href"); // activated tab
    var trueOne = $("#origen").attr("id");
    var trueTwo = $("#medidasPaquete").attr("id");
    var trueThree = $("#eDestino").attr("id");
    console.log("trueOne:", trueOne);
    if (target == "#panel2" && trueTwo == "#medidasPaquete") {
      $("#destino").removeClass("botontab-estadoinicial");
      // $('#ulenvios').css('background-position-y','-33px');
      cambiarClass("#envio", "botontab", "botontabsel");
      cambiarClass("#destino", "botontab", "botontabsel");
      cambiarClass("#producto", "botontabsel", "botontab");

      $("#panel1, #panel3").removeClass("active show");
      $("#etiqueta-datosdel").html("Destino");
      $("#envio-destino-nombre").focus();
    } else if (target == "#panel3" && trueThree == "#eDestino") {
      $("#producto").removeClass("botontab-estadoinicial");
      // $('#ulenvios').css('background-position-y','-66px');
      cambiarClass("#envio", "botontab", "botontabsel");
      cambiarClass("#destino", "botontab", "botontabsel");
      cambiarClass("#producto", "botontab", "botontabsel");

      $("#panel1, #panel2").removeClass("active show");
      $("#etiqueta-datosdel").html("Paquete");
      $("#tipo_producto").focus();
    } else if (target == "#panel1" && trueOne == "#origen") {
      // $('#ulenvios').css('background-position-y','0px');
      cambiarClass("#envio", "botontab", "botontabsel");
      cambiarClass("#destino", "botontabsel", "botontab");
      cambiarClass("#producto", "botontabsel", "botontab");

      $("#panel2, #panel3").removeClass("active show");
      $("#etiqueta-datosdel").html("Origen");
      $("#envio-origen-provincia").focus();
    }

    let $curr = $(".tabenvios a[href='" + target + "']").parent();

    $(".tabenvios li").removeClass();

    $curr.addClass("active");
    $curr.prevAll().addClass("visited");
    $(".tabenvios li").addClass("lienvios");

    $("#ulenvios li").each(function () {
      if ($(this).hasClass("visited") || $(this).hasClass("active")) {
        let $i = $(this).find("i");
        $i.removeClass("bi-circle");
        $i.addClass("bi-circle-fill");
      } else {
        let $i = $(this).find("i");
        $i.addClass("bi-circle");
        $i.removeClass("bi-circle-fill");
      }
    });
  });
}

console.log("estoy aca desde js");
