<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Bill\Pages;

use App\MoonShine\Resources\Order\OrderResource;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\UI\Components\Table\TableBuilder;
use MoonShine\Contracts\UI\FieldContract;
use App\MoonShine\Resources\Bill\BillResource;
use MoonShine\Support\ListOf;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;
use Throwable;


/**
 * @extends DetailPage<BillResource>
 */
class BillDetailPage extends DetailPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make(),
            Text::make('Invoice Number', 'invoice_number'),
            BelongsTo::make('Order', 'order', resource: OrderResource::class),
            Date::make('Bill Date', 'bill_date'),
            Date::make('Due Date', 'due_date'),
            Date::make('Paid Date', 'paid_date'),
            Number::make('Tax Rate', 'tax_rate'),
            Number::make('Tax Value', 'tax_value'),
            Number::make('Discount Applied', 'discount_applied'),
            Number::make('Total Amount', 'total_amount'),
            Select::make('Payment Method', 'payment_method')
                ->options([
                    'cash' => 'Cash',
                    'credit_card' => 'Credit Card',
                    'debit_card' => 'Debit Card',
                    'transfer' => 'Transfer',
                ]),
            Select::make('Status', 'status')
                ->options([
                    'pending' => 'Pending',
                    'paid' => 'Paid',
                    'cancelled' => 'Cancelled',
                    'refunded' => 'Refunded',
                ]),
            Textarea::make('Notes', 'notes'),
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
