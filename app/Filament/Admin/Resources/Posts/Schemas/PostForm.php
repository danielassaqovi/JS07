<?php

namespace App\Filament\Admin\Resources\Posts\Schemas;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section as ComponentsSection;
use Filament\Schemas\Components\Group;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Section 1: Post Details
                ComponentsSection::make('Post Details')
                    ->description('Fill in the details of the post')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        // grouping fields into 2 columns
                        Group::make([
                            TextInput::make('title')
                                ->rules(["required", "min:3"])
                                ->maxLength(255),

                            TextInput::make('slug')
                                ->rules(["required", "min:3"])
                                ->unique(ignoreRecord: true) // Slug unik
                                ->validationMessages([
                                    'unique' => 'Slug Harus Unik, Paham!!!',
                                ]),

                            Select::make('category_id')
                                ->relationship('category', 'name')
                                ->required() // Category wajib dipilih
                                ->preload()
                                ->searchable(),

                            ColorPicker::make('color'),
                        ])->columns(2),

                        MarkdownEditor::make('content'),
                    ])->columnSpan(2),

                // grouping fields into 2 columns (Sidebar)
                Group::make([

                    // Section 2: image
                    ComponentsSection::make('Image Upload')
                        ->icon('heroicon-o-photo')
                        ->schema([
                            FileUpload::make('image')
                                ->image()
                                ->required() // Image wajib diupload
                                ->disk('public')
                                ->directory('posts'),
                        ]),

                    // Section 3: meta
                    ComponentsSection::make('Meta Information')
                        ->icon('heroicon-o-cog')
                        ->schema([
                            TagsInput::make('tags'),
                            Checkbox::make('published'),
                        ])->columns(2),

                    DateTimePicker::make('published_at')

                ])->columns(1)
            ])->columns(3);
    }
}