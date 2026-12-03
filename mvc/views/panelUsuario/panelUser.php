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
        <div class="col-12 vueling mt-3 lineaNegra d-flex justify-content-between align-items-center">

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
    </div>

    <!-- Listado de ofertas -->
    <div class="row mt-3">

        <?php foreach ($ofertas as $oferta): ?>
            <div class="col-12 col-md-6 mb-3">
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

        <!-- Si no hay ofertas activas -->
        <?php if (empty($ofertas)): ?>
            <div class="col-12">
                <p class="sourceSans">Ahora mismo no hay ofertas disponibles.</p>
            </div>
        <?php endif; ?>

    </div>

</div>