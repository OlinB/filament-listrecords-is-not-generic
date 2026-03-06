<?php

namespace App\Filament\Resources\MyModels\Schemas;

use Filament\Schemas\Schema;

class MyModelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
            ]);
    }
}
