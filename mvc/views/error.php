<div class="d-flex flex-column justify-content-center align-items-center mt-5 mb-5">
    <!-- Icono -->
    <div class="avion-icon"></div>
    <!-- Titulo error -->
    <h1 class="vueling">ERROR <?= (int) $errorCode ?></h1>
    <!-- Mensaje del error -->
    <p class="sourceSans"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></p>
    <!-- Boton de regresar a la home -->
    <a href="?controller=home" class="sourceSans botonVolver">Volver a la home</a>
</div>
