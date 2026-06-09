<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Student;

use App\Models\Student;
use App\MoonShine\Resources\LateArrival\LateArrivalResource;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Laravel\Fields\Relationships\HasMany;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;
use MoonShine\UI\Components\Layout\Box;

/**
 * @extends ModelResource<Student>
 */
class StudentResource extends ModelResource
{
    protected string $model = Student::class;

    protected string $title = 'Estudiantes';

    protected string $column = 'nombre';

    /**
     * @return list<\MoonShine\UI\Fields\Field>
     */
    protected function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Nombre', 'nombre')->sortable(),
            Text::make('Grado', 'grado')->sortable(),
            Text::make('Código', 'codigo'),
        ];
    }

    /**
     * @return list<\MoonShine\UI\Fields\Field>
     */
    protected function formFields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Nombre completo', 'nombre')
                    ->required()
                    ->placeholder('Ej: Juan Pérez'),

                Text::make('Grado', 'grado')
                    ->required()
                    ->placeholder('Ej: 10A'),

                Text::make('Código estudiantil', 'codigo')
                    ->placeholder('Ej: 2024001'),

                Textarea::make('Observaciones', 'observaciones'),
            ]),
        ];
    }

    /**
     * @return list<\MoonShine\UI\Fields\Field>
     */
    protected function detailFields(): iterable
    {
        return [
            ID::make(),
            Text::make('Nombre', 'nombre'),
            Text::make('Grado', 'grado'),
            Text::make('Código', 'codigo'),
            Textarea::make('Observaciones', 'observaciones'),
            HasMany::make(
                'Llegadas Tarde',
                'lateArrivals',
                resource: LateArrivalResource::class
            ),
        ];
    }

    public function search(): array
    {
        return ['nombre', 'codigo', 'grado'];
    }
}