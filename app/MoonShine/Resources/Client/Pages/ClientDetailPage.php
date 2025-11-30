<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Client\Pages;

use App\MoonShine\Resources\Order\OrderResource;
use MoonShine\Laravel\Fields\Relationships\HasMany;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\UI\Components\Table\TableBuilder;
use MoonShine\Contracts\UI\FieldContract;
use App\MoonShine\Resources\Client\ClientResource;
use MoonShine\Support\ListOf;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Email;
use MoonShine\UI\Fields\Phone;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Switcher;
use Throwable;


/**
 * @extends DetailPage<ClientResource>
 */
class ClientDetailPage extends DetailPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make(),
            Text::make('Document Type', 'document_type'),
            Text::make('Document Number', 'document_number'),
            Text::make('Name', 'name'),
            Email::make('Email', 'email'),
            Phone::make('Phone', 'phone'),
            Phone::make('Phone Secondary', 'phone_secondary'),
            Email::make('Email Secondary', 'email_secondary'),
            Textarea::make('Address', 'address'),
            Text::make('City', 'city'),
            Date::make('Birth Date', 'birth_date'),
            Text::make('Gender', 'gender'),
            Number::make('Credit Limit', 'credit_limit'),
            Textarea::make('Notes', 'notes'),
            Switcher::make('Is Active', 'is_active'),
            HasMany::make('Orders', 'orders', resource: OrderResource::class),
        ];
    }

    protected function buttons(): ListOf
    {
        return parent::buttons();
    }

    /**
     * @param  TableBuilder  $component
     *
     * @return TableBuilder
     */
    protected function modifyDetailComponent(ComponentContract $component): ComponentContract
    {
        return $component;
    }

    /**
     * @return list<ComponentContract>
     * @throws Throwable
     */
    protected function topLayer(): array
    {
        return [
            ...parent::topLayer()
        ];
    }

    /**
     * @return list<ComponentContract>
     * @throws Throwable
     */
    protected function mainLayer(): array
    {
        return [
            ...parent::mainLayer()
        ];
    }

    /**
     * @return list<ComponentContract>
     * @throws Throwable
     */
    protected function bottomLayer(): array
    {
        return [
            ...parent::bottomLayer()
        ];
    }
}
