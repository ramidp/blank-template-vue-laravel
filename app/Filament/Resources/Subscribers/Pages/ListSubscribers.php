<?php

namespace App\Filament\Resources\Subscribers\Pages;

use App\Filament\Resources\Subscribers\SubscriberResource;
use Filament\Resources\Pages\ListRecords;

class ListSubscribers extends ListRecords
{
    protected static string $resource = SubscriberResource::class;

    /**
     * No "New" button: subscribers only come from the site.
     */
    protected function getHeaderActions(): array
    {
        return [];
    }
}
