<?php

// Creamos la clase controller del panel de administración
class adminController
{
    public function index()
    {
        // (Opcional) Si quieres restringir el acceso solo a usuarios con rol 'admin':
        /*
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']->getRol() !== 'admin') {
            header("Location: " . url . "?controller=home");
            exit;
        }
        */

        // Definimos la variable con la ruta de la vista
        $view = "mvc/views/admin/admin.php";

        // La incluimos en el main.php
        include_once "mvc/views/main.php";
    }
}