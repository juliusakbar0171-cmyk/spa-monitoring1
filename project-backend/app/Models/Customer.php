<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Concerns\HasUniqueIds;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Customer extends Model
{
    use HasUuids ,HasApiTokens , Notifiable , HasFactory;
    
    protected $keyType = 'string';
    protected $table = 'customers';
    protected $fillable = [
        'role_id',
        'name',
        'email',
        'nik',
        'alamat',
        'tgl_lahir',
        'status_verifikasi',
    ];

    public function casts(): array
    {
        return [
            'tgl_lahir' => 'date',
            
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function umkm()
    {
        return $this->hasMany(Umkm::class);
    }
}
