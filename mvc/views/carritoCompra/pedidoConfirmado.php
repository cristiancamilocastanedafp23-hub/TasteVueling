<!-- VISTA DE PEDIDO CONFIRMADO -->
<div class="contenedor degradado pb-5">

    <!-- Título principal -->
    <div class="row">
        <div class="vueling mt-4">
            <h1>¡EMBARQUE CONFIRMADO!</h1>
        </div>
    </div>

    <!-- Contenedor tarjeta de embarque -->
    <div class="mt-4 degradadoProductos">

        <h4 class="py-4 ms-4 fw-bold sourceSans">
            Tu pedido #TV-<?= str_pad($pedido->getId(), 5, '0', STR_PAD_LEFT) ?> está en marcha
        </h4>

        <div class="mx-3 mb-4">
            <div class="row g-0 tarjetaProductos p-4">

                <!-- Columna izquierda: Datos del pasajero y entrega -->
                <div class="col-12 col-md-7 pe-md-4">
                    <h4 class="vueling mt-2">DATOS DE ENTREGA</h4>
                    <p class="sourceSans textoForm">
                        Nuestro equipo de cocina ya está preparando tu menú internacional.
                    </p>

                    <div class="sourceSans mt-3">
                        <p class="mb-2"><strong>Pasajero:</strong> <?= htmlspecialchars($usuario->getNombre()) ?></p>
                        <p class="mb-2"><strong>Teléfono:</strong> <?= htmlspecialchars($usuario->getTelefono() ?? 'No indicado') ?></p>
                        <p class="mb-2"><strong>Correo:</strong> <?= htmlspecialchars($usuario->getEmail()) ?></p>
                        <p class="mb-2">
                            <strong>Destino:</strong> 
                            <?= htmlspecialchars($usuario->getDireccion() ?? '') ?>
                            <?= $usuario->getCiudad() ? ' (' . htmlspecialchars($usuario->getCiudad()) . ')' : '' ?>
                        </p>
                        <p class="mb-0">
                            <strong>Fecha y hora:</strong> 
                            <?= date('d/m/Y H:i', strtotime($pedido->getFechaPedido())) ?>
                        </p>
                    </div>
                </div>

                <!-- Columna derecha: Resumen del pago -->
                <div class="col-12 col-md-5 ps-md-4 border-start-md mt-4 mt-md-0 d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="vueling mt-2">RESUMEN DEL BILLETE</h4>

                        <div class="sourceSans mt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span><?= number_format((float)$pedido->getSubtotal(), 2, ',', '.') ?> €</span>
                            </div>

                            <?php if ((float)$pedido->getDescuento() > 0): ?>
                                <div class="d-flex justify-content-between mb-2 text-success">
                                    <span>Descuento aplicado:</span>
                                    <span>-<?= number_format((float)$pedido->getDescuento(), 2, ',', '.') ?> €</span>
                                </div>
                            <?php endif; ?>

                            <div class="d-flex justify-content-between mb-2">
                                <span>Método de pago:</span>
                                <span class="fw-bold"><?= strtoupper(htmlspecialchars($pedido->getMetodoPago())) ?></span>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span>Estado del pago:</span>
                                <span class="fw-bold"><?= ucfirst(htmlspecialchars($pedido->getEstadoPago())) ?></span>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between fs-5 fw-bold">
                                <span>TOTAL PAGADO:</span>
                                <span><?= number_format((float)$pedido->getTotal(), 2, ',', '.') ?> €</span>
                            </div>
                        </div>
                    </div>

                    <!-- Botón volver a la carta -->
                    <div class="text-end mt-4">
                        <a href="<?= url ?>?controller=carta" class="botonFinalizar vueling text-decoration-none d-inline-block">
                            VOLVER A LA CARTA
                        </a>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>