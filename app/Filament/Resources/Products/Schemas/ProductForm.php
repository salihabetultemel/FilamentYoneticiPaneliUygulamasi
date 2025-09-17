<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            // Ürün adı
            Forms\Components\TextInput::make('name')
                ->label('Name')
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true)
                ->live(onBlur: true)
                ->afterStateUpdated(function ($state, callable $set) {
                    if (filled($state)) {
                        // slug'ı otomatik üret (tekillik için rastgele ek)
                        $set('slug', Str::slug($state) . '-' . rand(100, 999));
                    }
                }),

            // SEO dostu slug
            Forms\Components\TextInput::make('slug')
                ->label('Slug')
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),

            // Açıklama (opsiyonel)
            Forms\Components\Textarea::make('description')
                ->label('Description')
                ->rows(4)
                ->nullable(),

            // Fiyat (ondalık sayı)
            Forms\Components\TextInput::make('price')
                ->label('Price')
                ->numeric()
                ->minValue(0)
                ->rule('gte:0')     // 0 veya üstü
                ->step('0.01')  // 2 ondalık
                ->suffix('₺')       // görsel TL
                ->required(),

            // Stok (tam sayı)
            Forms\Components\TextInput::make('stock_quantity')
                ->label('Stock')
                ->numeric()
                ->rule('integer')
                ->minValue(0)
                ->rule('gte:0')
                ->required(),

            // Kategori seçimi (belongsTo ilişkisinden)
            Forms\Components\Select::make('category_id')
                ->label('Category')
                ->relationship('category', 'name') // products.category_id -> categories.name
                ->searchable()
                ->preload()
                ->required(),

            // Öne çıkan
            Forms\Components\Toggle::make('is_featured')
                ->label('Featured')
                ->default(false),

            // Aktiflik
            Forms\Components\Toggle::make('is_active')
                ->label('Active')
                ->default(true),
        ]);
    }
}
