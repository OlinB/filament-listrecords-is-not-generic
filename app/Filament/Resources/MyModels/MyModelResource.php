<?php

namespace App\Filament\Resources\MyModels;

use App\Filament\Resources\MyModels\Pages\CreateMyModel;
use App\Filament\Resources\MyModels\Pages\EditMyModel;
use App\Filament\Resources\MyModels\Pages\ListMyModels;
use App\Filament\Resources\MyModels\Schemas\MyModelForm;
use App\Filament\Resources\MyModels\Tables\MyModelsTable;
use App\Models\MyModel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MyModelResource extends Resource
{
    protected static ?string $model = MyModel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return MyModelForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MyModelsTable::configure($table);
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
            'index' => ListMyModels::route('/'),
            'create' => CreateMyModel::route('/create'),
            'edit' => EditMyModel::route('/{record}/edit'),
        ];
    }
}
