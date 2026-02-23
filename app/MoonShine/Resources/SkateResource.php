<?php

namespace App\MoonShine\Resources;

use App\Models\Skate;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Components\Layout\Flex;

class SkateResource extends ModelResource
{
    protected string $model = Skate::class;

    protected string $title = 'Коньки';

    protected function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Модель', 'model'),
            Number::make('Размер', 'size'),
            Number::make('Количество', 'quantity'),
        ];
    }

    protected function formFields(): iterable
    {
        return [
            Flex::make([
                ID::make()->sortable(),
                Text::make('Модель', 'model')->required(),
                Number::make('Размер', 'size')->required(),
                Number::make('Количество', 'quantity')->required(),
            ])
        ];
    }

    protected function rules($item): array
    {
        return [
            'model' => 'required|string|max:255',
            'size' => 'required|integer|min:20|max:50',
            'quantity' => 'required|integer|min:0',
        ];
    }
}