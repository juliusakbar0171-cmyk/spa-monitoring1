<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bantuan extends Model
{
    protected $table = 'bantuan';
    protected $keyType = 'string';

    protected $fillable = ['nama_bantuan', 'max_bantuan', 'min_bantuan', 'bunga_persen','max_tenor','status'];

    public function cast(): array
    {
        return [
            'max_bantuan' => 'decimal:2',
            'min_bantuan' => 'decimal:2',
            'bunga_persen' => 'float',
            'max_tenor' => 'integer',
        ];
    }

    public function ticketing()
    {
        return $this->hasMany(Ticketing::class);
    }
}
