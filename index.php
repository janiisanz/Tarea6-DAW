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
