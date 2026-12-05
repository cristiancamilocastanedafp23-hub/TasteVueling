<?php
// Función auxiliar
class Carrito
{
    // Devuelve el total de productos del carrito (suma las cantidades)
    public static function contarProductos(): int
    {
        // Variable en 0
        $total = 0;

        // Si no hay productos en el carrito recorre un array vacio
        // sino recorre y suma 1
        foreach ($_SESSION['carrito'] ?? [] as $item) {
            $total += $item['cantidad'] ?? 1;
        }

        // Devolvemos el total
        return $total;
    }
}