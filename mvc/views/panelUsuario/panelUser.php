<!-- VISTA DEL PANEL DE USUARIO -->

<!-- Contenedor principal -->
<div class="contenedor margen panel-usuario">

    <!-- Título -->
    <div class="row">
        <div class="col-12 vueling">
            <h1>PANEL DE USUARIO</h1>
        </div>
    </div>

    <!-- Mensajes de éxito o error -->
    <div class="row">
        <div class="col-12">

            <!-- Mensaje de éxito -->
            <?php if (isset($_SESSION['panel_ok'])): ?>
                <div class="alert alert-success sourceSans" role="alert">
                    <?= htmlspecialchars($_SESSION['panel_ok']) ?>
                </div>
                <?php unset($_SESSION['panel_ok']); ?>
            <?php endif; ?>

            <!-- Mensaje de error -->
            <?php if (isset($_SESSION['panel_error'])): ?>
                <div class="alert alert-danger sourceSans" role="alert">
                    <?= htmlspecialchars($_SESSION['panel_error']) ?>
                </div>
                <?php unset($_SESSION['panel_error']); ?>
            <?php endif; ?>

        </div>
    </div>

    <!-- Datos personales -->
    <div class="row mt-3">
        <div class="col-12">

            <!-- Titulo de mis datos -->
            <div class="d-flex gap-2 mb-3 lineaNegra">
                <div class="personalInfo-icon"></div>
                <h4 class="vueling">MIS DATOS</h4>
            </div>

            <!-- Formulario -->
            <form action="<?= url ?>?controller=panelUser&action=actualizar" method="POST">

                <!-- Nombre y fecha de nacimiento -->
                <div class="row">

                    <!-- Nombre -->
                    <div class="col-12 col-md-6 mb-3">
                        <label for="nombre" class="form-label sourceSans">Nombre</label>
                        <input type="text" id="nombre" name="nombre" class="form-control"
                            minlength="2" maxlength="50"
                            value="<?= htmlspecialchars($usuario->getNombre()) ?>" required>
                    </div>

                    <!-- Primer apellido -->
                    <div class="col-12 col-md-6 mb-3">
                        <label for="apellido1" class="form-label sourceSans">Primer apellido</label>
                        <input type="text" id="apellido1" name="apellido1" class="form-control"
                            maxlength="50"
                            value="<?= htmlspecialchars($usuario->getApellido1() ?? '') ?>">
                    </div>
                </div>
                
                <!-- Segundo apellido y fecha de nacimiento -->
                <div class="row">

                    <!-- Segundo apellido -->
                    <div class="col-12 col-md-6 mb-3">
                        <label for="apellido2" class="form-label sourceSans">Segundo apellido</label>
                        <input type="text" id="apellido2" name="apellido2" class="form-control"
                            maxlength="50"
                            value="<?= htmlspecialchars($usuario->getApellido2() ?? '') ?>">
                    </div>

                    <!-- Fecha -->
                    <div class="col-12 col-md-6 mb-3">
                        <label for="fecha-nacimiento" class="form-label sourceSans">Fecha de nacimiento</label>
                        <input type="date" id="fecha-nacimiento" name="fecha-nacimiento" class="form-control"
                            min="1910-01-01" max="<?= date('2008-12-31') ?>"
                            value="<?= htmlspecialchars($usuario->getFechaNacimiento() ?? '') ?>" required>
                    </div>
                </div>

                <!-- Email y teléfono -->
                <div class="row">

                    <!-- Email -->
                    <div class="col-12 col-md-6 mb-3">
                        <label for="email" class="form-label sourceSans">Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                            maxlength="100"
                            value="<?= htmlspecialchars($usuario->getEmail()) ?>" required>
                    </div>

                    <!-- Telefono -->
                    <div class="col-12 col-md-6 mb-3">
                        <label for="telefono" class="form-label sourceSans">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" class="form-control"
                            pattern="[0-9]{9}" maxlength="9" inputmode="numeric"
                            title="El teléfono debe tener 9 números"
                            value="<?= htmlspecialchars($usuario->getTelefono() ?? '') ?>">
                    </div>
                </div>

                <!-- Direccion y ciudad -->
                <div class="row">
                    
                    <!-- Direccion -->
                    <div class="col-12 col-md-6 mb-3">
                        <label for="direccion" class="form-label sourceSans">Dirección</label>
                        <input type="text" id="direccion" name="direccion" class="form-control"
                            maxlength="150"
                            value="<?= htmlspecialchars($usuario->getDireccion() ?? '') ?>">
                    </div>

                    <!-- Ciudad -->
                    <div class="col-12 col-md-6 mb-3">
                        <label for="ciudad" class="form-label sourceSans">Ciudad</label>
                        <input type="text" id="ciudad" name="ciudad" class="form-control"
                            maxlength="100"
                            value="<?= htmlspecialchars($usuario->getCiudad() ?? '') ?>">
                    </div>
                </div>

                <!-- Contraseña nueva y boton de guardar -->
                <div class="row align-items-end">

                    <!-- Nueva contraseña -->
                    <div class="col-12 col-md-9 mb-3">
                        <label for="password" class="form-label sourceSans">Nueva contraseña</label>
                        <input type="password" id="password" name="password" class="form-control"
                            minlength="6" maxlength="50"
                            placeholder="Déjala vacía para no cambiarla" autocomplete="new-password">
                    </div>

                    <!-- Botón guardar -->
                    <div class="col-12 col-md-3 mb-3 text-md-end">
                        <button type="submit" class="botonRL vueling">GUARDAR</button>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <!-- PUNTOS Y OFERTAS -->
    <div class="row" id="puntosOfertas">
        <div class="col-12 vueling mt-5 lineaNegra d-flex justify-content-between align-items-center">

            <!-- Icono de ofertas y título -->
            <div class="d-flex align-items-center gap-2">
                <!-- Icono -->
                <div class="offer-icon"></div>
                <!-- Titulo -->
                <h4 class="mb-0">TUS PUNTOS Y OFERTAS</h4>
            </div>

            <!-- Puntos y icono de la moneda -->
            <div class="d-flex align-items-center gap-2">
                <!-- Cantidad de puntos -->
                <p class="mb-0"><?= $usuario->getPuntos() ?> <span class="sourceSans fw-bold">pts</span></p>
                <!-- Icono de las monedas -->
                <div class="monedas-icon"></div>
            </div>
        </div>

        <!-- Bucle que recorre las ofertas disponibles -->
        <?php foreach ($ofertas as $oferta): ?>
            <div class="col-12 col-md-6 mt-4">
                <!-- Tarjeta de la oferta -->
                <div class="oferta p-3 border">

                    <!-- Nombre y descripcion -->
                    <h5 class="vueling"><?= htmlspecialchars($oferta->getNombre()) ?></h5>
                    <p class="sourceSans"><?= htmlspecialchars($oferta->getDescripcion()) ?></p>

                    <!-- Puntos necesarios (solo si la oferta los pide) -->
                    <?php if ($oferta->getPuntosNecesarios() > 0): ?>
                        <p class="sourceSans fw-bold">
                            <?= $oferta->getPuntosNecesarios() ?> pts
                        </p>

                        <!-- Mensaje segun si le llegan los puntos o no -->
                        <?php if ($usuario->getPuntos() >= $oferta->getPuntosNecesarios()): ?>
                            <span class="text-success sourceSans">¡La puedes canjear!</span>
                        <?php else: ?>
                            <span class="text-muted sourceSans">Te faltan puntos</span>
                        <?php endif; ?>

                    <?php else: ?>
                        <span class="sourceSans">Se aplica automáticamente</span>
                    <?php endif; ?>

                </div>
            </div>
        <?php endforeach; ?>

    </div>

    <!-- Pedidos del usuario -->
    <div class="row" id="pedidos">

        <!-- Titulo -->
        <div class="col-12 d-flex vueling mt-5 lineaNegra align-items-center gap-2">
            <div class="pedido-icon"></div>
            <h4 class="mb-0">MIS PEDIDOS</h4>
        </div>

        <!-- Bucle que recorre todos los pedidos -->
        <?php foreach ($pedidos as $pedido): ?>
            <div class="col-12 col-md-6 mt-4">
                <div class="p-3 mt-4 h-100 border d-flex flex-column">

                    <!-- Cabecera del pedido -->
                    <div class="d-flex justify-content-between flex-wrap">
                        <!-- Pedido más el numero -->
                        <h5 class="vueling">PEDIDO #<?= $pedido->getId() ?></h5>
                        <!-- Hora del pedido -->
                        <span class="sourceSans"><?= date('d/m/Y H:i', strtotime($pedido->getFechaPedido())) ?></span>
                    </div>

                    <!-- Pago del pedido -->
                    <p class="sourceSans mb-2 d-flex fw-bold">
                        · Pago: <?= htmlspecialchars($pedido->getMetodoPago()) ?>
                    </p>

                    <!-- Productos del pedido -->
                    <ul class="sourceSans">
                        <!-- Bucle para recorrer los detalles -->
                        <?php foreach ($detallesPedidos[$pedido->getId()] as $detalle): ?>
                            <!-- Lista del pedido -->
                            <li>
                                <!-- Cantidad-->
                                <?= (int) $detalle->cantidad ?> x <?= htmlspecialchars($detalle->nombre_producto) ?>
                                - <?= number_format($detalle->subtotal, 2, ',', '.') ?> €

                                <!-- Detalle de los ingredientes -->
                                <?php foreach ($detalle->ingredientes as $ingrediente): ?>
                                    
                                    <?php if ($ingrediente->accion == 'extra'): ?>
                                        <small class="d-block text-success">
                                            + <?= htmlspecialchars($ingrediente->nombre_ingrediente) ?>
                                            (<?= number_format($ingrediente->precio_extra, 2, ',', '.') ?> €)
                                        </small>
                                    <?php else: ?>
                                        <small class="d-block text-danger">
                                            - Sin <?= htmlspecialchars($ingrediente->nombre_ingrediente) ?>
                                        </small>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </li>

                        <?php endforeach; ?>
                    </ul>

                    <!-- Totales -->
                    <div class="sourceSans text-end mt-auto">
                        <div>Subtotal: <?= number_format($pedido->getSubtotal(), 2, ',', '.') ?> €</div>
                        <?php if ($pedido->getDescuento() > 0): ?>
                            <div>Descuento: -<?= number_format($pedido->getDescuento(), 2, ',', '.') ?> €</div>
                        <?php endif; ?>
                        <div class="fw-bold">Total: <?= number_format($pedido->getTotal(), 2, ',', '.') ?> €</div>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>

        <!-- Si no tiene pedidos -->
        <?php if (empty($pedidos)): ?>
            <div class="col-12 text-center">
                <p class="sourceSans mt-5 fw-bold text-dark">Todavía no has hecho ningún pedido.</p>
            </div>
        <?php endif; ?>

    </div>    

</div>