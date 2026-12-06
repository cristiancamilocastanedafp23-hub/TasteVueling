<!-- VISTA DEL FOOTER -->

<!-- -- Contendor principal del footer -- -->
<footer class="contenedor bg-black text-white vueling">
    
    <!-- Fila que engloba todo el footer-->
    <div class="row py-3 align-items-start">
                
        <!-- 2 columnas: Logo y Copyright-->
        <div class="col-md-2 sourceSans text-center copyright mt-2">
            <img src="assets/img/header/logoBlanco.svg" class="logo" alt="Logo del restaurante con letras blancas">
            <p>© 2026 Vueling Airlines SA</p>
        </div>

       <!-- 1 columna vacia y 2 columnas: Inicio y Carta -->
        <div class="col-md-2 offset-md-1 d-flex justify-content-center align-items-center mt-2">
            <!-- EXPLORA -->
            <div class="text-center text-md-start">
                <h6>EXPLORA</h6>
                <ul class="list-unstyled">
                    <!-- Inicio -->
                    <li><a href="<?php echo url . "?controller=home"?>" class="paginasFooter">Inicio</a></li>
                    <!-- Carta -->
                    <li><a href="<?php echo url . "?controller=carta"?>" class="paginasFooter">Carta</a></li>
                </ul>
            </div>
        </div>

       <!-- 2 columnas: Ayuda -->
        <div class="col-md-2 d-flex justify-content-center align-items-center mt-2">

            <!-- AYUDA -->
            <div class="text-center text-md-start">
                <h6>AYUDA</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="paginasFooter">Contacto</a></li>
                    <li><a href="#" class="paginasFooter">Faq</a></li>
                </ul>
            </div>
        </div>

        <!-- 3 columnas: Redes sociales-->
        <div class="col-md-3 text-center text-md-start mt-2 mb-3">  
            <h6>SÍGUENOS</h6>
            <div class="d-flex gap-2 align-items-center justify-content-center justify-content-md-start">
                <div class="x-icon" aria-hidden="true"></div>
                <div class="youtube-icon" aria-hidden="true"></div>
                <div class="instagram-icon" aria-hidden="true"></div>
                <div class="facebook-icon" aria-hidden="true"></div>
            </div>
        </div>

        <!-- 2 columnas: Promociones -->
        <div class="col-md-2 mt-2 flex-column align-items-center text-center gap-2"> 

            <!-- Apuntate -->
            <div class="mb-4">
                <h6>¿QUIERES RECIBIR MÁS OFERTAS EN TU EMAIL?</h6>
                <a href="#" class="apuntate">
                    <span>¡APÚNTATE!</span>
                </a>
            </div>

            <!-- Titulo -->
            <h6>LLÉVANOS EN TU MÓVIL</h6>
            
            <!-- Google play y App store-->
            <div class="d-flex gap-1 justify-content-center">
                <!-- Google play -->
                <img src="assets/img/footer/google-play.webp" class="google-play" alt="Descargar en Google Play">
                <!-- App store -->
                <img src="assets/img/footer/app-store.webp" class="app-store" alt="Descargar en App Store">
            </div>
        </div>

    </div>
</footer>