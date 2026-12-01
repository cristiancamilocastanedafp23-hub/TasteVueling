<!-- VISTA DEL CHECKOUT -->

<!-- Contenedor principal -->
<div class="contenedor degradado pb-5">

    <!-- Redirección al carrito y titulo -->
    <div class="row">

        <!-- Redirección al carrito -->
        <div class="col-12">
            <a href="<?php echo url . "?controller=carrito&action=showProducts" ?>" class="d-flex gap-2 align-items-center text-decoration-none">
                <!-- Icono -->
                <div class="avionVolviendo-icon"></div>
                <!-- Texto -->
                <p class="mt-3 text-black sourceSans">Revisa tu equipaje</p>
            </a>   
        </div>
            
        <!-- Titulo "Finaliza tu viaje" -->
        <div class="vueling mt-3">
            <h1>FINALIZA TU VIAJE</h1>
        </div>

    </div>

    <!-- Datos de contacto -->
    <div class="mt-4 degradadoProductos">

        <!-- Titulo -->
        <h4 class="py-4 ms-4 fw-bold sourceSans">¡Tu tarjeta de embarque!</h4>

        <!-- COLUMNA IZQUIERDA: DATOS -->
        <div class="mx-3 mb-4">
            <!-- Contenedor de los datos -->
            <div class="row g-0 tarjetaProductos">
                
                <div class="col-12 col-md-7 p-4">
                    <h4 class="vueling mt-3">TUS DATOS DE CONTACTO</h4>
                    <!-- Texto informativo -->
                    <h6 class="sourceSans textoForm">Comprueba que tus datos sean correctos para que podamos preparar tu viaje</h6>
                    <!-- Formulario -->
                    <form id="form-checkout" action="<?= url ?>?controller=pedido&action=finalizar" method="POST">

                        <!-- Nombre y teléfono -->
                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                            
                            <!-- Nombre -->
                                <label for="nombre" class="form-label sourceSans">Nombre</label>
                                <input type="text" id="nombre" name="nombre" class="form-control"
                                    minlength="2" maxlength="50" placeholder="Tu nombre"
                                    value="<?= htmlspecialchars($usuario->getNombre()) ?>" required>
                            </div>
                            <!-- Teléfono -->
                            <div class="col-12 col-md-6 mb-3">
                                <label for="telefono" class="form-label sourceSans">Teléfono</label>
                                <input type="tel" id="telefono" name="telefono" class="form-control"
                                    pattern="[0-9]{9}" maxlength="9" inputmode="numeric"
                                    title="El teléfono debe tener 9 números" placeholder="Tu teléfono"
                                    value="<?= htmlspecialchars($usuario->getTelefono() ?? '') ?>" required>
                            </div>

                            <!-- Correo -->
                            <div class="col-12 col-md-6 mb-3">
                                <label for="email" class="form-label sourceSans">Correo electrónico</label>
                                <input type="email" id="email" name="email" class="form-control"
                                    maxlength="100" placeholder="Tu correo electrónico"
                                    value="<?= htmlspecialchars($usuario->getEmail()) ?>" required>
                            </div>
                            
                            <!-- Ciudad -->
                            <div class="col-12 col-md-6 mb-3">
                                <label for="ciudad" class="form-label sourceSans">Ciudad</label>
                                <input type="text" id="ciudad" name="ciudad" class="form-control"
                                    maxlength="60" placeholder="Tu ciudad"
                                    value="<?= htmlspecialchars($usuario->getCiudad() ?? '') ?>" required>
                            </div>

                            <!-- Dirección -->
                            <div class="col-12 mb-3">
                                <label for="direccion" class="form-label sourceSans">Dirección</label>
                                <input type="text" id="direccion" name="direccion" class="form-control"
                                    maxlength="150" placeholder="Tu dirección"
                                    value="<?= htmlspecialchars($usuario->getDireccion() ?? '') ?>" required>
                            </div>
                            
                        </div>
                        
                        <!-- Método de pago -->
                        <h4 class="vueling mt-4">MÉTODO DE PAGO</h4>

                        <div class="row">
                            <div class="col-12 mb-3 d-flex flex-column flex-md-row gap-2">

                                <!-- Tarjeta (marcada por defecto) -->
                                <input type="radio" class="btn-check" name="metodo_pago" id="pago-tarjeta" value="tarjeta" checked>
                                <label class="btn btn-outline-dark sourceSans" for="pago-tarjeta">TARJETA</label>

                                <!-- Bizum -->
                                <input type="radio" class="btn-check" name="metodo_pago" id="pago-bizum" value="bizum">
                                <label class="btn btn-outline-dark sourceSans" for="pago-bizum">BIZUM</label>

                                <!-- Efectivo -->
                                <input type="radio" class="btn-check" name="metodo_pago" id="pago-efectivo" value="efectivo">
                                <label class="btn btn-outline-dark sourceSans" for="pago-efectivo">PAGO EN EFECTIVO</label>

                            </div>
                        </div>
                    </form>
                </div>

                <!-- 5 columnas: tiquet (lo hacemos después) -->
                <div class="col-12 col-md-5 p-3">
                </div>
            </div>
        </div>

    </div>
</div>