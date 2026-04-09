<?php

namespace App\Filament\Resources\Propertis;

use App\Filament\Resources\Propertis\Pages\CreateProperti;
use App\Filament\Resources\Propertis\Pages\EditProperti;
use App\Filament\Resources\Propertis\Pages\ListPropertis;
use App\Filament\Resources\Propertis\Pages\ViewProperti;
use App\Filament\Resources\Propertis\Schemas\PropertiForm;
use App\Filament\Resources\Propertis\Schemas\PropertiInfolist;
use App\Filament\Resources\Propertis\Tables\PropertisTable;
use App\Models\Properti;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PropertiResource extends Resource
{
    protected static ?string $model = Properti::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $slug = 'properti';

    protected static string | \UnitEnum | null $navigationGroup = 'Operasional';
    protected static ?int $navigationSort = 10;
    protected static ?string $modelLabel = 'Properti';
    protected static ?string $pluralModelLabel = 'Properti';

    public static function form(Schema $schema): Schema
    {
        return PropertiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PropertisTable::configure($table);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PropertiInfolist::configure($schema);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPropertis::route('/'),
            'create' => CreateProperti::route('/create'),
            'view' => ViewProperti::route('/{record}'),
            'edit' => EditProperti::route('/{record}/edit'),
        ];
    }
}
