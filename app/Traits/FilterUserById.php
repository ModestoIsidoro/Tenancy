<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait FilterUserById
{

    protected static function boot()
    {
        parent::boot();

        self::creating(function ($model) {
            $model->user_id = Auth::user()->id;
        });

        self::addGlobalScope(function (Builder $builder) {
            $builder->where('user_id', Auth::user()->id);
        });
    }
}
