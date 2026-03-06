<?php

namespace App\Filament\Resources\MyModels\Pages;

use App\Filament\Resources\MyModels\MyModelResource;
use App\Models\MyModel;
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
                    /** @var Builder<MyModel> $query */
                    return $query->test();
                }),
            'test_2' => Tab::make('test 2')
                ->modifyQueryUsing(fn(Builder $query) => $query->test()),
        ];
    }
}
