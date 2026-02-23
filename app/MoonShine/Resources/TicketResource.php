<?php
// app/MoonShine/Resources/TicketResource.php

namespace App\MoonShine\Resources;

use App\Models\Ticket;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Components\Layout\Flex;

class TicketResource extends ModelResource
{
    protected string $model = Ticket::class;

    protected string $title = 'Билеты';

    protected function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('ФИО', 'full_name'),
            Text::make('Телефон', 'phone'),
            Number::make('Цена', 'price'),
            Switcher::make('Оплачено', 'is_paid'),
            Date::make('Дата покупки', 'created_at'),
        ];
    }

    protected function formFields(): iterable
    {
        return [
            Flex::make([
                ID::make(),
                Text::make('ФИО', 'full_name')->required(),
                Text::make('Телефон', 'phone')->required(),
                Number::make('Цена', 'price')->required(),
                Switcher::make('Оплачено', 'is_paid'),
            ])
        ];
    }

    protected function rules($item): array
    {
        return [
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'price' => 'required|integer|min:0',
            'is_paid' => 'boolean',
        ];
    }

    // Упрощенные фильтры без label()
    protected function filters(): iterable
    {
        return [
            Switcher::make('Оплачено', 'is_paid'),
        ];
    }

    // Сортировка по умолчанию - новые сверху
    protected function sort(): array
    {
        return ['created_at' => 'desc'];
    }
}