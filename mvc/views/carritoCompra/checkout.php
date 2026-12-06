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
        <div class="vueling mt-3 text-black">
            <h1>FINALIZA TU VIAJE</h1>
        </div>

    </div>

    <!-- CONTENDOR PRINCIPAL -->
    <div class="mt-4 degradadoProductos">

        <!-- Titulo -->
        <h4 class="pt-4 ms-0 ms-md-4 text-center text-md-start fw-bold sourceSans text-black">¡Tu tarjeta de embarque!</h4>

        <!-- CONTENEDOR DE LAS DOS TARJETAS -->
        <div class="mx-3 pb-4">
            <div class="row g-4">

                <!-- TARJETA 1: datos de contacto y método de pago -->
                <div class="col-12 col-md-7">
                    <div class="tarjetaProductos p-4">

                        <!-- Titulo -->
                        <h4 class="vueling mt-3 text-black">TUS DATOS DE CONTACTO</h4>
                        <!-- Texto informativo -->
                        <h6 class="sourceSans textoForm">Comprueba que tus datos sean correctos para que podamos preparar tu viaje</h6>

                        <!-- Formulario -->
                        <form id="form-checkout" action="<?= url ?>?controller=pedido&action=confirmar" method="POST">

                            <!-- Nombre y teléfono -->
                            <div class="row">
                                <!-- Nombre -->
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="nombre" class="form-label text-black fw-bold sourceSans">Nombre</label>
                                    <input type="text" id="nombre" name="nombre" class="form-control"
                                        minlength="2" maxlength="50" placeholder="Tu nombre"
                                        value="<?= htmlspecialchars($usuario->getNombre()) ?>" required>
                                </div>

                                <!-- Teléfono -->
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="telefono" class="form-label text-black fw-bold sourceSans">Teléfono</label>
                                    <input type="tel" id="telefono" name="telefono" class="form-control"
                                        pattern="[0-9]{9}" maxlength="9" inputmode="numeric"
                                        title="El teléfono debe tener 9 números" placeholder="Tu teléfono"
                                        value="<?= htmlspecialchars($usuario->getTelefono() ?? '') ?>" required>
                                </div>

                                <!-- Correo -->
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="email" class="form-label text-black fw-bold sourceSans">Correo electrónico</label>
                                    <input type="email" id="email" name="email" class="form-control"
                                        maxlength="100" placeholder="Tu correo electrónico"
                                        value="<?= htmlspecialchars($usuario->getEmail()) ?>" required>
                                </div>

                                <!-- Ciudad -->
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="ciudad" class="form-label text-black fw-bold sourceSans">Ciudad</label>
                                    <input type="text" id="ciudad" name="ciudad" class="form-control"
                                        maxlength="60" placeholder="Tu ciudad"
                                        value="<?= htmlspecialchars($usuario->getCiudad() ?? '') ?>" required>
                                </div>

                                <!-- Dirección -->
                                <div class="col-12 mb-3">
                                    <label for="direccion" class="form-label text-black fw-bold sourceSans">Dirección</label>
                                    <input type="text" id="direccion" name="direccion" class="form-control"
                                        maxlength="150" placeholder="Tu dirección"
                                        value="<?= htmlspecialchars($usuario->getDireccion() ?? '') ?>" required>
                                </div>
                            </div>

                            <!-- Método de pago -->
                            <h4 class="vueling mt-4 mb-4 text-black">MÉTODO DE PAGO</h4>

                            <!-- Opciones de pago -->
                            <div class="row">
                                <div class="col-12 mb-3 d-flex flex-column flex-md-row gap-2">

                                    <!-- Tarjeta (marcada por defecto) -->
                                    <input type="radio" class="btn-check" name="metodo_pago" id="pago-tarjeta" value="tarjeta" checked>
                                    <label class="btn btn-outline-dark sourceSans d-flex align-items-center gap-2" for="pago-tarjeta">
                                        <div class="tarjeta-icon"></div>TARJETA
                                    </label>

                                    <!-- Bizum -->
                                    <input type="radio" class="btn-check" name="metodo_pago" id="pago-bizum" value="bizum">
                                    <label class="btn btn-outline-dark sourceSans d-flex align-items-center gap-2" for="pago-bizum">
                                        <div class="bizum-icon"></div>BIZUM
                                    </label>

                                    <!-- Efectivo -->
                                    <input type="radio" class="btn-check" name="metodo_pago" id="pago-efectivo" value="efectivo">
                                    <label class="btn btn-outline-dark sourceSans d-flex align-items-center gap-2" for="pago-efectivo">
                                        <div class="efectivo-icon"></div>PAGO EN EFECTIVO
                                    </label>

                                </div>
                            </div>
                        </form>

                    </div>
                </div>

                <!-- TARJETA 2: resumen del billete -->
                <div class="col-12 col-md-5">
                    <div class="tarjetaProductos p-4 d-flex flex-column justify-content-between">
                        <div>
                            <!-- Titulo -->
                            <h4 class="vueling mt-3 text-black">RESUMEN DEL BILLETE</h4>

                            <div class="sourceSans mt-3 text-black">
                                <!-- Listado de productos del carrito -->
                                <?php foreach ($carrito as $producto): ?>
                                    <!-- Cantidad -->
                                    <?php $cantidad = $producto['cantidad'] ?? 1; ?>
                                    <div class="mb-2">
                                        <!-- Cantidad, nombre y precio -->
                                        <div class="d-flex justify-content-between">
                                            <span><?= $cantidad ?>x <?= htmlspecialchars($producto['nombre']) ?></span>
                                            <span>
                                                <?= number_format((float)$producto['precio'] * $cantidad, 2, ',', '.') ?> €
                                            </span>
                                        </div>

                                        <!-- Extras añadidos -->
                                        <?php foreach ($producto['extras'] ?? [] as $extra): ?>
                                            <small class="d-block text-success ms-3">
                                                + <?= htmlspecialchars($extra['nombre']) ?>
                                            </small>
                                        <?php endforeach; ?>

                                        <!-- Ingredientes quitados -->
                                        <?php foreach ($producto['quitados'] ?? [] as $quitado): ?>
                                            <small class="d-block text-danger ms-3">
                                                - Sin <?= htmlspecialchars($quitado['nombre']) ?>
                                            </small>
                                        <?php endforeach; ?>

                                    </div>
                                <?php endforeach; ?>

                                <!-- Subtotal -->
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <span><?= number_format((float)$subtotal, 2, ',', '.') ?> €</span>
                                </div>

                                <!-- Descuento (solo si hay oferta aplicada) -->
                                <?php if ((float)$descuento > 0): ?>
                                    <div class="d-flex justify-content-between mb-2 text-success">
                                        <span>Descuento aplicado:</span>
                                        <span>-<?= number_format((float)$descuento, 2, ',', '.') ?> €</span>
                                    </div>
                                <?php endif; ?>

                                <!-- IVA -->
                                <div class="d-flex justify-content-between mb-3">
                                    <span>IVA (10%):</span>
                                    <span><?= number_format((float)$iva, 2, ',', '.') ?> €</span>
                                </div>

                                <hr>

                                <!-- Total -->
                                <div class="d-flex justify-content-between fs-5 fw-bold">
                                    <span>TOTAL A PAGAR:</span>
                                    <span><?= number_format((float)$total, 2, ',', '.') ?> €</span>
                                </div>
                            </div>
                        </div>

                        <!-- Botón de pagar -->
                        <div class="text-end mt-4">
                            <button type="submit" form="form-checkout" class="botonFinalizar vueling">PAGAR</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>