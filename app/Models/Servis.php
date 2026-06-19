<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servis extends Model
{
   protected $table = 'servis';

    protected $fillable = [
        'kode_servis',
        'perangkat_id',
        'teknisi_id',
        'user_id',
        'keluhan'
    ];

    public function perangkat()
    {
        return $this->belongsTo(Perangkat::class);
    }

    public function teknisi()
    {
        return $this->belongsTo(Teknisi::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public $timestamps = false;
}
