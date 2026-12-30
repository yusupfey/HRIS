<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cuti extends Model
{
    use HasFactory;
    protected $table = 'cuti';
    protected $guarded = [
        'id',
    ];
    protected $fillable = [
        'uuid_karyawan',
        'jenis_cuti',
        'jumlah',
        'tanggal',
        'karyawan_pengganti',
        'keterangan',
        'approved_pengganti',
        'status',
        'inactive_date',
    ];
    public function DetailCuti()
    {
        return $this->hasMany(d_cuti::class, 'id_cuti', 'id');
    }
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'uuid_karyawan', 'uuid');
    }
}
