<?php

namespace App\GraphQL\Mutations;

use App\Models\Alumno;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Mutation;

class CrearAlumnoMutation extends Mutation
{
    protected $attributes = [
        'name' => 'crearAlumno',
    ];

    public function type(): Type
    {
        return GraphQL::type('Alumno');
    }

    public function args(): array
    {
        return [
            'nombre' => ['type' => Type::nonNull(Type::string())],
            'apellido' => ['type' => Type::nonNull(Type::string())],
            'email' => ['type' => Type::nonNull(Type::string())],
            'edad' => ['type' => Type::nonNull(Type::int())],
        ];
    }

    public function resolve($root, $args)
    {
        return Alumno::create($args);
    }
}
