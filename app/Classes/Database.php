<?php

namespace App\Classes;

use Illuminate\Support\Facades\DB;

/**
 * Clase DB: centraliza el acceso a MySQL.
 * Todas las consultas usan parámetros (?) para evitar inyección SQL.
 */
class Database
{
    /** Ejecuta un SELECT y devuelve un arreglo de filas (objetos). */
    public static function consultar(string $sql, array $params = []): array
    {
        return DB::select($sql, $params);
    }

    /** Ejecuta INSERT / UPDATE / DELETE y devuelve filas afectadas. */
    public static function ejecutar(string $sql, array $params = []): int
    {
        return DB::affectingStatement($sql, $params);
    }

    /** Último ID autoincremental insertado. */
    public static function ultimoId(): int
    {
        return (int) DB::getPdo()->lastInsertId();
    }
}
