<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'jabatan';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_jabatan',
        'gapok_jabatan',
        'tunjangan_jabatan',
        'uang_makan_perhari'
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Get the jabatan karyawan records for the jabatan.
     */
    public function jabatanKaryawans()
    {
        return $this->hasMany(JabatanKaryawan::class, 'jabatan_id');
    }
}
