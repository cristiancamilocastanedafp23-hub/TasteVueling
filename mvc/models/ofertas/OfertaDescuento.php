<?php

// Incluimos la clase padre Oferta
include_once __DIR__ . '/Oferta.php';

// Indicamos que la clase hereda de oferta
class OfertaDescuento extends Oferta
{
    // Indicamos que hereda del constructor
    public function __construct($id = null, $nombre = null, $descripcion = null, $tipo = null, $valor = null,$codigo = null, $fecha_inicio = null, $fecha_fin = null, $activa = null,$puntos_necesarios = null ) 
    {
        return parent::__construct($id,$nombre,$descripcion,$tipo,$valor,$codigo,$fecha_inicio,$fecha_fin,$activa,$puntos_necesarios);
    }

    // Funcion que calcula el descuento para su tipo, la que hemos definido en la clase padre
    public function calcularDescuento(array $carrito, float $subtotal): float
    {
        // Calculamos el 20%
        $descuento = $subtotal * ($this->valor / 100);

        // Lo devolvemos y redondeamos
        return round($descuento, 2);
    }
}