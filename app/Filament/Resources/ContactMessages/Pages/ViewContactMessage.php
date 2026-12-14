<?php

namespace App\Filament\Resources\ContactMessages\Pages;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewContactMessage extends ViewRecord
{
    protected static string $resource = ContactMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('followUp')
                ->label('Follow-up')
                ->icon(Heroicon::OutlinedPencilSquare)
                ->color('gray')
                ->fillForm(fn (ContactMessage $record): array => [
                    'status' => $record->status,
                    'notes' => $record->notes,
                ])
                ->schema([
                    Select::make('status')
                        ->options(ContactMessage::STATUSES)
                        ->required(),
                    Textarea::make('notes')
                        ->label('Internal notes')
                        ->rows(4)
                        ->maxLength(5000),
                ])
                ->action(function (ContactMessage $record, array $data): void {
                    $record->update($data);

                    Notification::make()->title('Follow-up saved')->success()->send();
                }),
            Action::make('reply')
                ->label('Reply by email')
                ->icon(Heroicon::OutlinedEnvelope)
                ->url(fn (): string => 'mailto:'.$this->getRecord()->email),
            DeleteAction::make(),
        ];
    }
}
