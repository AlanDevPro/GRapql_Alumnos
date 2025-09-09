<?php

namespace App\GraphQL\Queries;

use App\Models\Alumno;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Query;

class AlumnoQuery extends Query
{
    protected $attributes = [
        'name' => 'alumno',
    ];

    public function type(): Type
    {
        return GraphQL::type('Alumno');
    }

    public function args(): array
    {
        return [
            'id' => ['name' => 'id', 'type' => Type::int()],
        ];
    }

    public function resolve($root, $args)
    {
        return Alumno::find($args['id']);
    }
}
