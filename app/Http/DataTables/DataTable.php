<?php

namespace App\Http\DataTables;

class DataTable
{
    /**
     * Handle dynamic static method calls into the method.
     *
     * @param  string  $method
     * @param  array  $parameters
     * @return mixed
     */
    public static function __callStatic($method, $parameters)
    {
        return (new static)->$method(...$parameters);
    }

    /**
     * Filter method for DataTable
     *
     * @param  mixed  $query
     * @return mixed
     */
    public function filter($query)
    {
        return $query;
    }
}