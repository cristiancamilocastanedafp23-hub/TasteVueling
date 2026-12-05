<?php
$pasoCompra = $pasoCompra ?? 1;

// Pasos de la compra
$etapas = [
    1 => ['nombre' => 'Comida',       'icono' => 'assets/icons/migas/comida.svg',       'url' => '?controller=carrito&action=showProducts'],
    2 => ['nombre' => 'Datos y pago', 'icono' => 'assets/icons/migas/datos.svg',        'url' => '?controller=pedido&action=checkout'],
    3 => ['nombre' => 'Confirmación', 'icono' => 'assets/icons/migas/confirmacion.svg', 'url' => null]
];

// Porcentaje de línea recorrida según el paso
$progreso = [1 => 33, 2 => 66, 3 => 100];
?>

<!-- MIGAS DE PAN DE LA COMPRA -->
<nav aria-label="breadcrumb" class="migas-compra mt-5">
    <ol class="breadcrumb vueling justify-content-between mb-2">

        <?php foreach ($etapas as $numero => $etapa): ?>
            <li class="breadcrumb-item <?= $numero > $pasoCompra ? 'migas-inactiva' : '' ?> <?= $numero === $pasoCompra ? 'active' : '' ?>"
                <?= $numero === $pasoCompra ? 'aria-current="step"' : '' ?>>

                <?php if ($numero === 1 && $pasoCompra === 2): ?>
                    <!-- Desde el checkout se puede volver a la comida -->
                    <a href="<?= $etapa['url'] ?>" class="migas-paso">
                        <img src="<?= $etapa['icono'] ?>" alt="">
                        <span><?= $etapa['nombre'] ?></span>
                    </a>
                <?php else: ?>
                    <span class="migas-paso">
                        <img src="<?= $etapa['icono'] ?>" alt="">
                        <span><?= $etapa['nombre'] ?></span>
                    </span>
                <?php endif; ?>

            </li>
        <?php endforeach; ?>

    </ol>

    <!-- Línea con el avión al final -->
    <div class="migas-linea">
        <div class="migas-progreso" style="width: <?= $progreso[$pasoCompra] ?>%;">
            <img src="assets/icons/migasAvion/migasAvion.svg" alt="" class="migas-avion">
        </div>
    </div>
</nav>