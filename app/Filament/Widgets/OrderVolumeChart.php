<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class OrderVolumeChart extends ChartWidget
{
    protected ?string $heading = 'Order Volume';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Orders',
                    'data' => [434, 345, 453, 265, 478, 332, 532, 600, 712, 650, 780, 890],
                    'backgroundColor' => '#67C090',
                    'borderColor' => '#215B63',
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
