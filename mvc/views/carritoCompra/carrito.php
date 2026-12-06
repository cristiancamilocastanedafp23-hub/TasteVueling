<!-- VISTA DEL CARRITO -->

<!-- Contenedor principal del carrito  -->
<div class="contenedor degradado pb-5">

    <!-- Redirección a carta y titulo -->
    <div class="row">

        <!-- Redirección a la carta -->
        <div class="col-12">
            <a href="<?php echo url . "?controller=carta" ?>" class="enlace d-flex gap-2 align-items-center text-decoration-none">
                <!-- Icono -->
                <div class="avionVolviendo-icon"></div>
                <!-- Texto -->
                <p class="mt-3 text-black sourceSans">Seguir pidiendo</p>
            </a>   
        </div>
            
        <!-- Titulo tu carrito -->
        <div class="vueling mt-3 text-black">
            <h1>TU MALETA</h1>
        </div>

    </div>

    <!-- Lista de productos del carrito -->
    <div class="mt-4 degradadoProductos">

        <!-- Si el carrito está vacío -->
        <?php if (empty($carrito)) { ?>

            <!-- Mensaje de carrito vacío -->
            <div class="sourceSans d-flex flex-column align-items-center">
                <!-- Titulo -->
                <h4 class="fw-bold mt-4 text-black">Tu maleta está vacía</h4>
                <!-- Icono -->
                <div class="maleta-triste"></div>
                <!-- Texto -->
                <p class="text-black">Todavía no has añadido nada para viajar.</p>
                <!-- Boton a la carta -->
                <a href="<?php echo url . "?controller=carta" ?>" class="botonVolver vueling text-decoration-none mb-4">
                    Ver la carta
                </a>
            </div>

        <!-- Si el carrito no está vacio -->
        <?php } else { ?>

            <!-- Titulo -->
            <h4 class="ms-3 pt-4 fw-bold text-black sourceSans">¡Revisa tu equipaje antes de despegar!</h4>

            <!-- Bucle que enseña los productos seleccionados por el usuario -->
            <?php foreach ($carrito as $posicion => $producto) { ?>

                <!-- Tarjetas -->
                <div class="mx-3 mb-4">
                    <div class="row g-0 tarjetaProductos">

                        <!-- Columna de la foto -->
                        <div class="col-lg-3 d-none d-lg-block">
                            <img src="assets/img/platos/<?php echo htmlspecialchars($producto['imagen']); ?>"
                                alt="<?php echo htmlspecialchars($producto['nombre']); ?>"
                                class="imagenCarrito">
                        </div>

                        <!-- Columna del nombre y extras -->
                        <div class="col-12 col-lg-5 p-3 d-flex flex-column gap-2 sourceSans">

                            <!-- Nombre del producto y X en responsive -->
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <h4 class="fw-bold text-black"><?php echo htmlspecialchars($producto['nombre']); ?></h4>

                                <!-- Eliminar (responsive) -->
                                <a href="<?= url ?>?controller=carrito&action=eliminar&posicion=<?= $posicion ?>" 
                                    class="d-lg-none flex-shrink-0" 
                                    aria-label="Borrar producto">
                                    <div class="eliminar-producto"></div>
                                </a>
                            </div>

                            <!-- Ingredientes si es bebida -->
                            <?php if (!empty($producto['normales'])) { ?>
                                <h6 class="vueling text-black">TUS INGREDIENTES:</h6>

                                <p class="m-0 textoBase">
                                    <?php echo htmlspecialchars(implode(' · ', array_column($producto['normales'], 'nombre'))); ?>
                                </p>
                            <?php } ?>

                            <!-- Extras -->
                            <?php foreach ($producto['extras'] ?? [] as $extra) { ?>
                                <span class="etiqueta etiquetaExtra">
                                    + <?php echo htmlspecialchars($extra['nombre']); ?>
                                </span>
                            <?php } ?>

                            <!-- Ingredientes quitados -->
                            <?php foreach ($producto['quitados'] ?? [] as $quitado) { ?>
                                <span class="etiqueta etiquetaQuitado">
                                    - Sin <?php echo htmlspecialchars($quitado['nombre']); ?>
                                </span>
                            <?php } ?>
                        </div>
                        
                        <!-- Columna del control de cantidad -->
                        <div class="col-6 col-lg-2 p-3 d-flex flex-column justify-content-center align-items-center sourceSans">
                            <h6 class="vueling text-black">CANTIDAD :</h6>
                            
                            <!-- Botones de cantidad -->
                            <div class="controlCantidad text-black">
                                <!-- Restar -->
                                <a href="<?= url ?>?controller=carrito&action=restar&posicion=<?= $posicion ?>">−</a>
                                <span><?= $producto['cantidad'] ?? 1 ?></span>
                                <!-- Sumar -->
                                <a href="<?= url ?>?controller=carrito&action=sumar&posicion=<?= $posicion ?>">+</a>
                            </div>

                            <!-- Precio por unidad -->
                            <p class="mt-2 text-black">
                                <?php echo number_format($producto['precio'], 2, ',', '.'); ?> € / ud.
                            </p>

                        </div>

                        <!-- Columna derecha: eliminar arriba y precio abajo -->
                        <div class="col-6 col-lg-2 p-3 d-flex flex-column justify-content-center justify-content-lg-between align-items-end">

                            <!-- Eliminar (solo escritorio) -->
                                <a href="<?= url ?>?controller=carrito&action=eliminar&posicion=<?= $posicion ?>" 
                                    class="d-none d-lg-block" 
                                    aria-label="Borrar producto">
                                    <div class="eliminar-producto"></div>
                                </a>

                            <!-- Precio del producto -->
                            <h4 class="fw-bold vueling">
                                <?php echo number_format($producto['precio'] * ($producto['cantidad'] ?? 1), 2, ',', '.'); ?> €
                            </h4>
                        </div>

                    </div>
                </div>
            <?php } ?>
            
            <!-- Tarjeta de descuentos (solo si hay sesión iniciada) -->
            <?php if (isset($_SESSION['usuario'])) { ?>
                <div class="mx-3 mb-4">
                    <!-- Tarjeta -->
                    <div class="tarjetaProductos p-3 sourceSans">
                        <!-- Formulario -->
                        <form action="<?= url ?>?controller=carrito&action=aplicarOferta" method="POST">
                            <!-- Vinculamos el label con el desplegable -->
                            <label for="oferta_id" class="fw-bold mb-2 text-black">Selecciona si tienes descuentos disponibles:</label>

                            <!-- Al cambiar el desplegable se envía solo -->
                            <select name="oferta_id" id="oferta_id" class="form-select" onchange="this.form.submit()">
                                <!-- En caso que no quiera usar descuento -->
                                <option value="0">Sin descuento</option>

                                <!-- Recorre las ofertas disponibles -->
                                <?php foreach ($ofertasDisponibles as $oferta) { ?>
                                    <option value="<?= $oferta->getId() ?>"
                                        <?= (isset($_SESSION['oferta_id']) && $_SESSION['oferta_id'] == $oferta->getId()) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($oferta->getNombre()) ?>
                                        <!-- Descuento -->
                                        <?php if ($oferta instanceof OfertaDescuento) { ?>
                                            (-<?= $oferta->getValor() ?>%)
                                        <?php } else { ?>
                                        <!-- Puntos -->
                                            (-<?= (int) $oferta->getPuntosNecesarios() ?> pts)
                                        <?php } ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </form>

                        <!-- Si no tiene ninguna disponible -->
                        <?php if (empty($ofertasDisponibles)) { ?>
                            <p class="mt-2 mb-0 textoBase">Ahora mismo no tienes descuentos disponibles.</p>
                        <?php } ?>

                    </div>
                </div>
            <?php } ?>

        <?php } ?>
        
        <!-- Resumen del pedido (solo si hay productos) -->
        <?php if (!empty($carrito)) { ?>
            <!-- Tarjeta -->
            <div class="tarjetaResumen mt-4 p-4 sourceSans">
                <div class="row align-items-center">

                    <!-- Resumen -->
                    <div class="col-12 col-md-6">
                        <h4 class="vueling mb-3 text-black">RESUMEN</h4>

                        <!-- Subtotal -->
                        <div class="d-flex align-items-baseline mb-2 text-black">
                            <span>Subtotal</span>
                            <span class="lineaPuntos mx-2"></span>
                            <strong><?php echo number_format($subtotal, 2, ',', '.'); ?> €</strong>
                        </div>

                        <!-- Descuento (solo si hay uno aplicado) -->
                        <?php if ($descuento > 0) { ?>
                            <div class="d-flex align-items-baseline mb-2">
                                <span>Descuento</span>
                                <span class="lineaPuntos mx-2"></span>
                                <strong>-<?php echo number_format($descuento, 2, ',', '.'); ?> €</strong>
                            </div>
                        <?php } ?>

                        <!-- IVA -->
                        <div class="d-flex align-items-baseline text-black mb-2">
                            <span>IVA (10 %)</span>
                            <span class="lineaPuntos mx-2"></span>
                            <strong><?php echo number_format($iva, 2, ',', '.'); ?> €</strong>
                        </div>
                        
                        <!-- Puntos que gana el ususario -->
                        <div class="d-flex align-items-center text-black gap-2 mt-3">
                            <div class="monedas-icon"></div>
                            <span class="vueling">Con este pedido ganarás <strong><?= $puntosGanados ?> pts</strong></span>
                        
                        </div>
                    </div>

                    <!-- Total y botón -->
                    <div class="col-12 col-md-6 d-flex flex-column align-items-end mt-4 mt-md-0">

                        <!-- Precio total -->
                        <span class="text-black">TOTAL:</span>
                        <h1 class="vueling m-0 text-black"><?php echo number_format($total, 2, ',', '.'); ?> €</h1>

                        <!-- Condicional para finalizar la compra -->
                        <?php if (isset($_SESSION['usuario'])): ?>
                            <!-- Sesion iniciada -->
                            <a href="<?php echo url . "?controller=pedido&action=checkout" ?>" class="botonFinalizar vueling text-decoration-none text-center mt-2">
                                FINALIZAR COMPRA
                            </a>   
                        <?php else: ?>
                            <!-- Sin sesión iniciada -->
                            <a href="#"
                                class="botonFinalizar vueling text-decoration-none mt-2"
                                data-bs-toggle="offcanvas"
                                data-bs-target="#loginPanel"
                                aria-controls="loginPanel">
                                FINALIZAR COMPRA
                            </a>
                        <?php endif; ?>
                        
                    </div>

                </div>
            </div>
        <?php } ?>
    </div>
</div>