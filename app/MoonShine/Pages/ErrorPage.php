<?php

declare(strict_types=1);

namespace App\MoonShine\Pages;

use MoonShine\Laravel\Pages\Page;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Components\Layout\Column;
use MoonShine\UI\Components\Layout\Grid;
use MoonShine\UI\Components\Heading;
use MoonShine\UI\Components\Link;

#[\MoonShine\MenuManager\Attributes\SkipMenu]
class ErrorPage extends Page
{
    /**
     * @return array<string, string>
     */
    public function getBreadcrumbs(): array
    {
        return [
            '#' => $this->getTitle()
        ];
    }

    public function getTitle(): string
    {
        return 'Error';
    }

    /**
     * @return list<ComponentContract>
     */
    protected function components(): iterable
    {
        // Obtener código y mensaje desde session flash o query params
        $statusCode = session('code', request()->get('code', 403));
        $message = session('message', request()->get('message', ''));

        // Mensajes personalizados en español según el código de error
        $errorMessages = [
            403 => [
                'title' => 'Acceso Denegado',
                'description' => 'No tienes permisos para acceder a este recurso.',
                'details' => 'Tu rol de usuario no tiene los privilegios necesarios para realizar esta acción. Si crees que esto es un error, contacta al administrador del sistema.',
            ],
            404 => [
                'title' => 'Página No Encontrada',
                'description' => 'El recurso que buscas no existe.',
                'details' => 'La página o recurso que intentas acceder no se encuentra disponible.',
            ],
            500 => [
                'title' => 'Error del Servidor',
                'description' => 'Ha ocurrido un error interno.',
                'details' => 'Estamos trabajando para resolver este problema. Por favor, intenta nuevamente más tarde.',
            ],
        ];

        $error = $errorMessages[$statusCode] ?? [
            'title' => 'Error',
            'description' => 'Ha ocurrido un error.',
            'details' => $message ?: 'Por favor, intenta nuevamente o contacta al administrador.',
        ];

        return [
            Grid::make([
                Column::make([
                    Box::make([
                        Heading::make($error['title'])
                            ->h(1)
                            ->customAttributes(['class' => 'text-center mb-4']),

                        Heading::make($error['description'])
                            ->h(3)
                            ->customAttributes(['class' => 'text-center text-gray-600 mb-6']),

                        Box::make([
                            Heading::make('Código de error: ' . $statusCode)
                                ->h(4)
                                ->customAttributes(['class' => 'text-center text-gray-500 mb-4']),

                            Heading::make($error['details'])
                                ->h(5)
                                ->customAttributes(['class' => 'text-center text-gray-500 mb-8']),

                            Link::make(
                                route('moonshine.index'),
                                'Volver al Dashboard'
                            )
                                ->customAttributes([
                                    'class' => 'btn btn-primary mx-auto block w-fit'
                                ]),
                        ])
                            ->customAttributes(['class' => 'bg-gray-50 p-6 rounded-lg']),
                    ])
                        ->customAttributes(['class' => 'p-8']),
                ])
                    ->columnSpan(12)
                    ->customAttributes(['class' => 'flex justify-center items-center min-h-[60vh]']),
            ])
        ];
    }
}
