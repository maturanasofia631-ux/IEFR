<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\LateArrival;

use App\Models\LateArrival;
use App\MoonShine\Resources\Student\StudentResource;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Textarea;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Components\Layout\Box;

/**
 * @extends ModelResource<LateArrival>
 */
class LateArrivalResource extends ModelResource
{
    protected string $model = LateArrival::class;

    protected string $title = 'Llegadas Tarde';

    /**
     * @return list<\MoonShine\UI\Fields\Field>
     */
    protected function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make(
                'Estudiante',
                'student',
                formatted: fn($item) => $item->nombre,
                resource: StudentResource::class
            )->searchable(),
            Date::make('Fecha', 'fecha')->sortable(),
            Text::make('Hora', 'hora'),
            Text::make('Motivo', 'motivo'),
            Switcher::make('¿Tiene excusa?', 'tiene_excusa'),
        ];
    }

    /**
     * @return list<\MoonShine\UI\Fields\Field>
     */
    protected function formFields(): iterable
    {
        return [
            Box::make([
                BelongsTo::make(
                    'Estudiante',
                    'student',
                    formatted: fn($item) => $item->nombre,
                    resource: StudentResource::class
                )->required()->searchable(),

                Date::make('Fecha', 'fecha')
                    ->required()
                    ->default(now()->toDateString()),

                Text::make('Hora de llegada', 'hora')
                    ->required()
                    ->placeholder('Ej: 07:15'),

                Select::make('Motivo', 'motivo')
                    ->options([
                        'Transporte'  => 'Transporte',
                        'Salud'       => 'Salud',
                        'Familia'     => 'Familia',
                        'Cita médica' => 'Cita médica',
                        'Clima'       => 'Clima',
                        'Sin motivo'  => 'Sin motivo justificado',
                        'Otro'        => 'Otro',
                    ])
                    ->required(),

                Switcher::make('¿Cuenta con excusa?', 'tiene_excusa'),

                Textarea::make('Observación', 'observacion')
                    ->placeholder('Notas adicionales...'),
            ]),
        ];
    }

    /**
     * @return list<\MoonShine\UI\Fields\Field>
     */
    protected function detailFields(): iterable
    {
        return $this->formFields();
    }

    public function search(): array
    {
        return ['motivo', 'observacion'];
    }
}