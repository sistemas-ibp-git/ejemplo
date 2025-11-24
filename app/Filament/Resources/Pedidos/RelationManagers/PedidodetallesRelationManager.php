<?php

namespace App\Filament\Resources\Pedidos\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use App\Models\Producto;
use Filament\Forms\Components\Hidden;



class PedidodetallesRelationManager extends RelationManager
{
    protected static string $relationship = 'pedidodetalles';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
               Select::make('producto_id')
                ->label('Producto')
                ->relationship('producto', 'nombre')
                ->preload()
                ->required()
                ->live()
                ->afterStateUpdated(function ($state, $set, $get) {
                    $prod   = Producto::find($state);
                    $precio = (float) ($prod->precio ?? 0);
                    // Autollenado
                    $set('nombre', $prod?->nombre);
                    $set('precio', $precio);
                }),

            TextInput::make('cantidad')
                ->numeric()
                ->default(1)
                ->required()
                ->live()
                ->afterStateUpdated(function ($state, $set, $get) {
                    $precio = (float) ($get('precio') ?? 0);
                    $cant   = max(1, (int) ($state ?: 1));
                    $set('subtotal', round($cant * $precio, 2));
                }),
            Hidden::make('nombre')
            ->dehydrated(true),
            TextInput::make('precio')
            ->required(),
            TextInput::make('subtotal')
            ->required(),

            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('producto_id')
            ->columns([
                TextColumn::make('nombre')
                    ->searchable(),
                TextColumn::make('precio')
                    ->searchable(),
                TextColumn::make('cantidad')
                    ->searchable(),
                TextColumn::make('subtotal')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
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
