<?php

namespace App\MoonShine\Resources\Category;

use App\Models\Category;
use App\MoonShine\Resources\Product\ProductResource;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\Laravel\Fields\Relationships\HasMany;

class CategoryResource extends ModelResource
{
    protected string $model = Category::class;
    protected string $title = 'Categories';
    public string $column = 'name';

    protected function indexFields(): iterable
    {
        return [
            ID::make(),
            Text::make('Name', 'name'),
        ];
    }

    protected function formFields(): iterable
    {
        return [
            ID::make(),
            Text::make('Name', 'name'),
        ];
    }

    protected function detailFields(): iterable
    {
        return [
            ID::make(),
            Text::make('Name', 'name'),
            HasMany::make('Products', 'products', resource: ProductResource::class),
        ];
    }
}