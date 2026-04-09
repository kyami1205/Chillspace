<?php

namespace App\Filament\Resources\Propertis\Schemas;

use Filament\Schemas\Schema; // Base Schema
use Filament\Schemas\Components\Section; // Structural
use Filament\Schemas\Components\Group; 
use Filament\Schemas\Components\Grid;

use Filament\Forms\Components\Select; // Inputs from Forms
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Hidden; // Import Hidden

class PropertiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Grid::make(2)
                    ->columnSpanFull()
                    ->extraAttributes(['class' => '!w-full !max-w-none'])
                    ->schema([
                        \Filament\Schemas\Components\Group::make()
                            ->columnSpan(1)
                            ->schema([
                                Section::make('Informasi Umum')
                                    ->schema([
                                        Hidden::make('mitra_id')
                                            ->default(fn() => auth()->id() ?? 1),
                                        TextInput::make('name')
                                            ->label('Nama Properti')
                                            ->required()
                                            ->maxLength(255),
                                        Select::make('type')
                                            ->label('Tipe Properti')
                                            ->options([
                                                'stay' => 'Stay (Penginapan)',
                                                'event' => 'Event Space',
                                            ])
                                            ->required(),
                                        TextInput::make('capacity')
                                            ->label('Kapasitas Orang')
                                            ->numeric()
                                            ->default(1)
                                            ->required(),
                                        Textarea::make('description')
                                            ->label('Deskripsi')
                                            ->columnSpanFull(),
                                        Textarea::make('address')
                                            ->label('Alamat Lengkap')
                                            ->required()
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        \Filament\Schemas\Components\Group::make()
                            ->columnSpan(1)
                            ->schema([
                                Section::make('Detail Harga')
                                    ->schema([
                                        TextInput::make('price_per_night')
                                            ->label('Harga per Malam')
                                            ->numeric()
                                            ->prefix('Rp')
                                            ->placeholder('0'),
                                        TextInput::make('price_per_hour')
                                            ->label('Harga per Jam')
                                            ->numeric()
                                            ->prefix('Rp')
                                            ->placeholder('0'),
                                    ])->columns(1),

                                Section::make('Galeri Foto')
                                    ->schema([
                                        Repeater::make('fotoPropertis')
                                            ->label('')
                                            ->relationship()
                                            ->schema([
                                                FileUpload::make('photo_url')
                                                    ->label('Foto')
                                                    ->image()
                                                    ->disk('public')
                                                    ->directory('properti-photos')
                                                    ->visibility('public')
                                                    ->required()
                                                    ->imageEditor()
                                                    ->columnSpanFull(),
                                                Toggle::make('is_cover')
                                                    ->label('Jadikan Cover Utama')
                                                    ->inline(false),
                                            ])
                                            ->grid(2)
                                            ->defaultItems(1)
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ]),
                
                // Section Fasilitas OUTSIDE Grid to guarantee full width
                Section::make('Fasilitas')
                    ->columnSpanFull()
                    ->schema([
                        CheckboxList::make('fasilitas')
                            ->relationship('fasilitas', 'name')
                            ->label('')
                            ->columns(3)
                            ->gridDirection('row'),
                    ]),
            ]);
    }
}
