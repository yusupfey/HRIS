<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class workscheadules extends Model
{
    use HasFactory;
     
    protected $table ='worksheadules';
    protected $guarded = [
        'id'
    ];
    
    public function EmployesSchedule()
    {
        return $this->hasMany(Employee::class, 'uuid', 'uuid_employees');
    }
    public function shift_schedule()
    {
        return $this->belongsTo(Shift::class,'shift_id', 'id');
    }
    public function shift()
    {
        return $this->belongsTo(Shift::class, 'shift_id', 'id');
    }

// Model WorkSchedule
// public function shift()
// {
//     return $this->belongsTo(Shift::class);
// }


}
