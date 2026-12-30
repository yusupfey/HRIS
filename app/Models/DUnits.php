<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DUnits extends Model
{
    use HasFactory;
    protected $guarded = [
        'id'
    ];
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'id_unit', 'id');
    }
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'uuid_pj', 'uuid');
    }

}

