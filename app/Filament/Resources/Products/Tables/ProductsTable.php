<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Actions\EditAction;        // v4 scaffold: üst seviye Actions
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkAction;
use Illuminate\Database\Eloquent\Collection;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                // İlişkiden kategori adı
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->sortable()
                    ->toggleable(),

                // Fiyatı ₺ ve 2 ondalık ile göster
                Tables\Columns\TextColumn::make('price')
                    ->label('Price')
                    ->numeric(2)
                    ->prefix('₺')
                    ->sortable(),

                Tables\Columns\TextColumn::make('stock_quantity')
                    ->label('Stock')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ])
            ->filters([
                // Kategoriye göre filtre
                SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name'),

                // Aktiflik filtresi
                TernaryFilter::make('is_active')
                    ->label('Active status')
                    ->trueLabel('Active')
                    ->falseLabel('Inactive')
                    ->native(false),
            ])
            // Satır eylemleri
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            // Toplu eylemler (toolbar)
            ->toolbarActions([
                BulkActionGroup::make([
                    // Seçileni aktif yap
                    BulkAction::make('setActive')
                        ->label('Mark Active')
                        ->icon('heroicon-m-check-circle')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $records->each->update(['is_active' => true]);
                        }),

                    // Seçileni pasif yap
                    BulkAction::make('setInactive')
                        ->label('Mark Inactive')
                        ->icon('heroicon-m-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $records->each->update(['is_active' => false]);
                        }),

                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
