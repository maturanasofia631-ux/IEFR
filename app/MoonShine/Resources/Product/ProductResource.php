<?php

namespace App\MoonShine\Resources\Product;

use App\Models\Product;
use App\MoonShine\Resources\Category\CategoryResource;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;

class ProductResource extends ModelResource
{
    protected string $model = Product::class;
    protected string $title = 'Products';
    public string $column = 'name';

    protected function indexFields(): iterable
    {
        return [
            ID::make(),
            Text::make('Name', 'name'),
            Number::make('Price', 'price'),
            BelongsTo::make('Category', 'category', resource: CategoryResource::class),
        ];
    }

    protected function formFields(): iterable
    {
        return [
            ID::make(),
            Text::make('Name', 'name'),
            Number::make('Price', 'price'),
            BelongsTo::make('Category', 'category', resource: CategoryResource::class),
        ];
    }

    protected function detailFields(): iterable
    {
        return [
            ID::make(),
            Text::make('Name', 'name'),
            Number::make('Price', 'price'),
            BelongsTo::make('Category', 'category', resource: CategoryResource::class),
        ];
    }
}