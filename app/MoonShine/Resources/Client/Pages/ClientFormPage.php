<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Client\Pages;

use App\MoonShine\Resources\Order\OrderResource;
use MoonShine\Laravel\Fields\Relationships\HasMany;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FormBuilderContract;
use MoonShine\UI\Components\FormBuilder;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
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
use MoonShine\UI\Components\Layout\Box;
use Throwable;


/**
 * @extends FormPage<ClientResource>
 */
class ClientFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Select::make('Document Type', 'document_type')
                    ->options([
                        'ID' => 'ID',
                        'Passport' => 'Passport',
                        'Driver License' => 'Driver License',
                    ])
                    ->default('ID'),
                Text::make('Document Number', 'document_number')->required(),
                Text::make('Name', 'name')->required(),
                Email::make('Email', 'email')->required(),
                Phone::make('Phone', 'phone')->required(),
                Phone::make('Phone Secondary', 'phone_secondary'),
                Email::make('Email Secondary', 'email_secondary'),
                Textarea::make('Address', 'address'),
                Text::make('City', 'city'),
                Date::make('Birth Date', 'birth_date'),
                Select::make('Gender', 'gender')
                    ->options([
                        'M' => 'Male',
                        'F' => 'Female',
                        'Other' => 'Other',
                    ]),
                Number::make('Credit Limit', 'credit_limit')->default(0),
                Textarea::make('Notes', 'notes'),
                Switcher::make('Is Active', 'is_active')->default(true),
                HasMany::make('Orders', 'orders', resource: OrderResource::class),
            ]),
        ];
    }

    protected function buttons(): ListOf
    {
        return parent::buttons();
    }

    protected function formButtons(): ListOf
    {
        return parent::formButtons();
    }

    protected function rules(mixed $item): array
    {
        return [
            'document_type' => 'required|in:ID,Passport,Driver License',
            'document_number' => 'required|string|unique:clients,document_number,' . $item->id,
            'name' => 'required|string',
            'email' => 'required|email|unique:clients,email,' . $item->id,
            'phone' => 'required|string',
            'city' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'credit_limit' => 'nullable|numeric|min:0',
        ];
    }

    /**
     * @param  FormBuilder  $component
     *
     * @return FormBuilder
     */
    protected function modifyFormComponent(FormBuilderContract $component): FormBuilderContract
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
