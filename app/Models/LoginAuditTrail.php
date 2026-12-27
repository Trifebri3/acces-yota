<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LoginAuditTrail extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'core_user_id',
        'ip_address',
        'user_agent',
        'auth_method',
        'logged_in_at',
    ];

    protected function casts(): array
    {
        return [
            'logged_in_at' => 'datetime',
        ];
    }
}
