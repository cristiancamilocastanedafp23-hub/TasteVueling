<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taste Vueling</title>

    <!-- Favicon --> 
    <link rel="icon" href="assets/icons/favicon/plane.svg" type="image/svg+xml">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Bootrstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS Global -->
    <link rel="stylesheet" href="assets/css/global.css">

    <!-- CSS del Header -->
    <link rel="stylesheet" href="assets/css/header.css">

    <!-- CSS del Registro y el Login -->
    <link rel="stylesheet" href="assets/css/registreLogin.css">

    <!-- CSS de la Home -->
    <link rel="stylesheet" href="assets/css/home.css">

    <!-- CSS de la Carta -->
    <link rel="stylesheet" href="assets/css/carta.css">

    <!-- CSS de editar -->
    <link rel="stylesheet" href="assets/css/editar.css">

    <!-- CSS del carrito -->
    <link rel="stylesheet" href="assets/css/carrito.css">
    <!-- CSS del checkout -->
    <link rel="stylesheet" href="assets/css/checkout.css">

    <!-- CSS del carrito -->
    <link rel="stylesheet" href="assets\css\pedidoConfirmado.css">

    <!-- CSS de las migas de pan -->
    <link rel="stylesheet" href="assets/css/migasPan.css">

    <!-- CSS del panel de usuario -->
    <link rel="stylesheet" href="assets/css/panelUser.css?version=1.0">

    <!-- CSS del Footer -->
    <link rel="stylesheet" href="assets/css/footer.css">

    <!-- CSS del error -->
    <link rel="stylesheet" href="assets/css/error.css">

    <!-- JavaScript del scroll del header -->
    <script src="assets/js/header.js"></script>

    <!-- JavaScript de la página activa del header -->
    <script src="assets/js/menu.js"></script>

    <!-- JavaScript del fallo del registro o login --> 
    <script src="assets/js/panelLoginRegister.js"></script>

    <!-- JavaScript para cambiar el precio al añadir --> 
    <script src="assets/js/editarProducto.js"></script>

</head>
<body>

    <!-- Cargamos el Header -->
    <?php include_once __DIR__ . '/partials/header.php';?>

    <!-- Mostramos las migas de pan durante el proceso de compra -->
    <?php if (isset($pasoCompra)): ?>
        <?php include __DIR__ . '/partials/migasPan.php'; ?>
    <?php endif; ?>

    <!-- Cargamos la variable view --> 
    <?php include_once $view?>

    <!-- Cargamos el Footer --> 
    <?php include_once __DIR__ . '/partials/footer.php';?>

</body>
</html>