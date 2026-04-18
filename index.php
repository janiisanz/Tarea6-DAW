<?php
/**
 * Sistema de Gestión de Inventario Básico
 * * @author Janire Sánchez Herrero
 * @version 1.0.0
 */

/**
 * Clase para gestionar productos del inventario
 */
class Inventario {
    /** @var array Lista de productos */
    private $productos = [];

    /**
     * Añade un nuevo producto al inventario
     * * @param string $nombre Nombre del producto
     * @param float $precio Precio unitario
     * @param int $cantidad Cantidad disponible
     * @return bool True si se añadió correctamente
     */
    public function agregarProducto($nombre, $precio, $cantidad) {
        $this->productos[] = [
            'nombre' => $nombre,
            'precio' => $precio,
            'cantidad' => $cantidad
        ];
        return true;
    }
}

/**
* Calcula el valor total del inventario
* * @return float Suma total de (precio * cantidad)
*/
public function calcularTotal() {
    $total = 0;
    foreach ($this->productos as $p) {
        $total += ($p['precio'] * $p['cantidad']);
    }
    return $total;
}