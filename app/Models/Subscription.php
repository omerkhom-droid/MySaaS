<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'name',
        'type',
        'price',
        'duration_days',
        'companies_count',
        'branches_count',
        'users_count',
        'is_active',
        'notes',
    ];


    public function features()
    {
        return $this->hasMany(SubscriptionFeature::class);
    }

    public function companies()
    {
        return $this->hasMany(Company::class);
    }

    
}