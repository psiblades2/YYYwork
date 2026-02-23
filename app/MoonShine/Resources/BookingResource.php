<?php
// app/MoonShine/Resources/BookingResource.php

namespace App\MoonShine\Resources;

use App\Models\Booking;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Components\Layout\Flex;

class BookingResource extends ModelResource
{
    protected string $model = Booking::class;

    protected string $title = 'Бронирования'; // Заголовок на русском

    protected function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('ФИО', 'full_name'),
            Text::make('Телефон', 'phone'),
            Number::make('Часов', 'hours'),
            Switcher::make('С коньками', 'with_skates'),
            Number::make('ID коньков', 'skate_id'),
            Number::make('Сумма', 'total_price'),
            Switcher::make('Оплачено', 'is_paid'),
            Date::make('Дата брони', 'created_at'),
        ];
    }

    protected function formFields(): iterable
    {
        return [
            Flex::make([
                ID::make(),
                Text::make('ФИО', 'full_name')->required(),
                Text::make('Телефон', 'phone')->required(),
                Number::make('Часов', 'hours')->required(),
                Switcher::make('С коньками', 'with_skates'),
                Number::make('ID коньков', 'skate_id')->nullable(),
                Number::make('Сумма', 'total_price')->required(),
                Switcher::make('Оплачено', 'is_paid'),
            ])
        ];
    }

    protected function rules($item): array
    {
        return [
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'hours' => 'required|integer|in:1,2,3,4',
            'with_skates' => 'boolean',
            'skate_id' => 'nullable|integer|exists:skates,id',
            'total_price' => 'required|integer|min:0',
            'is_paid' => 'boolean',
        ];
    }

    // Фильтры для удобного поиска
    protected function filters(): iterable
    {
        return [
            Switcher::make('Оплачено', 'is_paid'),
            Switcher::make('С коньками', 'with_skates'),
            Number::make('Часов', 'hours'),
        ];
    }
}