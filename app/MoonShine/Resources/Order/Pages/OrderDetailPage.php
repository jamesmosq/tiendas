<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Order\Pages;

use App\MoonShine\Resources\Bill\BillResource;
use App\MoonShine\Resources\Client\ClientResource;
use App\MoonShine\Resources\Product\ProductResource;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Fields\Relationships\BelongsToMany;
use MoonShine\Laravel\Fields\Relationships\HasMany;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\UI\Components\Table\TableBuilder;
use MoonShine\Contracts\UI\FieldContract;
use App\MoonShine\Resources\Order\OrderResource;
use MoonShine\Support\ListOf;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;
use Throwable;


/**
 * @extends DetailPage<OrderResource>
 */
class OrderDetailPage extends DetailPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make(),
            Text::make('Order Number', 'order_number'),
            BelongsTo::make('Client', 'client', resource: ClientResource::class),
            Date::make('Order Date', 'order_date'),
            Number::make('Discount Amount', 'discount_amount'),
            Number::make('Tax Amount', 'tax_amount'),
            Number::make('Shipping Cost', 'shipping_cost'),
            Number::make('Total Amount', 'total_amount'),
            Select::make('Status', 'status')
                ->options([
                    'pending' => 'Pending',
                    'completed' => 'Completed',
                    'cancelled' => 'Cancelled',
                ]),
            Select::make('Payment Status', 'payment_status')
                ->options([
                    'unpaid' => 'Unpaid',
                    'partial' => 'Partial',
                    'paid' => 'Paid',
                    'overdue' => 'Overdue',
                ]),
            Date::make('Estimated Delivery', 'estimated_delivery'),
            Date::make('Actual Delivery', 'actual_delivery'),
            Text::make('Tracking Number', 'tracking_number'),
            Textarea::make('Notes', 'notes'),
            BelongsToMany::make('Products', 'products', resource: ProductResource::class)
                ->fields([
                    Number::make('Quantity', 'quantity')->required()->min(1),
                    Number::make('Unit Price', 'unit_price')->required()->min(0),
                    Number::make('Subtotal', 'subtotal')->required()->min(0),
                ]),
            HasMany::make('Bills', 'bills', resource: BillResource::class),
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
