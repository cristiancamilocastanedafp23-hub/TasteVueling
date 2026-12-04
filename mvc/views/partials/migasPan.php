
<?php
$pasoCompra = $pasoCompra ?? 1;

$etapas = [
    1 => [
        'nombre' => 'Comida',
        'url' => '?controller=carrito&action=showProducts'
    ],
    2 => [
        'nombre' => 'Datos y pago',
        'url' => '?controller=pedido&action=checkout'
    ],
    3 => [
        'nombre' => 'Confirmación',
        'url' => null
    ]
];
?>

<nav class="migas-pan" aria-label="Progreso de compra">
    <div class="migas-pan__linea">
        <div class="migas-pan__progreso migas-pan__progreso--paso-<?= $pasoCompra ?>"></div>

        <img
            src="assets/icons/migasAvion/migasAvion.svg"
            alt=""
            class="migas-pan__avion migas-pan__avion--paso-<?= $pasoCompra ?>"
        >

        <?php foreach ($etapas as $numero => $etapa): ?>
            <?php
                $activa = $numero === $pasoCompra;
                $completada = $numero < $pasoCompra;
                $clases = [];

                if ($activa) {
                    $clases[] = 'activa';
                }

                if ($completada) {
                    $clases[] = 'completada';
                }
            ?>

            <div class="migas-pan__etapa <?= implode(' ', $clases) ?>">
                <?php if ($numero === 1 && $pasoCompra === 2): ?>
                    <a href="<?= $etapa['url'] ?>">
                        <span class="migas-pan__numero"><?= $numero ?></span>
                        <span class="migas-pan__nombre"><?= $etapa['nombre'] ?></span>
                    </a>
                <?php else: ?>
                    <span class="migas-pan__numero"><?= $numero ?></span>
                    <span class="migas-pan__nombre"><?= $etapa['nombre'] ?></span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</nav>
