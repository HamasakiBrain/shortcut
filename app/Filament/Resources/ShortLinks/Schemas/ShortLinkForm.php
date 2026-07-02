<?php

namespace App\Filament\Resources\ShortLinks\Schemas;

use App\Models\ShortLink;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ShortLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('code')
                    ->label('Short link')
                    ->hiddenOn('create')
                    ->formatStateUsing(fn (string $state): string => url($state))
                    ->url(fn (ShortLink $record): string => url($record->code))
                    ->openUrlInNewTab()
                    ->copyable()
                    ->copyableState(fn (string $state): string => url($state))
                    ->helperText('Share this link. Every visit is tracked below.')
                    ->columnSpanFull(),
                TextInput::make('destination_url')
                    ->label('Destination URL')
                    ->url()
                    ->required()
                    ->maxLength(2048)
                    ->placeholder('https://example.com/page')
                    ->columnSpanFull(),
            ]);
    }
}
