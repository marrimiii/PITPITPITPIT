<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyForRent extends Model
{
    protected $table = 'property_for_rent';

    protected $primaryKey = 'property_no';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'street',
        'area',
        'city',
        'postcode',
        'property_type',
        'no_of_rooms',
        'monthly_rent',
        'owner_no',
        'branch_no',
        'staff_no'
    ];
}