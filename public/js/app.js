(function () {
  enlaceSeleccionado();
  menuDesplegable();
  carrusel();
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
    const menuSvg = document.querySelector('.menu-icono');
    const enlaces = document.querySelector('.enlaces');
    menuBtn.addEventListener("click", (event) => {
      enlaces.classList.toggle('ocultar');

      if (!enlaces.classList.contains('ocultar')) {
        menuSvg.src = "./assets/icons/x.svg";
        menuSvg.alt = "Icono ocultar menu"
      } else {
        menuSvg.src = "./assets/icons/menu.svg";
        menuSvg.alt = "Icono mostrar menu"
      }
      enlaces.classList.add('enlaces');
    });
  }

  comprobarTamano();
  window.addEventListener('resize', comprobarTamano);

  mostrarMenu();
}

function carrusel() {
  const carruselMarcas = document.querySelector(".marcas-carrusel");
  const listaMarcas = document.querySelector(".marcas");

  if (carruselMarcas && listaMarcas) {
    const clon = listaMarcas.cloneNode(true);
    clon.setAttribute("aria-hidden", "true"); // Evita que los lectores de pantalla lean las marcas dos veces
    carruselMarcas.appendChild(clon);
  }
}