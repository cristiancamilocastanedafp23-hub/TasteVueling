<!-- VISTA DE LA CARTA -->
 
<!-- -- Contenedor principal de la vista -- -->
<div class="contenedor">

    <!-- TITULO CARTA-->
    <div class="row">
        <div class="col-md-12 mt-5 vueling text-black">
            <!-- Titulo carta-->
            <h1>NUESTRA CARTA</h1>
        </div>
    </div>

    <!-- INTRODUCCIÓN CARTA -->
    <div class="row">
        <div class="col-md-12">
            <p class="fs-6 textoJustificado vueling text-black">
                Bienvenido a una experiencia sin fronteras. Te invitamos a recorrer 
                los cinco continentes a través de sus sabores más icónicos. 
                En cada destino encontrarás una cuidada selección de cuatro especialidades saladas, 
                una bebida tradicional para acompañar tu viaje y
                un toque dulce final para cerrar tu travesía gastronómica como se merece. 
                ¡Despega con nosotros y descubre el mundo en cada bocado!
            </p>
        </div>
    </div>

    <!-- BOTONES PARA FILTRAR POR CONTINENTE -->
    <div class="row g-2 g-md-3 mt-4 vueling">
        <!-- Bucle que recorre los continentes para mostrar todos los botones -->
        <?php foreach ($continenteBotones as $continente): ?>
            <div class="col-12 col-md-auto">
                <!-- Boton seleccionado -->
                <?php if ($continente->getNombre() === $continenteSelect): ?>

                    <!-- Marca el boton como activo -->
                    <a href="<?= url ?>?controller=carta&continente=<?= $continente->getNombre() ?>#platos" class="boton-continente activo">
                        <?= htmlspecialchars($continente->getNombre()) ?>
                    </a>

                <!-- Botones sin seleccionar -->
                <?php else: ?>
                    <!-- Deja el boton sin seleccionar -->
                    <a href="<?= url ?>?controller=carta&continente=<?= $continente->getNombre() ?>#platos" class="boton-continente">
                        <?= htmlspecialchars($continente->getNombre()) ?>
                    </a>
                <?php endif; ?>

            </div>
        <?php endforeach; ?>
    </div> 
    
    <!-- SECCION DE PLATOS POR CONTINENTES -->
    <div class="margen" id="platos">
        <?php foreach ($continentes as $continente): ?>

            <!-- Recorremos para enseñar todas las categorias -->
            <section class="seccion-continente mb-5">
                <!-- Titulo continente -->
                <div class="row mb-3">
                    <div class="col-12 vueling text-black">
                        <h2><?= htmlspecialchars($continente->getNombre()) ?></h2>
                    </div>
                </div>

                <!-- Enseñamos todos los platos en fila de la categoria -->
                <div class="row g-4">
                    <!-- Primero recorre el tipo -->
                    <?php foreach ($tipos as $nombreTipo => $productos): ?>
                        <!-- Luego recoge el producto -->
                        <?php foreach ($productos as $producto): ?>
                            <!-- Compara la categoria para enseñarlo en la que es -->
                            <?php if ($producto->getCategoriaId() == $continente->getId()): ?>
                                
                                <!-- Enseñamos la tarjeta -->
                                <div class="col-12 col-sm-6 col-lg-3">
                                    <div class="tarjetas d-flex flex-column">
                                        <!-- Imagen -->
                                        <img src="assets/img/platos/<?= htmlspecialchars($producto->getImagen()) ?>"
                                            class="imgPlatos"
                                            alt="<?= htmlspecialchars($producto->getNombre()) ?>">
                                        <!-- Nombre del plato -->
                                        <div class="cuerpo-tarjeta d-flex flex-column flex-grow-1 p-3">
                                            <h4 class="titulo-plato vueling text-black">
                                                <?= htmlspecialchars($producto->getNombre()) ?>
                                            </h4>
                                        <!-- Descripcion -->
                                            <p class="descripcion sourceSans textoJustificado">
                                                <?= htmlspecialchars($producto->getDescripcion()) ?>
                                            </p>
                                        <!-- Boton y precio --> 
                                            <div class="pie-tarjeta d-flex justify-content-between align-items-center mt-auto">

                                                <!-- Condicional sobre si el producto es un plato, postre o bebida -->
                                                <?php if ($producto->getTipoId() == 1 || $producto->getTipoId() == 2): ?>
                                                    <!-- Si es plato o postre, redirige a editarlo -->
                                                    <a class="botonProducto"
                                                        href="<?= url ?>?controller=producto&action=detalle&id=<?= $producto->getId() ?>&tipo=<?= $producto->getTipoId() ?>">
                                                        AÑADIR
                                                    </a>
                                                <!-- No es bebida -->
                                                <?php else: ?>
                                                    <!-- Lo añade directo al carrito -->
                                                    <a class="botonProducto"
                                                        href="<?= url ?>?controller=carrito&action=anadirBebida&id=<?= $producto->getId() ?>&tipo=<?= $producto->getTipoId() ?>">
                                                        AÑADIR
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <!-- Precio del producto-->
                                                <h5 class="precio vueling mb-0"><?= number_format((float)$producto->getPrecio(), 2, ',', '.') ?> €</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
</div>