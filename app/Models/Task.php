<?php

namespace App\Models;

use App\Traits\FilterByTenantId;
use App\Traits\FilterUserById;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Task extends Model
{

    //Uso do trait para filtrar por user_id
    use FilterByTenantId;

    protected $fillable = [
        'project_id',
        'name',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    //Uso do boot para setar user_id automaticamente e aplicar escopo global
    // protected static function boot()
    // {
    //     parent::boot();

    //     //Escopo global para filtrar tarefas pelo user_id do usuário autenticado via projeto
    //     // self::addGlobalScope(function (Builder $builder) {
    //     //     $builder->whereHas('project', function ($query) {
    //     //         $query->where('user_id', Auth::user()->id);
    //     //     });
    //     // });

    //     self::creating(function ($model) {
    //         $model->user_id = Auth::user()->id;
    //     });

    //     self::addGlobalScope(function (Builder $builder) {
    //         $builder->where('user_id', Auth::user()->id);
    //     });
    // }
}
