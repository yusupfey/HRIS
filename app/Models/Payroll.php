<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $guarded = ['id'];

    public function period()
    {
        return $this->belongsTo(MPeriod::class, 'period_id');
    }
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'uuid');
    }
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }
}
