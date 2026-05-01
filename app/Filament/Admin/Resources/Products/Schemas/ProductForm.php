<?php

namespace App\Filament\Admin\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Checkbox;
use Filament\Actions\Action;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    // Step 1: Product Info
                    Step::make('Product Info')
                        ->icon('heroicon-o-information-circle')
                        ->description('Isi Informasi Produk')
                        ->schema([
                            Group::make([
                                TextInput::make('name')
                                    ->label('Product Name')
                                    ->required() // Validasi Required
                                    ->minLength(5), // Minimal 5 Karakter
                                    
                                TextInput::make('sku')
                                    ->label('SKU / Slug')
                                    ->required() // Validasi Required
                                    ->minLength(3), // Minimal 3 Karakter
                            ])->columns(2),
                            
                            MarkdownEditor::make('description')
                                ->required(), // Deskripsi juga bisa di-set required
                        ]),

                    // Step 2: Product Price & Stock
                    Step::make('Product Price & Stock')
                        ->icon('heroicon-o-currency-dollar')
                        ->description('Isi Harga Produk')
                        ->schema([
                            Group::make([
                                TextInput::make('price')
                                    ->numeric() // Harus Angka
                                    ->required() // Validasi Required
                                    ->minValue(1)
                                    ->prefix('Rp'),
                                    
                                TextInput::make('stock')
                                    ->numeric() // Harus Angka
                                    ->required(), // Validasi Required
                            ])->columns(2),
                        ]),

                    // Step 3: Media & Status
                    Step::make('Media & Status')
                        ->icon('heroicon-o-photo')
                        ->description('Upload gambar dan atur status')
                        ->schema([
                            FileUpload::make('image')
                                ->image()
                                ->disk('public')
                                ->directory('products')
                                ->required(), // Image Wajib diupload
                                
                            Checkbox::make('is_active'),
                            Checkbox::make('is_featured'),
                        ]),
                ])
                ->columnSpanFull()
                ->submitAction(
                    Action::make('save')
                        ->label('Save Product')
                        ->button()
                        ->color('primary')
                        ->submit('save')
                ),
            ]);
    }
}