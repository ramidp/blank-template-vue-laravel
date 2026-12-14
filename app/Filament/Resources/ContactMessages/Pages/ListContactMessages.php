<?php

namespace App\Filament\Resources\ContactMessages\Pages;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Support\CsvExport;
use App\Support\LeadBadge;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListContactMessages extends ListRecords
{
    protected static string $resource = ContactMessageResource::class;

    /**
     * Opening the list clears the menu badge (runs before the menu renders).
     */
    public function mount(): void
    {
        parent::mount();

        LeadBadge::markSeen('messages_seen_at');
    }

    /**
     * No "New" button (only an export): messages only come from the site.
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
                    [...['created_at' => 'Received', 'name' => 'Name', 'email' => 'Email', 'phone' => 'Phone', 'message' => 'Message', 'status' => 'Status', 'notes' => 'Notes'], ...CsvExport::leadSourceColumns()],
                    'messages-'.now()->format('Y-m-d').'.csv',
                )),
        ];
    }
}
