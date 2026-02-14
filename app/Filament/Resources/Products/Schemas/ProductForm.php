<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RawJs;
use Filament\Support\RawJs as SupportRawJs;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required(),
                Textarea::make('description'),
                TextInput::make('price')
                ->prefix('Rp ')
                ->numeric()
                ->mask(SupportRawJs::make(<<<'JS'
                    function (value) {
                        if (! value) return '';
                        return new Intl.NumberFormat('id-ID')
                            .format(value.replace(/\D/g, ''));
                    }
                JS))
                ->stripCharacters('.'),
                TextInput::make('stock')->numeric(),
                FileUpload::make('image') ->image()->directory('products')->required()->disk('public'),
            ]);
    }
}
