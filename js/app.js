(function () {
  enlaceSeleccionado();
})();

function enlaceSeleccionado() {
  const enlaceSeleccionado = document.querySelector("#seleccionado");

  if (enlaceSeleccionado) {
    console.log(enlaceSeleccionado);
    enlaceSeleccionado.classList.add("enlaceSeleccionado");
  }
}