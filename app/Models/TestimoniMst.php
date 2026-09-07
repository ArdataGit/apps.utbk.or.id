<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TestimoniMst extends Model
{
    use SoftDeletes;

    protected $table = 'testimoni_mst';

    protected $fillable = [
        'nama',
        'peran',
        'asal',
        'foto',
        'rating',
        'testimoni',
        'is_active',
        'urutan',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $dates = ['deleted_at'];
}
