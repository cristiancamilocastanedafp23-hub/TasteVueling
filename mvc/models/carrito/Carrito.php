<?php
// Función auxiliar para colocar el icono de la cantidad
// en la esquina derecha del carrito
class Carrito
{
    // Devuelve el total de productos dentro del carrito 
    public static function contarProductos(): int
    {
        // Inicializamos la variable de la cantidad en 0
        $total = 0;

        // Si no hay productos en el carrito recorre un array vacio
        // sino recorre y suma 1
        foreach ($_SESSION['carrito'] ?? [] as $producto) {
            $total += $producto['cantidad'] ?? 1;
        }

        // Devolvemos el total
        return $total;
    }
}