<?php

namespace App\Filament\Resources\MyModels\Pages;

use App\Filament\Resources\MyModels\MyModelResource;
use App\Models\MyModel;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

/**
 * @extends EditRecord<MyModel>
 */
class EditMyModel extends EditRecord
{
    protected static string $resource = MyModelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
