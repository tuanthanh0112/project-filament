<?php

namespace App\Filament\Widgets;

use App\Models\Company;
use App\Models\Post;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class ExampleChart extends ChartWidget
{
    protected static ?string $heading = 'Chart';

    protected function getData(): array
    {
        $dataPost = Trend::model(Post::class)
            ->between(
                start: now()->startOfWeek(),
                end: now()->endOfWeek()
            )
            ->perDay()
            ->count();
        $dataCompany = Trend::model(Company::class)
            ->between(
                start: now()->startOfWeek(),
                end: now()->endOfWeek()
            )
            ->perDay()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Blog posts',
                    'data' => $dataPost->map( fn (TrendValue $value) =>  $value->aggregate),
                    'backgroundColor' => '#36A2EB',
                    'borderColor' => '#9BD0F5',
                ],
                [
                    'label' => 'Company posts',
                    'data' => $dataCompany->map( fn (TrendValue $value) =>  $value->aggregate),
                    'backgroundColor' => '#EF4444',
                    'borderColor' => '#EF4444',
                ],
            ],
            'labels' => $dataPost->map(fn (TrendValue $value) => $value->date),
        ];
    }

    protected function getFilters(): ?array
    {
        return [
            'today' => 'Today',
            'week' => 'Last week',
            'month' => 'Last month',
            'year' => 'This year',
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}

