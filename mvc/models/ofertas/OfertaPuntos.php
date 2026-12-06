<?php

// Incluimos la clase padre Oferta
include_once __DIR__ . '/Oferta.php';

// Indicamos que la clase hereda de Oferta
class OfertaPuntos extends Oferta
{
    public function __construct($id = null, $nombre = null, $descripcion = null, $tipo = null, $valor = null, $codigo = null, $fecha_inicio = null, $fecha_fin = null, $activa = null, $puntos_necesarios = null) 
    {
        parent::__construct($id, $nombre, $descripcion, $tipo, $valor, $codigo, $fecha_inicio, $fecha_fin, $activa, $puntos_necesarios);
    }

    // Calcula el importe a restar del precio
    public function calcularDescuento(array $carrito, float $subtotal): float
    {
        // Pasamos a decimal y nos quedamos con el valor minimo entre
        // los dos numeros, para evitar que quedará en negativo
        $descuento = min((float) $this->valor, $subtotal);

        // Redondeamos a dos decimales
        return round($descuento, 2);
    }
}