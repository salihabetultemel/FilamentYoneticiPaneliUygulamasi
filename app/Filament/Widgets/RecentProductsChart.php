<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class RecentProductsChart extends ChartWidget
{
    protected ?string $heading = 'Products added in last 5 days';

    protected function getData(): array
    {
        // Son 5 günün (bugün dahil) etiketleri ve sayıları
        $labels = [];
        $counts = [];

        for ($i = 4; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $labels[] = $day->format('d M');
            // O gün eklenen ürün sayısı
            $counts[] = Product::whereDate('created_at', $day)->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Products',
                    'data' => $counts,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line'; // komutta line seçtik.
    }
}
