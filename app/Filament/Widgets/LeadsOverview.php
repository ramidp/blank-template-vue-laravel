<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Subscriber;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LeadsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $since = now()->subDays(30);

        return [
            Stat::make('Messages to answer', ContactMessage::where('status', 'new')->count())
                ->description('Status "New"'),
            Stat::make('Messages (30 days)', ContactMessage::where('created_at', '>=', $since)->count())
                ->description(ContactMessage::count().' in total'),
            Stat::make('Subscribers (30 days)', Subscriber::where('created_at', '>=', $since)->count())
                ->description(Subscriber::count().' in total'),
            Stat::make('Published posts', Post::published()->count()),
        ];
    }
}
