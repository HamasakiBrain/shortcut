<?php

namespace App\Filament\Resources\ShortLinks\Tables;

use App\Models\ShortLink;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ShortLinksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('code')
                    ->label('Short link')
                    ->formatStateUsing(fn (string $state): string => url($state))
                    ->url(fn (ShortLink $record): string => url($record->code))
                    ->openUrlInNewTab()
                    ->copyable()
                    ->copyableState(fn (string $state): string => url($state))
                    ->searchable(),
                TextColumn::make('destination_url')
                    ->label('Destination')
                    ->limit(50)
                    ->url(fn (ShortLink $record): string => $record->destination_url)
                    ->openUrlInNewTab()
                    ->searchable(),
                TextColumn::make('clicks_count')
                    ->label('Clicks')
                    ->counts('clicks')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
