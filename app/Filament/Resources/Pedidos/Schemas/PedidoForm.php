<?php

namespace App\Filament\Resources\Pedidos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;


class PedidoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('cliente_id')
                    ->relationship(name: 'cliente', titleAttribute: 'nombre_completo')
                    ->required(),
                DatePicker::make('fecha')
                    ->required(),
                TextInput::make('total')
                    ->required(),
                Select::make('estatus')
                    ->options([
                        'Pendiente' => 'Pendiente',
                        'Cancelado' => 'Cancelado',
                        'Entregado' => 'Entregado',
                    ])
                    ->required(),
            ]);
    }
}
