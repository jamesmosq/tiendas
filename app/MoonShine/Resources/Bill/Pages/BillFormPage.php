<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Bill\Pages;

use App\MoonShine\Resources\Order\OrderResource;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FormBuilderContract;
use MoonShine\UI\Components\FormBuilder;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use App\MoonShine\Resources\Bill\BillResource;
use MoonShine\Support\ListOf;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Components\Layout\Box;
use Throwable;


/**
 * @extends FormPage<BillResource>
 */
class BillFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Invoice Number', 'invoice_number')->required(),
                BelongsTo::make('Order', 'order', resource: OrderResource::class)->required(),
                Date::make('Bill Date', 'bill_date')->required(),
                Date::make('Due Date', 'due_date'),
                Date::make('Paid Date', 'paid_date'),
                Number::make('Tax Rate', 'tax_rate')->default(0),
                Number::make('Tax Value', 'tax_value')->default(0),
                Number::make('Discount Applied', 'discount_applied')->default(0),
                Number::make('Total Amount', 'total_amount')->required(),
                Select::make('Payment Method', 'payment_method')
                    ->options([
                        'cash' => 'Cash',
                        'credit_card' => 'Credit Card',
                        'debit_card' => 'Debit Card',
                        'transfer' => 'Transfer',
                    ])
                    ->default('cash'),
                Select::make('Status', 'status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'cancelled' => 'Cancelled',
                        'refunded' => 'Refunded',
                    ])
                    ->default('pending'),
                Textarea::make('Notes', 'notes'),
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
            'invoice_number' => 'required|string|unique:bills,invoice_number,' . $item->id,
            'order_id' => 'required|exists:orders,id',
            'bill_date' => 'required|date',
            'due_date' => 'nullable|date',
            'paid_date' => 'nullable|date',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'tax_value' => 'nullable|numeric|min:0',
            'discount_applied' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,credit_card,debit_card,transfer',
            'status' => 'required|in:pending,paid,cancelled,refunded',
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
