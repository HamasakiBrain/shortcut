<?php

namespace App\Filament\Resources\ShortLinks\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ClicksRelationManager extends RelationManager
{
    protected static string $relationship = 'clicks';

    protected static ?string $title = 'Clicks';

    public static function getBadge(Model $ownerRecord, string $pageClass): ?string
    {
        return (string) $ownerRecord->clicks()->count();
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('ip_address')
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('ip_address')
                    ->label('IP address')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Clicked at')
                    ->dateTime()
                    ->sortable(),
            ]);
    }
}
