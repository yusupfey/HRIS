<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;
    protected $guarded = [
        'id'
    ];

    public function dUnits()
    {
        return $this->hasMany(DUnits::class, 'id_unit', 'id');
    }
    public function Employee()
    {
        return $this->belongsTo(Employee::class, 'id_unit', 'id');
    }
    
    
}

