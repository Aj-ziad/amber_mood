<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('name')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (string $operation, $state, \Filament\Forms\Set $set) => $operation === 'create' ? $set('slug', \Illuminate\Support\Str::slug($state)) : null),
                \Filament\Forms\Components\TextInput::make('slug')
                    ->disabled()
                    ->dehydrated()
                    ->required()
                    ->unique(App\Models\Product::class, 'slug', ignoreRecord: true),
                \Filament\Forms\Components\Select::make('category_id')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),
                \Filament\Forms\Components\TextInput::make('price')
                    ->numeric()
                    ->prefix('DH')
                    ->required(),
                \Filament\Forms\Components\TextInput::make('compare_at_price')
                    ->numeric()
                    ->prefix('DH'),
                \Filament\Forms\Components\RichEditor::make('description')
                    ->columnSpanFull(),
                \Filament\Forms\Components\TextInput::make('vendor'),
                \Filament\Forms\Components\TextInput::make('product_type'),
                \Filament\Forms\Components\TagsInput::make('tags'),
                \Filament\Forms\Components\Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}
