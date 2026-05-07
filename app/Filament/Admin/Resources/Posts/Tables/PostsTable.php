<?php

namespace App\Filament\Admin\Resources\Posts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter; 


class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('title', 'desc')
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->toggleable(isToggledHiddenByDefault: true), 
                TextColumn::make('title')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('slug')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('category.name')
                    ->sortable()
                    ->searchable(),
                ColorColumn::make('color'), 
                ImageColumn::make('image')
                    ->disk('public'),
                TextColumn::make('created_at') 
                    ->label('Created At') 
                    ->dateTime() 
                    ->sortable(), 
                TextColumn::make('tags') 
                    ->label('Tags')
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('published')
                    ->boolean()
                    ->label('Published') 

            ])->defaultSort('created_at', 'desc')
            ->filters([
                Filter::make('created_at') 
                    ->label('Creation Date') 
                        ->schema([ 
                            DatePicker::make('created_at') 
                                ->label('Select Date'), 
                        ])
                        
                        ->query(function ($query, $data) { 
                            return $query->when( 
                                $data['created_at'], 
                                fn ($query, $date) => $query->whereDate('created_at', $date) 
                            ); 
                        }),
                SelectFilter::make('category_id') 
                    ->label('Select Category') 
                    ->relationship('category', 'name') 
                    ->preload(), 

                        ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
