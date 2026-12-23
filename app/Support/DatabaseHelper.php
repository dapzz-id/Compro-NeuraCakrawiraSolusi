<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class DatabaseHelper
{
    /**
     * Get SQL expression for formatting a datetime column as 'YYYY-MM' for a specific driver.
     *
     * @param string $driver Database driver ('pgsql', 'sqlite', 'mysql', etc.)
     * @param string $column Column name
     * @return string
     */
    public static function expressionForDriver(string $driver, string $column = 'created_at'): string
    {
        return match ($driver) {
            'pgsql' => "TO_CHAR({$column}, 'YYYY-MM')",
            'sqlite' => "strftime('%Y-%m', {$column})",
            default => "DATE_FORMAT({$column}, '%Y-%m')", // MySQL, MariaDB, etc.
        };
    }

    /**
     * Get cross-database SQL expression for formatting a datetime column as 'YYYY-MM'
     * based on the active connection driver.
     *
     * @param string $column Column name
     * @param string|null $connection Connection name
     * @return string
     */
    public static function formatYearMonth(string $column = 'created_at', ?string $connection = null): string
    {
        $driver = DB::connection($connection)->getDriverName();

        return self::expressionForDriver($driver, $column);
    }
}
