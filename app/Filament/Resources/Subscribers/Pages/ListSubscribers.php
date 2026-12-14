<?php

namespace App\Filament\Resources\Subscribers\Pages;

use App\Filament\Resources\Subscribers\SubscriberResource;
use App\Support\CsvExport;
use App\Support\LeadBadge;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListSubscribers extends ListRecords
{
    protected static string $resource = SubscriberResource::class;

    /**
     * Opening the list clears the menu badge (runs before the menu renders).
     */
    public function mount(): void
    {
        parent::mount();

        LeadBadge::markSeen('subscribers_seen_at');
    }

    /**
     * No "New" button (only an export): subscribers only come from the site.
     */
    protected function getHeaderActions(): array
    {
        return [
            // CSV of the rows that match the current search and filters
            Action::make('exportCsv')
                ->label('Export CSV')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(fn (): StreamedResponse => CsvExport::download(
                    $this->getFilteredTableQuery(),
                    [...['created_at' => 'Subscribed', 'email' => 'Email'], ...CsvExport::leadSourceColumns()],
                    'subscribers-'.now()->format('Y-m-d').'.csv',
                )),
        ];
    }
}
