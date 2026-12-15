<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;

final class SqlLike
{
    /**
     * Terapkan pencarian LIKE case-insensitive dengan escape karakter wildcard
     * agar kompatibel penuh di SQLite maupun MySQL tanpa perluasan hasil.
     */
    public static function whereContains(Builder $query, string $column, string $term, string $boolean = 'and'): void
    {
        $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term);
        $wrapped = $query->getGrammar()->wrap($column);
        $clause = "LOWER({$wrapped}) LIKE LOWER(?) ESCAPE '!'";

        if ($boolean === 'or') {
            $query->orWhereRaw($clause, ["%{$escaped}%"]);
        } else {
            $query->whereRaw($clause, ["%{$escaped}%"]);
        }
    }
}
