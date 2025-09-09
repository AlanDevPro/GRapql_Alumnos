<?php

namespace App\GraphQL\Types;

use App\Models\Alumno;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class AlumnoType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Alumno',
        'description' => 'Datos de un alumno',
        'model' => Alumno::class,
    ];

    public function fields(): array
    {
        return [
            'id' => ['type' => Type::nonNull(Type::int())],
            'nombre' => ['type' => Type::string()],
            'apellido' => ['type' => Type::string()],
            'email' => ['type' => Type::string()],
            'edad' => ['type' => Type::int()],
        ];
    }
}
