<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/** Susunan jadual melalui ?sort=...&dir=asc|desc. Hanya kunci dalam senarai dibenarkan. */
class Sort
{
    /**
     * @param  array<string,mixed>  $columns  kunci URL => lajur pangkalan data atau subquery
     * @return bool false jika tiada susunan sah diminta (pemanggil guna susunan asal)
     */
    public static function apply(Builder $query, Request $request, array $columns): bool
    {
        $key = $request->query('sort');
        if (! is_string($key) || ! isset($columns[$key])) {
            return false;
        }

        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';
        $query->orderBy($columns[$key], $dir)->orderBy($query->getModel()->getQualifiedKeyName(), $dir);

        return true;
    }
}
