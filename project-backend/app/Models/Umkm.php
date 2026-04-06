<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Umkm extends Model
{
    use HasFactory , HasUuids , HasApiTokens , Notifiable ;

    protected $keyType = 'string';
    protected $table = 'umkm';
    protected $fillable = ['customer_id', 'nama_usaha', 'jenis_usaha', 'omset_perbulan', 'alamat_usaha', 'foto_usaha', 'status'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function ticketing()
    {
        return $this->hasMany(Ticketing::class);
    }

}
