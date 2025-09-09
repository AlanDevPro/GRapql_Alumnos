<?php

namespace App\GraphQL\Mutations;

use App\Models\Alumno;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Mutation;

class EliminarAlumnoMutation extends Mutation
{
    protected $attributes = [
        'name' => 'eliminarAlumno',
    ];

    public function type(): Type
    {
        return Type::boolean();
    }

    public function args(): array
    {
        return [
            'id' => ['type' => Type::nonNull(Type::int())],
        ];
    }

    public function resolve($root, $args)
    {
        $alumno = Alumno::findOrFail($args['id']);
        return $alumno->delete();
    }
}
