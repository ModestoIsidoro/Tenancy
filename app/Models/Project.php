<?php

namespace App\Models;

use App\Traits\FilterByTenantId;
use App\Traits\FilterUserById;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{

    //Uso do trait para filtrar por user_id
    use FilterByTenantId;

    protected $fillable = [
        'name',
        'tenant_id',
    ];

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Get the user that owns the Project
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //Uso do boot para setar user_id automaticamente e aplicar escopo global
    // protected static function boot()
    // {
    //     parent::boot();

            //Escopo global para filtrar projetos pelo user_id do usuário autenticado
    //     self::creating(function ($model) {
    //         $model->user_id = Auth::user()->id;
    //     });

    //     self::addGlobalScope(function (Builder $builder) {
    //         $builder->where('user_id', Auth::user()->id);
    //     });
    // }
}
