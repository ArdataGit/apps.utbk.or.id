<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeSection extends Model
{
    protected $table = 'home_sections';

    protected $fillable = [
        'type',
        'title',
        'description',
        'image',
        'button_text',
        'button_link',
        'is_active',
        'sort_order',
        'created_by',
        'updated_by'
    ];
}
