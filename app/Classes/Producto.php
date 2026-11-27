<?php

namespace App\Classes;

/**
 * Clase Producto: representa un registro de la tabla `products`
 * y encapsula sus operaciones (guardar, modificar, eliminar, buscar).
 */
class Producto
{
    public ?int $id;
    public string $description;
    public float $price;
    public int $stock;

    public function __construct(array $datos = [])
    {
        $this->id          = isset($datos['id']) && $datos['id'] !== '' ? (int) $datos['id'] : null;
        $this->description = trim($datos['description'] ?? '');
        $this->price       = (float) ($datos['price'] ?? 0);
        $this->stock       = (int) ($datos['stock'] ?? 0);
    }

    /** INSERT: devuelve el ID del nuevo producto. */
    public function guardar(): int
    {
        Database::ejecutar(
            'INSERT INTO products (description, price, stock, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())',
            [$this->description, $this->price, $this->stock]
        );
        return Database::ultimoId();
    }

    /** UPDATE: devuelve true si el producto existe. */
    public function modificar(): bool
    {
        Database::ejecutar(
            'UPDATE products SET description = ?, price = ?, stock = ?, updated_at = NOW() WHERE id = ?',
            [$this->description, $this->price, $this->stock, $this->id]
        );
        return self::existe($this->id);
    }

    /** DELETE por ID. */
    public static function eliminar(int $id): bool
    {
        return Database::ejecutar('DELETE FROM products WHERE id = ?', [$id]) > 0;
    }

    /** SELECT con filtro por descripción o ID (vacío = todos). */
    public static function buscar(string $termino = ''): array
    {
        if ($termino === '') {
            return Database::consultar('SELECT id, description, price, stock FROM products ORDER BY id DESC');
        }
        return Database::consultar(
            'SELECT id, description, price, stock FROM products
            WHERE description LIKE ? OR id = ? ORDER BY id DESC',
            ['%' . $termino . '%', is_numeric($termino) ? (int) $termino : 0]
        );
    }

    public static function existe(?int $id): bool
    {
        if (!$id) return false;
        return count(Database::consultar('SELECT id FROM products WHERE id = ?', [$id])) > 0;
    }
}
