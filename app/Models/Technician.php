<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Technician extends Model
{
    protected $table = 'teknisi';

    protected $fillable = ['kode', 'nama', 'departemen', 'keahlian', 'telepon', 'status'];
}