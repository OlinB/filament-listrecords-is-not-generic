<?php

namespace App\Filament\Resources\MyModels\Pages;

use App\Filament\Resources\MyModels\MyModelResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListMyModels extends ListRecords
{
    protected static string $resource = MyModelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'test' => Tab::make('test')
                ->modifyQueryUsing(function (Builder $query) {
                    return $query->where('name', 'like', '%test%');
                }),
            'not_test' => Tab::make('Not test')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('name', 'not like', '%test%')),
        ];
    }
}
