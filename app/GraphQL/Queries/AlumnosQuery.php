<?php

namespace App\GraphQL\Queries;

use App\Models\Alumno;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Query;

class AlumnosQuery extends Query
{
    protected $attributes = [
        'name' => 'alumnos',
    ];

    public function type(): Type
    {
        return Type::listOf(GraphQL::type('Alumno'));
    }

    public function resolve($root, $args)
    {
        return Alumno::all();
    }
}
