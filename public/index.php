<?php
include_once __DIR__ . "/../app/views/templates/header.php";
?>
    <section class="header-principal contenedor">
      <div class="header-principal__contenido">
        <h1>Encontrà tu pròxima moto. <span>vivì la libertad.</span></h1>
        <p>Descubrí nuestra amplia variedad de motocicletas, compará modelos y encontrá la ideal para vos. Tu próxima
          aventura comienza acá.</p>
      </div>
      <div class="header__enlaces">
        <a href="#" class="header-motos">Ver motos</a>
        <a href="#" class="header-contactar">Contactanos</a>
      </div>
    </section>
  </header>
  <main class="main ">
    <section class="informacion">
      <div class="contenedor informacion__contenedor">
        <div class="main__info">
          <img class="icono" src="assets/icons/escudo.svg" alt="icono de informacion">
          <p>Compra segura <span>100% confiable</span></p>
        </div>
        <div class="main__info">
          <img class="icono" src="assets/icons/tag.svg" alt="icono de informacion">
          <p>Mejores precios <span>Competitivos</span></p>
        </div>
        <div class="main__info">
          <img class="icono" src="assets/icons/union.svg" alt="icono de informacion">
          <p>Financiacion facil <span>y rapida</span></p>
        </div>
        <div class="main__info">
          <img class="icono" src="assets/icons/auriculares.svg" alt="icono de informacion">
          <p>Soporte pos-venta <span>siempre con vos!</span></p>
        </div>
      </div>
    </section>
    <!-- Filtros-->
    <section class="seccion-filtros">
      <div class="contenedor seccion-filtros__contenedor">
        <div class="filtros-estado">
          <button data-estado="todas" title="Todas las motos" id="todas" class="filtro-activo">Todas</button>
          <button data-estado="nuevas" title="Motos nuevas" id="nuevas">Nuevas</button>
          <button data-estado="usadas" title="Motos Usadas" id="usadas">Usadas</button>
          <button data-estado="electricas" title="Motos electricas" id="electricas">Electricas</button>
        </div>
        <div class="filtros-busqueda">
          <label class="campo-marca" for="marca">
            <span>Marca</span>
            <select name="marca" id="marca">
              <option value="todas" selected>Todas</option>
              <option value="honda">Honda</option>
              <option value="yamaha">Yamaha</option>
              <option value="royal">Royal Enfield</option>
              <option value="bajaj">Bajaj</option>
            </select>
          </label>
          <label class="campo-tipo" for="tipo">
            <span>Tipo de moto</span>
            <select name="tipo" id="tipo">
              <option value="todas" selected>Todas</option>
              <option value="cub">Cub</option>
              <option value="calle">Calle / Urbana</option>
              <option value="naked">Naked</option>
              <option value="on-off">On-off</option>
              <option value="enduro">Enduro</option>
              <option value="scooter">Scooter</option>
              <option value="touring">Touring / Trail</option>
              <option value="custom">Custom / Chopper</option>
              <option value="deportiva">Deportiva</option>
              <option value="cuatriciclo">Cuatriciclo / UTV</option>
            </select>
          </label>
          <label class="campo-ubicacion" for="ubicacion">
            <span>Ubicacion</span>
            <select name="ubicacion" id="ubicacion">
              <option value="todas" selected>Todo el país</option>
              <option value="salta">Salta</option>
              <option value="jujuy">Jujuy</option>
              <option value="tucuman">Tucumán</option>
              <option value="buenos-aires">Buenos Aires / CABA</option>
              <option value="cordoba">Córdoba</option>
            </select>
          </label>
          <button type="button" class="boton-buscar" id="buscar" title="buscar">Buscar</button>
        </div>
      </div>
    </section>

    <!-- Marcas -->
    <section class="contenedor seccion-marcas">
      <div class="titulo-seccion">
        <h2>Las mejores marcas <span>Explorá las principales marcas</span></h2>
        <a href="#">Ver todas las marcas <img class="icono icono-flecha" src="assets/icons/flecha-derecha.svg"
            alt="flecha derecha"></a>
      </div>
      <div class="marcas-carrusel">
        <div class="marcas">
          <div class="marca">
            <img src="assets/img/logos/honda.avif" alt="logo de Honda" class="marca__imagen" width="150">
            <p class="marca__titulo">Honda</p>
          </div>
          <div class="marca">
            <img src="assets/img/logos/bmw.avif" alt="logo de BMW" class="marca__imagen" width="150">
            <p class="marca__titulo">Bmw</p>
          </div>
          <div class="marca">
            <img src="assets/img/logos/harley-davidson.avif" alt="logo de Harley Davidson" class="marca__imagen"
              width="150">
            <p class="marca__titulo">Harley Davidson</p>
          </div>
          <div class="marca">
            <img src="assets/img/logos/yamaha.avif" alt="logo de Yamaha" class="marca__imagen" width="150">
            <p class="marca__titulo">Yamaha</p>
          </div>
          <div class="marca">
            <img src="assets/img/logos/k.avif" alt="logo de Kawasaki" class="marca__imagen" width="150">
            <p class="marca__titulo">Kawasaki</p>
          </div>
          <div class="marca">
            <img src="assets/img/logos/suzuki.avif" alt="logo de Suzuki" class="marca__imagen" width="150">
            <p class="marca__titulo">Suzuki</p>
          </div>
          <div class="marca">
            <img src="assets/img/logos/royale.avif" alt="logo de Royal Enfield" class="marca__imagen" width="150">
            <p class="marca__titulo">Royal Enfield</p>
          </div>
          <div class="marca">
            <img src="assets/img/logos/benelli.avif" alt="logo de Benelli" class="marca__imagen" width="150">
            <p class="marca__titulo">Benelli</p>
          </div>
        </div>
      </div>
    </section>
    <!-- Motos -->
    <section class="contenedor seccion-motos">
      <div class="titulo-seccion">
        <h2>Modelos destacados <span>Modelos populares</span></h2>
        <a href="#">Ver todas las motos <img class="icono icono-flecha" src="assets/icons/flecha-derecha.svg"
            alt="flecha derecha"></a>
      </div>
      <div class="motos">
        <div class="moto">
          <img src="assets/img/motos/CB650R.avif" alt="Moto Honda CB650R" class="moto__imagen">
          <p class="moto__titulo">Honda CB650R</p>
          <div class="motos__enlaces">
            <a class="motos__enlace" href="#">Ver más</a>
            <a class="motos__enlace asesoramiento" href="#">Asesoramiento</a>
          </div>
        </div>
        <div class="moto">
          <img src="assets/img/motos/yamahamt09.avif" alt="Moto Honda CB650R" class="moto__imagen">
          <p class="moto__titulo">Yamaha mt-09</p>
          <div class="motos__enlaces">
            <a class="motos__enlace" href="#">Ver más</a>
            <a class="motos__enlace asesoramiento" href="#">Asesoramiento</a>
          </div>
        </div>
        <div class="moto">
          <img src="assets/img/motos/z-900.avif" alt="Moto Honda CB650R" class="moto__imagen">
          <p class="moto__titulo">z-900</p>
          <div class="motos__enlaces">
            <a class="motos__enlace" href="#">Ver más</a>
            <a class="motos__enlace asesoramiento" href="#">Asesoramiento</a>
          </div>
        </div>

        <div class="moto">
          <img src="assets/img/motos/GSX-S1000.avif" alt="Moto Honda CB650R" class="moto__imagen">
          <p class="moto__titulo">GSX-S1000</p>
          <div class="motos__enlaces">
            <a class="motos__enlace" href="#">Ver más</a>
            <a class="motos__enlace asesoramiento" href="#">Asesoramiento</a>
          </div>
        </div>
        <div class="moto">
          <img src="assets/img/motos/harley.avif" alt="Moto Honda CB650R" class="moto__imagen">
          <p class="moto__titulo">Harley-Davidson Sportster</p>
          <div class="motos__enlaces">
            <a class="motos__enlace" href="#">Ver más</a>
            <a class="motos__enlace asesoramiento" href="#">Asesoramiento</a>
          </div>
        </div>
        <div class="moto">
          <img src="assets/img/motos/01.avif" alt="Moto Honda CB650R" class="moto__imagen">
          <p class="moto__titulo">BMW R1300 GS </p>
          <div class="motos__enlaces">
            <a class="motos__enlace" href="#">Ver más</a>
            <a class="motos__enlace asesoramiento" href="#">Asesoramiento</a>
          </div>
        </div>
      </div>
    </section>
    <section class="cta-final">
      <div class="cta-final__contenido contenedor">
        <div class="cta-final__texto">
          <p class="cta-final__subtitulo">Elegí tu moto</p>
          <h2> Más que una moto, <span class="cta-final__texto-span">Es una forma de vida.</span></h2>
          <p class="cta-final__parrafo">Financiación, aseguramiento y el mejor seguro, para salir a la ruta sin problemas.</p>
        </div>
        <div class="cta-final__imagen">
          <img src="assets/img/ui/hero-footer.avif" alt="Imagen de moto cta-final">
        </div>
      </div>
      </div>
    </section>
  </main>
<?php 
include_once __DIR__ . "/../app/views/templates/footer.php";
?>
</body>

</html>