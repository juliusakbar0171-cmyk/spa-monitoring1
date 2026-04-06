<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticketing extends Model
{
    use SoftDeletes;

    protected $table = 'ticketing';
    protected $keyType = 'string';

    protected $fillable = ['umkm_id', 'bantuan_id', 'surveyor_id', 'admin_id', 'nominal_diajukan', 'tenor_bulan', 'cicilan_perbulan', 'status', 'omset_aktual', 'tgl_survey', 'tgl_pencairan'];

    public function cast(): array
    {
        return [
            'nominal_diajukan' => 'decimal:2',
            'cicilan_perbulan' => 'decimal:2',
            'tenor_bulan' => 'integer',
            'cicilan_perbulan' => 'decimal:2',
            'omset_aktual' => 'decimal:2',
            'tgl_survey' => 'date',
            'tgl_pencairan' => 'date',
        ];
    }

    public function umkm()
    {
        return $this->belongsTo(Umkm::class);
    }

    public function bantuan()
    {
        return $this->belongsTo(Bantuan::class);
    }

    public function surveyor()
    {
        return $this->belongsTo(User::class, 'surveyor_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
