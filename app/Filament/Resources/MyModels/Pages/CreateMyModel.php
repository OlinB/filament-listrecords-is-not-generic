<?php

namespace App\Filament\Resources\MyModels\Pages;

use App\Filament\Resources\MyModels\MyModelResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMyModel extends CreateRecord
{
    protected static string $resource = MyModelResource::class;
}
