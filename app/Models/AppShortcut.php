<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AppShortcut extends Model
{
    use HasUuids;

    protected $fillable = [
        'core_user_id',
        'app_code',
        'is_favorite',
        'open_count',
        'last_opened_at',
    ];

    protected function casts(): array
    {
        return [
            'is_favorite' => 'boolean',
            'last_opened_at' => 'datetime',
        ];
    }
}
