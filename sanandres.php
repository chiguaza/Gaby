<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="CSS/SliderSuperior.css" />
    <link rel="stylesheet" href="CSS/servicios.css" />
    <link rel="stylesheet" href="CSS/InfMenu.css" />
    <style>
      body {
        box-sizing: border-box;
        margin: 0 auto;
        max-width: 1600px;
      }
      .presentacion {
        background-color: #0fac36ad;
        /* height: 70vh; */
        display: flex;
        margin: 15px 0;
        padding: 15px 10px;
      }
      .presentacion-img {
        width: 60%;
        overflow: hidden;
      }
      .presentacion-foto {
        width: 100%;
      }
      .pre-foto {
        border-radius: 50%;
      }
      .presentacion-txt {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 6px;
        text-align: center;
        width: 40%;
      }
      .presentacion-t1 {
        font-size: calc(15px + 2vw);
        margin-bottom: 25px;
      }
      .presentacion-t2 {
        font-size: calc(12px + 1.5vw);
        margin-bottom: 20px;
        color: rgb(214, 247, 29);
      }
      .presentacion-descripcion {
        font-size: calc(10px + 1vw);
      }

      /* Contenedor responsivo con relación de aspecto 16:9 */
      .video-container {
        position: relative;
        width: 80%;
        height: 0;
        padding-bottom: 45%; /* 9/16 = 0.5625 → 56.25%, pero puedes ajustarlo según el video */
        margin: 0 auto; /* Centra el video horizontalmente */
      }

      /* Ajusta el iframe dentro del contenedor */
      .video-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: 0;
      }
      .servicios {
        background-color: #fff;
        font-size: 20px;
      }
      .stroke1 {
        text-align: center;
        background-image: linear-gradient(
          90deg,
          #ff0000,
          #fed90f,
          #00a2ff,
          #09f1b8
        );
        background-clip: text;
        -webkit-text-stroke-color: transparent;
        -webkit-text-stroke-width: calc(1em / 8);
        -webkit-background-clip: text;
        color: #000119;
        font-size: 10vw;
        font-weight: 700;
        /* letter-spacing: calc(5px + 5vw); */
      }
      .stroke2 {
        text-align: center;
        background-image: linear-gradient(
          90deg,
          #ff00d2,
          #fed90f,
          #00a2ff,
          #09f1b8
        );
        background-clip: text;
        -webkit-text-stroke-color: transparent;
        -webkit-text-stroke-width: calc(1em / 16);
        -webkit-background-clip: text;
        color: black;
        font-size: 4vw;
        font-weight: 700;
        /* letter-spacing: calc(2px + 1vw); */
      }
      .stroke {
        font-size: 22px;
        color: white;
      }
      .gracias {
        background-color: #0fac36ad;
        text-align: center;
      }
      .rs-int {
        display: flex;
        justify-content: center;
      }
      .rs-li img {
        background-color: #0e0b0b3f;
      }
      .mail-whatsap {
        display: flex;
        text-align: center;
        justify-content: space-evenly;
        flex-direction: row;
        color: #0f8f40;
      }
      .contacto {
        max-width: 450px;
        border: 2px solid black;
        /* box-shadow: 15px 15px red; */
        border: #0f1033a2 5px double;
        margin: 25px 0;
      }
      .input-wm {
        width: 60px;
        background-color: #0ca03d;
        border-radius: 20px;
      }

      @media (max-width: 800px) {
        .mail-whatsap {
          flex-direction: column;
          align-items: center;
        }
      }
      @media (max-width: 700px) {
        .presentacion {
          display: block;
        }
        .presentacion-img {
          width: 100%;
        }
        .presentacion-txt {
          width: 100%;
        }
      }
    </style>
  </head>
  <body>
    <!-- <h1>Esta es la pagiana de la Hosteira San ANdres</h1> -->
    <div class="slider-superior">
      <ul>
        <li><img src="LP/SANANDRES/IMAGES/S1.jpg" alt="" /></li>
        <li><img src="LP/SANANDRES/IMAGES/S2.jpg" alt="" /></li>
        <li><img src="LP/SANANDRES/IMAGES/S3.jpg" alt="" /></li>
        <li><img src="LP/SANANDRES/IMAGES/S4.jpg" alt="" /></li>
      </ul>
    </div>
    <div class="presentacion">
      <div class="presentacion-img">
        <img
          class="presentacion-foto"
          src="LP/SANANDRES/IMAGES/naturaleza.jpg"
          alt=""
        />
      </div>
      <div class="presentacion-txt">
        <h1 class="presentacion-t1">Bienvenidos a la Hosteria San Andres</h1>
        <h2 class="presentacion-t2">Donde la naturaleza te abraza</h2>
        <p class="presentacion-descripcion">
          Ubicado en Río Blanco, Morona Santiago, Ecuador. Un refugio de agua
          cristalina, flora exuberante y fauna única. Ideal para desconectarte
          del mundo y reconectarte contigo mismo.
        </p>
      </div>
    </div>
    <div class="presentacion">
      <div class="presentacion-img">
        <img
          class="presentacion-foto pre-foto"
          src="LP/SANANDRES/IMAGES/rl.JPG"
          alt=""
        />
      </div>
      <div class="presentacion-txt">
        <h1 class="presentacion-t1">Rodrigo López Bermeo, propietario</h1>
        <h2 class="presentacion-t2">
          Te invito a vivir una experiencia inolvidable
        </h2>
        <p class="presentacion-descripcion">
          En San Andrés hemos creado un espacio donde cada detalle está pensado
          para tu bienestar. Ven y déjate envolver por la tranquilidad de la
          Amazonía.
        </p>
      </div>
    </div>

    <div class="video-container">
      <iframe
        src="https://www.youtube.com/embed/rreMCKnYtEk?si=7yr8bXyol_VLorvG"
        title="YouTube video player"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen
      >
      </iframe>
    </div>
    <div class="container">
      <header>
        <h1>La Hostería San Andrés ofrece los siguientes servicios</h1>
        <p class="intro">
          Para ajustarnos a todos los gustos, preferencias y presupuesto de un
          público variado, exigente y exquisito, ofrecemos:
        </p>
      </header>

      <!-- Sección de Hospedaje -->
      <div class="accordion">
        <input type="checkbox" id="hospedaje" class="accordion-input" />
        <label for="hospedaje" class="accordion-label">
          <h1>HOSPEDAJE</h1>
          <h2>
            En un ambiente natural, cálido y amigable con el medio ambiente
          </h2>
        </label>
        <div class="accordion-content">
          <div class="category-description"></div>
          <div class="services">
            <!-- Servicio 1 -->
            <div class="service">
              <div class="image-container">
                <a href="#modal-hospedaje1">
                  <img
                    src="LP/SANANDRES/IMAGES/hospedaje1.jpg"
                    alt="Habitación individual"
                    class="service-image"
                  />
                </a>
              </div>
              <div class="service-details">
                <h3 class="service-title">Habitación Individual</h3>
                <p class="service-description">
                  Habitación completamente amoblada, con servicios del WiFi,
                  agua caliente, baño privado, TV.
                </p>
                <p class="service-price">$20 por persona (incluye desayuno)</p>
              </div>
            </div>

            <!-- Servicio 2 -->
            <div class="service">
              <div class="image-container">
                <a href="#modal-hospedaje2">
                  <img
                    src="LP/SANANDRES/IMAGES/hospedaje2.jpg"
                    alt="Habitación compartida"
                    class="service-image"
                  />
                </a>
              </div>
              <div class="service-details">
                <h3 class="service-title">Habitación Compartida</h3>
                <p class="service-description">
                  Habitación completamente amoblada, con servicios del WiFi,
                  agua caliente, baño privado, TV.
                </p>
                <p class="service-price">$17 por persona (incluye desayuno)</p>
              </div>
            </div>

            <!-- Servicio 3 -->
            <div class="service">
              <div class="image-container">
                <a href="#modal-hospedaje3">
                  <img
                    src="LP/SANANDRES/IMAGES/hospedaje3.jpg"
                    alt="Habitación para grupos"
                    class="service-image"
                  />
                </a>
              </div>
              <div class="service-details">
                <h3 class="service-title">Habitación para Grupos</h3>
                <p class="service-description">
                  Descuentos especiales para grupos. Incluye desayuno,
                  habitación completamente amoblada, WiFi, agua caliente, baño
                  privado, TV.
                </p>
                <p class="service-price">Precios especiales para grupos</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Sección de Piscinas -->
      <div class="accordion">
        <input type="checkbox" id="piscinas" class="accordion-input" />
        <label for="piscinas" class="accordion-label"
          >PISCINAS, TOBOGÁN, SAUNA <br />
          Con agua natural, pura que sale de las entrañas de la selva, sin
          químicos</label
        >
        <div class="accordion-content">
          <div class="category-description"></div>
          <div class="services">
            <!-- Servicio 1 -->
            <div class="service">
              <div class="image-container">
                <a href="#modal-piscinas">
                  <img
                    src="LP/SANANDRES/IMAGES/piscinas.jpg"
                    alt="Piscinas y tobogán"
                    class="service-image"
                  />
                </a>
              </div>
              <div class="service-details">
                <h3 class="service-title">Piscinas, Tobogán e Hidromasaje</h3>
                <p class="service-description">
                  Disponemos de piscinas con agua cristalina, que hace juego con
                  el ambiente natural, para adultos y niños. El hidromasaje que
                  nos permite relajar nuestro cuerpo y permite un descanso
                  saludable.
                </p>
                <p class="service-price">$3 por persona</p>
              </div>
            </div>

            <!-- Servicio 2 -->
            <div class="service">
              <div class="image-container">
                <a href="#modal-tobogan">
                  <img
                    src="LP/SANANDRES/IMAGES/tobogan.jpg"
                    alt="Tobogán"
                    class="service-image"
                  />
                </a>
              </div>
              <div class="service-details">
                <h3 class="service-title">Tobogán Acuático</h3>
                <p class="service-description">
                  Disfruta de nuestro tobogán con agua natural y cristalina.
                </p>
                <p class="service-price">$3 por persona</p>
              </div>
            </div>

            <!-- Servicio 3 -->
            <div class="service">
              <div class="image-container">
                <a href="#modal-ninos">
                  <img
                    src="LP/SANANDRES/IMAGES/foto1.jpg"
                    alt="Piscina para niños"
                    class="service-image"
                  />
                </a>
              </div>
              <div class="service-details">
                <h3 class="service-title">Piscina para Niños</h3>
                <p class="service-description">
                  Área especial para niños con equipos para aprender a nadar.
                </p>
                <p class="service-price">$2 para niños hasta 10 años</p>
              </div>
            </div>

            <!-- Servicio 4 -->
            <div class="service">
              <div class="image-container">
                <a href="#modal-grupos">
                  <img
                    src="LP/SANANDRES/IMAGES/foto2.jpg"
                    alt="Descuentos para grupos"
                    class="service-image"
                  />
                </a>
              </div>
              <div class="service-details">
                <h3 class="service-title">Descuentos para Grupos</h3>
                <p class="service-description">
                  Disfruta de descuentos especiales para grupos familiares o
                  empresariales.
                </p>
                <p class="service-price">Precios especiales para grupos</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Sección de Alimentación -->
      <div class="accordion">
        <input type="checkbox" id="alimentacion" class="accordion-input" />
        <label for="alimentacion" class="accordion-label"
          >ALIMENTACIÓN <br />
          Disponemos de varios platos, dando especial preferencia al uso de los
          productos de nuestra zona, como una forma de bienvenida a nuestros
          turistas.</label
        >
        <div class="accordion-content">
          <div class="category-description"></div>
          <div class="services">
            <!-- Plato 1 -->
            <div class="service">
              <div class="image-container">
                <a href="#modal-plato1">
                  <img
                    src="LP/SANANDRES/IMAGES/plato1.jpg"
                    alt="Ayampaco"
                    class="service-image"
                  />
                </a>
              </div>
              <div class="service-details">
                <h3 class="service-title">Ayampaco</h3>
                <p class="service-description">
                  Delicioso ayampaco con ensalada, yuca, plátano y agua
                  aromática.
                </p>
                <p class="service-price">$4</p>
              </div>
            </div>

            <!-- Plato 2 -->
            <div class="service">
              <div class="image-container">
                <a href="#modal-plato2">
                  <img
                    src="LP/SANANDRES/IMAGES/plato2.jpg"
                    alt="Caldo de gallina criolla"
                    class="service-image"
                  />
                </a>
              </div>
              <div class="service-details">
                <h3 class="service-title">Caldo de Gallina Criolla</h3>
                <p class="service-description">
                  Caldo de gallina criolla, con yuca y guayusa.
                </p>
                <p class="service-price">$5</p>
              </div>
            </div>

            <!-- Plato 3 -->
            <div class="service">
              <div class="image-container">
                <a href="#modal-plato3">
                  <img
                    src="LP/SANANDRES/IMAGES/plato3.jpg"
                    alt="Tres carnes a la brasa"
                    class="service-image"
                  />
                </a>
              </div>
              <div class="service-details">
                <h3 class="service-title">Tres Carnes a la Brasa</h3>
                <p class="service-description">
                  Tres carnes a la brasa con ensalada, yuca, plátano y agua
                  aromática.
                </p>
                <p class="service-price">$5</p>
              </div>
            </div>

            <!-- Plato 4 -->
            <div class="service">
              <div class="image-container">
                <a href="#modal-plato4">
                  <img
                    src="LP/SANANDRES/IMAGES/plato4.jpg"
                    alt="Picaditas de carne"
                    class="service-image"
                  />
                </a>
              </div>
              <div class="service-details">
                <h3 class="service-title">Picaditas de Carne</h3>
                <p class="service-description">
                  Picaditas de carne, con ensalada, yuca y arroz.
                </p>
                <p class="service-price">$5</p>
              </div>
            </div>

            <!-- Plato 5 -->
            <div class="service">
              <div class="image-container">
                <a href="#modal-plato5">
                  <img
                    src="LP/SANANDRES/IMAGES/plato5.jpg"
                    alt="Seco de pollo"
                    class="service-image"
                  />
                </a>
              </div>
              <div class="service-details">
                <h3 class="service-title">Seco de Pollo</h3>
                <p class="service-description">
                  Seco de pollo con arroz, ensalada y plátano maduro.
                </p>
                <p class="service-price">$3</p>
              </div>
            </div>

            <!-- Plato 6 -->
            <div class="service">
              <div class="image-container">
                <a href="#modal-plato6">
                  <img
                    src="LP/SANANDRES/IMAGES/plato3.jpg"
                    alt="Platos variados"
                    class="service-image"
                  />
                </a>
              </div>
              <div class="service-details">
                <h3 class="service-title">Platos Variados</h3>
                <p class="service-description">
                  Variedad de platos para escoger. Puedes hacer tu pedido con
                  anticipación.
                </p>
                <p class="service-price">Varios precios</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Sección de Servicios Varios -->
      <div class="accordion">
        <input type="checkbox" id="varios" class="accordion-input" />
        <label for="varios" class="accordion-label"
          >SERVICIOS VARIOS <br />
          Disponemos de servicios al aire libre para disfrutar de un encanto
          puro, limpio y natural.</label
        >
        <div class="accordion-content">
          <div class="category-description"></div>
          <div class="services">
            <!-- Servicio 1 -->
            <div class="service">
              <div class="image-container">
                <a href="#modal-caballo1">
                  <img
                    src="LP/SANANDRES/IMAGES/caballo1.jpg"
                    alt="Paseo a caballo"
                    class="service-image"
                  />
                </a>
              </div>
              <div class="service-details">
                <h3 class="service-title">Paseo a Caballo</h3>
                <p class="service-description">
                  Paseos a caballo que nos permiten sacar el estrés y mejorar la
                  circulación sanguínea. Aptos para todo público con caballos
                  completamente entrenados.
                </p>
                <p class="service-price">$10 por persona</p>
              </div>
            </div>

            <!-- Servicio 2 -->
            <div class="service">
              <div class="image-container">
                <a href="#modal-naturaleza">
                  <img
                    src="LP/SANANDRES/IMAGES/naturaleza.jpg"
                    alt="Paseo por áreas naturales"
                    class="service-image"
                  />
                </a>
              </div>
              <div class="service-details">
                <h3 class="service-title">Paseo por Áreas Naturales</h3>
                <p class="service-description">
                  Caminar en un ambiente fresco, libre de contaminación, es
                  relajante y rejuvenecedor.
                </p>
                <p class="service-price">Sin costo para nuestros huéspedes</p>
              </div>
            </div>

            <!-- Servicio 3 -->
            <div class="service">
              <div class="image-container">
                <a href="#modal-caballo2">
                  <img
                    src="LP/SANANDRES/IMAGES/caballo2.jpg"
                    alt="Servicios varios"
                    class="service-image"
                  />
                </a>
              </div>
              <div class="service-details">
                <h3 class="service-title">Servicios Varios</h3>
                <p class="service-description">
                  Disfruta de nuestros diversos servicios al aire libre en un
                  entorno natural único.
                </p>
                <p class="service-price">$5</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Modales para imágenes ampliadas -->
      <!-- Modales de Hospedaje -->
      <div id="modal-hospedaje1" class="modal">
        <a href="#" class="close">&times;</a>
        <img
          class="modal-content"
          src="LP/SANANDRES/IMAGES/hospedaje1.jpg"
          alt="Habitación individual ampliada"
        />
      </div>

      <div id="modal-hospedaje2" class="modal">
        <a href="#" class="close">&times;</a>
        <img
          class="modal-content"
          src="LP/SANANDRES/IMAGES/hospedaje2.jpg"
          alt="Habitación compartida ampliada"
        />
      </div>

      <div id="modal-hospedaje3" class="modal">
        <a href="#" class="close">&times;</a>
        <img
          class="modal-content"
          src="LP/SANANDRES/IMAGES/hospedaje3.jpg"
          alt="Habitación para grupos ampliada"
        />
      </div>

      <!-- Modales de Piscinas -->
      <div id="modal-piscinas" class="modal">
        <a href="#" class="close">&times;</a>
        <img
          class="modal-content"
          src="LP/SANANDRES/IMAGES/piscinas.jpg"
          alt="Piscinas ampliada"
        />
      </div>

      <div id="modal-tobogan" class="modal">
        <a href="#" class="close">&times;</a>
        <img
          class="modal-content"
          src="LP/SANANDRES/IMAGES/tobogan.jpg"
          alt="Tobogán ampliado"
        />
      </div>

      <div id="modal-ninos" class="modal">
        <a href="#" class="close">&times;</a>
        <img
          class="modal-content"
          src="LP/SANANDRES/IMAGES/foto1.jpg"
          alt="Piscina para niños ampliada"
        />
      </div>

      <div id="modal-grupos" class="modal">
        <a href="#" class="close">&times;</a>
        <img
          class="modal-content"
          src="LP/SANANDRES/IMAGES/foto2.jpg"
          alt="Descuentos para grupos"
        />
      </div>

      <!-- Modales de Alimentación -->
      <div id="modal-plato1" class="modal">
        <a href="#" class="close">&times;</a>
        <img
          class="modal-content"
          src="LP/SANANDRES/IMAGES/plato1.jpg"
          alt="Ayampaco ampliado"
        />
      </div>

      <div id="modal-plato2" class="modal">
        <a href="#" class="close">&times;</a>
        <img
          class="modal-content"
          src="LP/SANANDRES/IMAGES/plato2.jpg"
          alt="Caldo de gallina criolla ampliado"
        />
      </div>

      <div id="modal-plato3" class="modal">
        <a href="#" class="close">&times;</a>
        <img
          class="modal-content"
          src="LP/SANANDRES/IMAGES/plato3.jpg"
          alt="Tres carnes a la brasa ampliado"
        />
      </div>

      <div id="modal-plato4" class="modal">
        <a href="#" class="close">&times;</a>
        <img
          class="modal-content"
          src="LP/SANANDRES/IMAGES/plato4.jpg"
          alt="Picaditas de carne ampliado"
        />
      </div>

      <div id="modal-plato5" class="modal">
        <a href="#" class="close">&times;</a>
        <img
          class="modal-content"
          src="LP/SANANDRES/IMAGES/plato5.jpg"
          alt="Seco de pollo ampliado"
        />
      </div>

      <div id="modal-plato6" class="modal">
        <a href="#" class="close">&times;</a>
        <img
          class="modal-content"
          src="LP/SANANDRES/IMAGES/plato3.jpg"
          alt="Platos variados ampliado"
        />
      </div>

      <!-- Modales de Servicios Varios -->
      <div id="modal-caballo1" class="modal">
        <a href="#" class="close">&times;</a>
        <img
          class="modal-content"
          src="LP/SANANDRES/IMAGES/caballo1.jpg"
          alt="Paseo a caballo ampliado"
        />
      </div>

      <div id="modal-naturaleza" class="modal">
        <a href="#" class="close">&times;</a>
        <img
          class="modal-content"
          src="LP/SANANDRES/IMAGES/naturaleza.jpg"
          alt="Paseo por áreas naturales ampliado"
        />
      </div>

      <div id="modal-caballo2" class="modal">
        <a href="#" class="close">&times;</a>
        <img
          class="modal-content"
          src="LP/SANANDRES/IMAGES/caballo2.jpg"
          alt="Servicios varios ampliado"
        />
      </div>

      <div class="gracias">
        <p class="stroke2">Gracias por visitarnos</p>
        <p class="stroke">
          Reiteramos la invitación a vivir una experiencia única en San Andrés,
          en el corazón de la Amazonía ecuatoriana.
        </p>
      </div>

      <div class="Correo">
        <!-- <form
          action="registrar.php method="POST" onsubmit="return validar();"
        > -->
        <form action="LP/SANANDRES/registrar.php" method="POST" onsubmit="return validar();">
          <div class="form">
            <h1 class="form-titulo">
              ¡Haz tu reserva hoy y obtén un 10% de descuento!
            </h1>
            <div class="grupo">
              <input type="text" name="nombre" id="nombre" required /><span
                class="barra"
              ></span>
              <label class="GABY"
                >Nombre(s) y apellido(s) <b class="rojo">*</b></label
              >
            </div>
            <div class="grupo">
              <input type="email" name="correo" id="correo" required /><span
                class="barra"
              ></span>
              <label class="GABY"
                >Correo electrónico <b class="rojo">*</b></label
              >
            </div>
            <div class="grupo">
              <input type="text" name="telefono" id="telefono" required /><span
                class="barra"
              ></span>
              <label class="GABY"
                >Celular (Más código de país) <b class="rojo">*</b></label
              >
            </div>

            <div class="grupo">
              <textarea name="mensaje" id="mensaje" rows="2"></textarea
              ><span class="barra"></span>
              <label class="GABY"
                >Mensaje: Detalla los servicios(máximo 350 palabras)</label
              >
            </div>
            <p><b class="rojo">* ==> Los datos son olibgatorios</b></p>
            <button type="submit">Enviar</button>
          </div>
        </form>
      </div>

      <div class="mail-whatsap">
        <div class="contacto whatapp">
          <h1>Contáctanos mediante WhatsApp</h1>
          <p>
            Para consultas rápidas y respuestas inmediatas, escríbenos por
            WhatsApp.
          </p>
          <button type="submit">Enviar</button>
        </div>
        <div class="contacto mail">
          <h1>Contáctanos por correo electrónico</h1>
          <p>
            Si prefieres enviarnos un correo electrónico con tus consultas o
            requerimientos.
          </p>
          <button type="submit">Enviar</button>
        </div>
      </div>
      <footer>
        <div class="rs">
          <h1 class="rs-titulo">Síguenos en redes sociales</h1>
          <ul class="rs-int">
            <li class="rs-li">
              <a
                target="_blank"
                class="rs1"
                href="https://www.facebook.com/AmazoniaViajesEc/"
                ><img src="ASSETS/facebook.svg" alt=""
              /></a>
            </li>
            <li class="rs-li">
              <a
                target="_blank"
                href="https://www.instagram.com/amazonia.viajes/"
                ><img src="ASSETS/instagram.svg" alt=""
              /></a>
            </li>
            <li class="rs-li">
              <a href=""><img src="ASSETS/tiktok.svg" alt="" /></a>
            </li>
            <li class="rs-li">
              <a target="_blank" href="https://www.youtube.com/@AmazoniaViajes1"
                ><img src="ASSETS/youtube.svg" alt=""
              /></a>
            </li>
            <li class="rs-li">
              <a href=""><img src="ASSETS/twitter.svg" alt="" /></a>
            </li>
          </ul>
        </div>
        <div class="footer-gr">
          <h1>Wakan - Espíritu Amazónico</h1>

          <p>
            Parroquia Proaño, Cantón Morona, Provincia de Morona Santiago,
            Ecuador
          </p>

          <p>Teléfono: 0995006282 | Email: romulogalarza@gmail.com</p>
        </div>

        <p>Contacto: info@hostesiasanandres.com | Teléfono: +593 XX XXX XXXX</p>
        <p>© 2023 Hostería San Andrés - Todos los derechos reservados</p>
      </footer>
    </div>
  </body>
</html>
