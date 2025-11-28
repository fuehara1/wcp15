document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".btn-increase").forEach(function (btn) {
        btn.addEventListener("click", function () {
            agregarProductoBolsa();
        });
    });
});
function agregarProductoBolsa(dato) {
    console.log("Agrego producto...", dato)

}
