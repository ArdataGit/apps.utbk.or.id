<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use SoftDeletes;

    protected $table = 'tickets';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'user_id',
        'judul',
        'pesan',
        'response',
        'responded_by',
        'responded_at',
        'foto',
        'status',
        'prioritas',
        'updated_by',
        'deleted_by',
    ];

    /**
     * Cast attribute
     */
    protected $casts = [
        'responded_at' => 'datetime',
    ];

    /* =====================================================
     | RELATIONS
     ===================================================== */

    /**
     * User pengirim ticket
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'fk_user_id');
    }

    /**
     * Admin yang merespon ticket
     */
    public function responder()
    {
        return $this->belongsTo(User::class, 'responded_by');
    }

    /* =====================================================
     | SCOPES
     ===================================================== */

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    /* =====================================================
     | ACCESSOR
     ===================================================== */

    /**
     * Full URL foto ticket
     */
    public function getFotoUrlAttribute()
    {
        return $this->foto
            ? url($this->foto)
            : null;
    }
}
