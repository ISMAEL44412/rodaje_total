(function () {
  enlaceSeleccionado();
  menuDesplegable();
})();

function enlaceSeleccionado() {
  const enlaceSeleccionado = document.querySelector("#seleccionado");

  if (enlaceSeleccionado) {
    console.log(enlaceSeleccionado);
    enlaceSeleccionado.classList.add("enlaceSeleccionado");
  }
}

function menuDesplegable() {
  const navegacionMenu = document.querySelector('.menu-btn');
  const enlaces = document.querySelector('.enlaces');

  function comprobarTamano() {
    const windowsSize = window.innerWidth;
    if (windowsSize < 768) {
      navegacionMenu.classList.remove('ocultar');
      navegacionMenu.classList.add('mostrar');
      enlaces.classList.add('ocultar');
    } else {
      navegacionMenu.classList.remove('mostrar');
      navegacionMenu.classList.add('ocultar');
      enlaces.classList.remove('ocultar');
    }
  }

  function mostrarMenu() {
    const menuBtn = document.querySelector('.menu-btn');
    const enlaces = document.querySelector('.enlaces');
    menuBtn.addEventListener("click", (event) => {
      enlaces.classList.toggle('ocultar');
      enlaces.classList.add('enlaces');
    });
  }

  comprobarTamano();
  window.addEventListener('resize', comprobarTamano);

  mostrarMenu();
}