<?php

// Incluimos el archivo DAO de las Categorias
include_once("mvc/models/categorias/CategoriaDAO.php");

// Incluimos el archivo DAO de los Platos
include_once("mvc/models/platos/PlatoDAO.php");

// Incluimos el archivo DAO de los Postres
include_once("mvc/models/postres/PostreDAO.php");

// Incluimos el archivo DAO de las Bebidas
include_once("mvc/models/bebidas/BebidaDAO.php");

// Creamos la clase controller de carta
class cartaController
{
    // Clase que enseña las categorias
    public function index()
    {
        // Variable con todos las categorias
        $continenteBotones = CategoriaDAO::getAll();

        // Variable del continente seleccionado
        $continenteSelect = $_GET['continente'] ?? '';

        // Condicional para las categorias
        if($continenteSelect == ""){
            // Obtenemos todas las categorias, en mi caso, son los continentes
            $continentes = CategoriaDAO::getAll();
        }else{
            // Obtenemos la categoria seleccionada por el usuario
            $continentes = CategoriaDAO::getNombre($continenteSelect);

            // Si coloca un continente que no existe, salta el error
            if(empty($continentes)) {
                showError(404, "No existe el continente");
            }
        }


        // PLATOS - BEBIDAS - POSTRES

        // Obtenemos los platos
        $platos = PlatoDAO::getAll();

        // Obtenemos los postres
        $postres = PostreDAO::getAll();

        // Obtenemos las bebidas
        $bebidas = BebidaDAO::getAll();

        // Ahora en un array pondremos nuestros tipos en un array
        $tipos = [
            'Platos'  => $platos,
            'Postres' => $postres,
            'Bebidas' => $bebidas,
        ];        

        // Definimos la variable con la ruta
        $view = "mvc/views/carta/carta.php";
        
        // La incluimos en el main.php
        include_once 'mvc/views/main.php';
    }
}
