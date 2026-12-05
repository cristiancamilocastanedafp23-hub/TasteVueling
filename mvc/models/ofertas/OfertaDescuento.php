<?php

// Incluimos la clase padre Oferta
include_once __DIR__ . '/Oferta.php';

// Indicamos que la clase hereda de oferta
class OfertaDescuento extends Oferta
{
    public function __construct($id = null, $nombre = null, $descripcion = null, $tipo = null, $valor = null, $codigo = null, $fecha_inicio = null, $fecha_fin = null, $activa = null, $puntos_necesarios = null) 
    {
        parent::__construct($id, $nombre, $descripcion, $tipo, $valor, $codigo, $fecha_inicio, $fecha_fin, $activa, $puntos_necesarios);
    }

    // Funcion de calcular el descuento obligatoria
    public function calcularDescuento(array $carrito, float $subtotal): float
    {
        // Si la oferta tiene productos específicos (Ásia),
        // calculamos el importe solo de esos productos en el carrito
        if (!empty($this->productos)) {
            // Variable que recogerá el precio de todos los productos que haya del continente 
            // la inicialiamos en 0
            $precioProductos = 0;

            // Recorremos el carrito para sumar el precio y la cantidad productos
            foreach ($carrito as $producto) {
                // Condicional para sumar la cantidad
                if (in_array((int) $producto['id'], $this->productos)) {
                    $precioProductos += (float) $producto['precio'] * ($producto['cantidad'] ?? 1);
                }
            }
        } else {
            // Si no tiene productos específicos, el descento es para todo el carrito
            $precioProductos = $subtotal;
        }

        // Calculamos el descuento
        $descuento = $precioProductos * ($this->valor / 100);

        // Nos aseguramos de no superar el subtotal y redondeamos
        return round(min($descuento, $subtotal), 2);
    }
}