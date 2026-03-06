<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;

class MyModel extends Model
{

    #[Scope]
    protected function test(Builder $query): Builder
    {
        return $query->where('name', 'like', '%test%');
    }
}
