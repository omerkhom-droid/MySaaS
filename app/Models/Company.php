<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [

        'subscription_id',

        'company_name_ar',
        'company_name_en',

        'company_code',

        'commercial_register',

        'tax_number',

        'phone',
        'mobile',

        'email',
        'website',

        'country',
        'state',
        'city',

        'address',

        'logo',

        'subscription_start',
        'subscription_end',

        'is_active',

        'created_by',

    ];

    protected $casts = [

        'subscription_start' => 'date',

        'subscription_end' => 'date',

        'is_active' => 'boolean',

    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
    public function setting()
    {
        return $this->hasOne(CompanySetting::class);
    }
    
    public function branches()
    {
        return $this->hasMany(Branch::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

}