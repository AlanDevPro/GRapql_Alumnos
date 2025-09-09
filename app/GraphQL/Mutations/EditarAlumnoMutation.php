<?php

namespace App\GraphQL\Mutations;

use App\Models\Alumno;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Mutation;

class EditarAlumnoMutation extends Mutation
{
    protected $attributes = [
        'name' => 'editarAlumno',
    ];

    public function type(): Type
    {
        return GraphQL::type('Alumno');
    }

    public function args(): array
    {
        return [
            'id' => ['type' => Type::nonNull(Type::int())],
            'nombre' => ['type' => Type::string()],
            'apellido' => ['type' => Type::string()],
            'email' => ['type' => Type::string()],
            'edad' => ['type' => Type::int()],
        ];
    }

    public function resolve($root, $args)
    {
        $alumno = Alumno::findOrFail($args['id']);
        $alumno->update($args);
        return $alumno;
    }
}
