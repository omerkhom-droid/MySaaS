<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Branch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [

        'company_id',

        'branch_name_ar',
        'branch_name_en',

        'branch_code',

        'commercial_register',
        'tax_number',

        'phone',
        'mobile',
        'email',

        'country',
        'state',
        'city',
        'address',

        'latitude',
        'longitude',

        'logo',

        'is_main',
        'is_active',

        'created_by',

    ];

    protected $casts = [

        'is_main' => 'boolean',
        'is_active' => 'boolean',

    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function company()
    {
        return $this->belongsTo(Company::class);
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